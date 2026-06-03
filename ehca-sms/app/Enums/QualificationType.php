<?php

namespace App\Enums;

enum QualificationType: string
{
    case SSCE = 'SSCE';
    case ND = 'ND';
    case HND = 'HND';
    case BSc = 'BSc';
    case BEd = 'BEd';
    case BA = 'BA';
    case MSc = 'MSc';
    case MEd = 'MEd';
    case MBA = 'MBA';
    case PhD = 'PhD';
    case ProfessionalCertification = 'Professional Certification';
    case Other = 'Other';

    /**
     * Get all qualification type values
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get qualification type options for forms
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(function ($case) {
            return [$case->value => $case->value];
        })->toArray();
    }
}
