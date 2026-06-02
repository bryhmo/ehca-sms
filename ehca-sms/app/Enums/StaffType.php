<?php

namespace App\Enums;

enum StaffType: string
{
    case Teaching = 'Teaching';
    case NonTeaching = 'Non-Teaching';
    case Administrative = 'Administrative';
}
