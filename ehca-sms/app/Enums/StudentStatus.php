<?php

namespace App\Enums;

enum StudentStatus: string
{
    case Active      = 'Active';
    case Graduated   = 'Graduated';
    case Transferred = 'Transferred';
    case Withdrawn   = 'Withdrawn';
}
