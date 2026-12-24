<?php

namespace App\Traits;

use App\Models\GeneralInfo\InspectionLogo;

trait HasInspectionLogo
{
    /**
     * Calibration certificates choose their own header logos (column certificate_logos, null = the Header Logos setting).
     */
    public function initializeHasInspectionLogo(): void
    {
        if ($this->isCalibrationCertificate()) {
            $this->mergeFillable(['certificate_logos']);
        }
    }

    private function isCalibrationCertificate(): bool
    {
        return str_starts_with(static::class, 'App\\Models\\Inspection\\Calibration\\');
    }

    /** Header logo setting (General Info > Header Logos) this report type is ticked on. */
    private function headerLogoSetting(): ?InspectionLogo
    {
        return InspectionLogo::query()
            ->whereJsonContains('related_inspections', get_class($this))
            ->first();
    }

    /**
     * Header logos printed on this report, in order: [['id', 'path', 'drop', 'url', 'file'], ...], none to any number.
     */
    public function headerLogos(): array
    {
        $calibration = $this->isCalibrationCertificate();
        $setting = $this->headerLogoSetting();
        $logos = $setting ? $setting->logoList($calibration) : InspectionLogo::defaultLogos($calibration);

        // the choice made on this certificate wins over the setting of its report type
        $own = $calibration ? trim((string) ($this->attributes['certificate_logos'] ?? '')) : '';
        if ($own === 'none') {
            return [];
        }
        if ($own !== '') {
            $available = $this->selectableHeaderLogos($setting);
            $chosen = [];
            foreach (InspectionLogo::choiceIds($own) as $id) {
                if (isset($available[$id])) {
                    $chosen[$id] = $available[$id];
                }
            }
            if ($chosen) {
                $logos = array_values($chosen);
                if (count($logos) === 1) {
                    $logos[0]['drop'] = 0; // lowered to sit beside another logo that is not printed here
                }
            }
        }

        return array_map([InspectionLogo::class, 'withFile'], $logos);
    }

    /**
     * Logos a certificate can choose from ([id => logo]): those of its setting, then the accreditation and Rig Solution logos.
     */
    public function selectableHeaderLogos(?InspectionLogo $setting = null): array
    {
        $setting = $setting ?: $this->headerLogoSetting();
        $logos = $setting ? $setting->logoList(true) : [];
        $pair = $setting ? $setting->legacyPair() : InspectionLogo::defaultLogos(true);

        $available = [];
        foreach (array_merge($logos, $pair) as $logo) {
            $available[$logo['id']] = $available[$logo['id']] ?? $logo;
        }

        return $available;
    }
}
