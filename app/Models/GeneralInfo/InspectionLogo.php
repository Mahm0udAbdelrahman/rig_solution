<?php

namespace App\Models\GeneralInfo;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class InspectionLogo extends Model
{
    use HasFactory;

    protected $fillable = [
		'name',
        'logo',
        'second_logo',
		'certificate_logos',
		'logos',
		'related_inspections',
    ];

    protected $casts = [
        'logos' => 'array',
    ];

    /** Logos that come with the system and need no upload: key => [label, public path] */
    public const BUILT_IN = [
        'rig' => ['Rig Solution', 'app-assets/images/logo/rig-solution-logo.png'],
        'egac' => ['EGAC', 'app-assets/images/logo/egac-accredited-logo.png'],
        'combined' => ['Rig Solution (standard report header)', 'app-assets/images/logo/combined-logo.png'],
    ];

    /** How much lower (px) a logo standing after another one is printed, unless set otherwise */
    public const NEXT_LOGO_DROP = 25;

    public const MAX_DROP = 50;

    /**
     * Header logos in print order: [['id', 'path', 'drop'], ...].
     * One not edited since the free list exists still follows logo / second_logo / certificate_logos:
     * calibration certificates print the pair in the chosen order, the other reports the first logo only.
     */
    public function logoList(bool $calibration): array
    {
        if ($this->logos !== null) {
            return $this->logos;
        }
        if (!$calibration) {
            return $this->logo ? [['id' => 'first', 'path' => $this->logo, 'drop' => 0]] : self::defaultLogos(false);
        }

        [$first, $second] = $this->legacyPair();
        $logos = match ($this->certificate_logos) {
            'both_reversed' => [$second, $first],
            'first' => [$first],
            'second' => [$second],
            default => [$first, $second],
        };
        foreach ($logos as $position => &$logo) {
            $logo['drop'] = $position ? self::NEXT_LOGO_DROP : 0;
        }

        return $logos;
    }

    /** List shown in the edit form: what the ticked reports print now. */
    public function editableLogos(): array
    {
        $calibration = (bool) array_filter(
            $this->related_inspections,
            fn ($class) => str_starts_with($class, 'App\\Models\\Inspection\\Calibration\\')
        );

        return $this->logoList($calibration || $this->second_logo);
    }

    /** "Logo" and "Second Logo" of the first version of this setting; EGAC / Rig Solution when their file is missing. */
    public function legacyPair(): array
    {
        $exists = fn ($path) => $path && Storage::disk('public')->exists($path);
        [$first, $second] = self::defaultLogos(true);
        if ($exists($this->logo)) {
            $first['path'] = $this->logo;
        }
        if ($exists($this->second_logo)) {
            $second['path'] = $this->second_logo;
        }

        return [$first, $second];
    }

    /** Logos of the reports that are not ticked on any header logo. */
    public static function defaultLogos(bool $calibration): array
    {
        return $calibration
            ? [
                ['id' => 'first', 'path' => self::BUILT_IN['egac'][1], 'drop' => 0],
                ['id' => 'second', 'path' => self::BUILT_IN['rig'][1], 'drop' => self::NEXT_LOGO_DROP],
            ]
            : [['id' => 'first', 'path' => self::BUILT_IN['combined'][1], 'drop' => 0]];
    }

    /** Ids of a certificate's own choice; the four choices of the first version included. */
    public static function choiceIds(string $choice): array
    {
        return match ($choice) {
            'both' => ['first', 'second'],
            'both_reversed' => ['second', 'first'],
            default => array_values(array_filter(array_map('trim', explode(',', $choice)))),
        };
    }

    /** The logo with its address (url) and its place on the disk (file). */
    public static function withFile(array $logo): array
    {
        $builtIn = in_array($logo['path'], array_column(self::BUILT_IN, 1), true);

        return $logo + [
            'url' => asset($builtIn ? $logo['path'] : 'storage/' . $logo['path']),
            'file' => $builtIn ? public_path($logo['path']) : Storage::disk('public')->path($logo['path']),
        ];
    }

    /**
     * All inspection report models grouped by section ([section => [class => label]]).
     * Every report is listed; one already linked to another header logo is labelled with that logo's name
     * and moves to this logo when it is ticked (see takeOverRelatedInspections).
     *
     * @param InspectionLogo|null $logo
     * @return array
     */
    public static function getAllInspectionModels(?InspectionLogo $logo = null): array
    {
        $namespaces = [
            'App\Models\Inspection\Lifting',
            'App\Models\Inspection\Ndt',
            'App\Models\Inspection\Tubular',
            'App\Models\Inspection\DropObject',
            'App\Models\Inspection\Calibration',
        ];

        // class => name of the other logo it is linked to
        $linkedTo = [];
        foreach (self::query()->when($logo, fn ($q) => $q->whereKeyNot($logo->getKey()))->get() as $other) {
            foreach ($other->related_inspections ?: [] as $class) {
                $linkedTo[$class] = $other->name;
            }
        }

        return array_merge(...array_map(function ($namespace) use ($linkedTo) {
            return self::getModelsInNamespace($namespace, $linkedTo);
        }, $namespaces));
    }

    /**
     * Returns the models of a namespace as [section => [class => label]].
     *
     * @param string $namespace
     * @param array $linkedTo
     * @return array
     */
    private static function getModelsInNamespace(string $namespace, array $linkedTo): array
    {
        $section = array_slice(explode('\\', $namespace), -1)[0];
        $directoryPath = base_path(str_replace('App', 'app', str_replace('\\', '/', $namespace)));
        if (!is_dir($directoryPath)) {
            return [$section => []];
        }

        $models = [];
        foreach (scandir($directoryPath) as $file) {
            if (!is_file($directoryPath . DIRECTORY_SEPARATOR . $file) || !str_ends_with($file, '.php')) {
                continue;
            }
            $modelName = substr($file, 0, -4);
            $key = $namespace . '\\' . $modelName;
            if (!class_exists($key)) {
                continue;
            }
            $models[$key] = isset($linkedTo[$key]) ? $modelName . ' (now: ' . $linkedTo[$key] . ')' : $modelName;
        }
        asort($models);

        return [$section => $models];
    }

    /**
     * A report has one header logo: remove this logo's reports from every other logo.
     */
    public function takeOverRelatedInspections(): void
    {
        $mine = $this->related_inspections ?: [];
        if (!$mine) {
            return;
        }
        foreach (self::query()->whereKeyNot($this->getKey())->get() as $other) {
            $current = $other->related_inspections ?: [];
            $remaining = array_values(array_diff($current, $mine));
            if (count($remaining) !== count($current)) {
                $other->update(['related_inspections' => $remaining]);
            }
        }
    }

	protected function setRelatedInspectionsAttribute($value)
    {
        $this->attributes['related_inspections'] = json_encode($value);
    }

    protected function getRelatedInspectionsAttribute($value)
    {
        return json_decode((string) $value, true) ?: [];
    }
}
