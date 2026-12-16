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

        // Strip dangerous executable URL schemes left as plain text after tag removal.
        // Do not strip the ordinary word "data:" from prose.
        $plain = preg_replace('/\b(?:javascript|vbscript)\s*:/i', '', $plain) ?? $plain;

        return trim($plain);
    }
}
