<?php

namespace App\Services\Inspection\Templates;

use App\Models\GeneralInfo\InspectionLogo;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/** Header logos of a report at the top left of its Excel sheet. */
class HeaderLogoDrawings
{
    private const HEIGHT = 75;

    /** Several logos share the width of the first column */
    private const SHARED_WIDTH = 165;

    private const GAP = 5;

    public static function add(Worksheet $sheet, $reportable): void
    {
        $logos = $reportable && method_exists($reportable, 'headerLogos')
            ? $reportable->headerLogos()
            : array_map([InspectionLogo::class, 'withFile'], InspectionLogo::defaultLogos(false));

        $drawings = [];
        foreach ($logos as $logo) {
            // a picture Excel cannot hold (e.g. svg) is left out instead of failing the export
            if (!is_file($logo['file']) || !@getimagesize($logo['file'])) {
                continue;
            }
            $drawing = new Drawing();
            $drawing->setPath($logo['file']);
            $drawing->setHeight(self::HEIGHT);
            $drawings[] = $drawing;
        }

        $offset = 0;
        $count = count($drawings);
        foreach ($drawings as $drawing) {
            if ($count > 1) {
                $drawing->setWidthAndHeight((int) floor((self::SHARED_WIDTH - self::GAP * ($count - 1)) / $count), self::HEIGHT);
                $drawing->setOffsetX($offset);
                $offset += $drawing->getWidth() + self::GAP;
            }
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheet);
        }
    }
}
