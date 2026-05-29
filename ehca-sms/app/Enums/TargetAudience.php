<?php

namespace App\Enums;

enum TargetAudience: string
{
    case All      = 'All';
    case Staff    = 'Staff';
    case Parents  = 'Parents';
    case Students = 'Students';
}
