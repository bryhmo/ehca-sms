<?php

namespace App\Enums;

enum InvoiceStatus: string
{
    case Unpaid  = 'Unpaid';
    case Partial = 'Partial';
    case Paid    = 'Paid';
}
