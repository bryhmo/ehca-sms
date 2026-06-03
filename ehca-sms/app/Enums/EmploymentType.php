<?php

namespace App\Enums;

enum EmploymentType: string
{
    case FullTime = 'Full Time';
    case PartTime = 'Part Time';
    case Contract = 'Contract';
    case Temporary = 'Temporary';

    /**
     * Get all employment type values
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get employment type options for forms
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(function ($case) {
            return [$case->value => $case->value];
        })->toArray();
    }
}
