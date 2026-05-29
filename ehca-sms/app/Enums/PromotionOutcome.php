<?php

namespace App\Enums;

enum PromotionOutcome: string
{
    case Promoted  = 'Promoted';
    case Repeated  = 'Repeated';
    case Graduated = 'Graduated';
}
