<?php

namespace App\Support\Text;

use Stevebauman\Purify\Facades\Purify;

class PlainTextSanitizer
{
    public function clean(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        $purified = Purify::clean($value);
        $plain = html_entity_decode(strip_tags($purified), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Remove dangerous URL schemes that can remain as plain text after tag stripping.
        $plain = preg_replace('/\b(?:javascript|data|vbscript)\s*:/i', '', $plain) ?? $plain;

        return trim($plain);
    }
}
