<?php

namespace App\Support\Mail;

use App\Models\MailSetting;
use Symfony\Component\Mime\Email;

class DemoNotice
{
    public const MARKER = 'data-studentsjob-demo';

    public static function apply(Email $message): void
    {
        if (! (bool) MailSetting::current()?->demo_notice) {
            return;
        }

        $html = $message->getHtmlBody();

        if (is_string($html) && $html !== '' && ! str_contains($html, self::MARKER)) {
            $banner = view('mail.partials.demo-notice')->render();
            $stamped = preg_replace('/<body\b[^>]*>/i', '$0'.$banner, $html, 1);
            $message->html(is_string($stamped) && $stamped !== $html ? $stamped : $banner.$html);
        }

        $text = $message->getTextBody();
        $plain = self::plain();

        if (is_string($text) && $text !== '' && ! str_contains($text, $plain)) {
            $message->text($plain."\n\n".$text);
        }
    }

    public static function plain(): string
    {
        return "STUDENTSJOB THESIS DEMO\n"
            .'This email was sent from the StudentsJob development environment, built by the thesis author at Neapolis University Paphos as part of the MSc in Information System & Digital Innovation, supervised by Dr. Salomi Evripidou. '
            .'The thesis is "Design and Evaluation of a Schedule- and Constraint-Aware Web Platform for Student and Graduate Employment Matching in Cyprus."'."\n"
            .'This is a demonstration message, not an official notice from a university or an employer. '
            .'If you were not expecting it, please ignore it.';
    }
}
