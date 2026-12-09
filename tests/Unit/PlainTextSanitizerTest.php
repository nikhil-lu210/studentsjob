<?php

namespace Tests\Unit;

use App\Support\Text\PlainTextSanitizer;
use Tests\TestCase;

class PlainTextSanitizerTest extends TestCase
{
    public function test_keeps_plain_data_colon_text_but_strips_javascript_scheme(): void
    {
        $sanitizer = app(PlainTextSanitizer::class);

        $clean = $sanitizer->clean(
            'Please attach the survey data: sheet before Friday. Avoid javascript:alert(1) links.'
        );

        $this->assertStringContainsString('data:', $clean);
        $this->assertStringContainsString('survey data: sheet', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
    }
}
