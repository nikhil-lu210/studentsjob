<?php

namespace App\Enums;

enum EmployerInstitutionStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
}
