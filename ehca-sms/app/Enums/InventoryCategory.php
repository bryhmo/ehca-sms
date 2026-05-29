<?php

namespace App\Enums;

enum InventoryCategory: string
{
    case IctEquipment   = 'ICT Equipment';
    case Furniture      = 'Furniture';
    case SchoolAssets   = 'School Assets';
    case SportsEquipment = 'Sports Equipment';
}
