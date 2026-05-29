<?php

namespace App\Enums;

enum NotificationChannel: string
{
    case SMS   = 'SMS';
    case Email = 'Email';
}
