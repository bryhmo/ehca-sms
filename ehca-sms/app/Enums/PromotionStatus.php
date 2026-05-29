<?php

namespace App\Enums;

enum PromotionStatus: string
{
    case Promoted  = 'Promoted';
    case Repeated  = 'Repeated';
    case Graduated = 'Graduated';
}
