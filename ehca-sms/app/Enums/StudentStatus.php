<?php

namespace App\Enums;

enum StudentStatus: string
{
    case Active      = 'Active';
    case Suspended   = 'Suspended';
    case Graduated   = 'Graduated';
    case Transferred = 'Transferred';
    case Withdrawn   = 'Withdrawn';
}
