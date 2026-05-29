<?php

namespace App\Enums;

enum NotificationStatus: string
{
    case Pending = 'Pending';
    case Sent    = 'Sent';
    case Failed  = 'Failed';
}
