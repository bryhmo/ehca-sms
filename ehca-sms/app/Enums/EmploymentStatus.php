<?php

namespace App\Enums;

enum EmploymentStatus: string
{
    case Active = 'Active';
    case OnLeave = 'On Leave';
    case Suspended = 'Suspended';
    case Retired = 'Retired';
    case Resigned = 'Resigned';
}
