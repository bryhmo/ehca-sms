<?php

namespace App\Enums;

enum DisciplineType: string
{
    case Warning      = 'Warning';
    case Suspension   = 'Suspension';
    case Commendation = 'Commendation';
}
