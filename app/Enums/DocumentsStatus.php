<?php

namespace App\Enums;

enum DocumentsStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
}
