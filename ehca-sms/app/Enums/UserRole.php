<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdministrator = 'super_administrator';
    case Principal          = 'principal';
    case VpAcademics        = 'vp_academics';
    case VpAdministration   = 'vp_administration';
    case Bursar             = 'bursar';
    case Teacher            = 'teacher';
    case Parent             = 'parent';
}
