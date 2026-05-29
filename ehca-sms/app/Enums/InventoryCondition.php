<?php

namespace App\Enums;

enum InventoryCondition: string
{
    case Good           = 'Good';
    case Fair           = 'Fair';
    case Poor           = 'Poor';
    case Decommissioned = 'Decommissioned';
}
