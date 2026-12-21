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
        if (str_starts_with(static::class, 'App\\Models\\Inspection\\Calibration\\')) {
            $this->mergeFillable(['certificate_logos']);
        }
    }

    /**
     * Get the related Inspection Logo based on the current model.
     * 
     * @return string|bool
     */
    public function getInspectionLogoAttribute()
    {
        // Fetch the related Inspection Logo based on the current model's class
        $inspectionLogo = InspectionLogo::query()
            ->whereJsonContains('related_inspections', get_class($this))
            ->first();
        
        // Return the logo or false if no related logo is found
        return $inspectionLogo ? $inspectionLogo->logo : false;
    }

    /**
     * Optional second logo of the related Inspection Logo (replaces the Rig Solution logo on calibration certificates).
     *
     * @return string|bool
     */
    public function getInspectionSecondLogoAttribute()
    {
        $inspectionLogo = InspectionLogo::query()
            ->whereJsonContains('related_inspections', get_class($this))
            ->first();

        return $inspectionLogo && $inspectionLogo->second_logo ? $inspectionLogo->second_logo : false;
    }

    /**
     * Which header logos the calibration certificates show (InspectionLogo::CERTIFICATE_LOGOS), "both" when not set.
     *
     * @return string
     */
    public function getInspectionCertificateLogosAttribute(): string
    {
        // the choice made on this certificate wins over the setting of its report type
        $own = $this->attributes['certificate_logos'] ?? null;
        if ($own && isset(InspectionLogo::CERTIFICATE_LOGOS[$own])) {
            return $own;
        }

        $inspectionLogo = InspectionLogo::query()
            ->whereJsonContains('related_inspections', get_class($this))
            ->first();

        $mode = $inspectionLogo ? $inspectionLogo->certificate_logos : null;

        return isset(InspectionLogo::CERTIFICATE_LOGOS[$mode]) ? $mode : 'both';
    }
}
