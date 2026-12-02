<?php

namespace App\Enums;

enum StudentStatus: string
{
    case Cypriot = 'cypriot';
    case Eu = 'eu';
    case ThirdCountry = 'third_country';
}
