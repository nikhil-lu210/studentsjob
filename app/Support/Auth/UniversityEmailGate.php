<?php

namespace App\Support\Auth;

use App\Models\InstitutionEmailDomain;
use Illuminate\Support\Str;

class UniversityEmailGate
{
    public function defaultRejectionMessage(): string
    {
        return $this->formatMessage(
            (string) config('registration.support_label'),
            (string) config('registration.support_email'),
        );
    }

    public function normalize(string $email): ?string
    {
        $email = trim($email);

        if ($email === '') {
            return null;
        }

        $email = Str::lower($email);
        $parts = explode('@', $email);

        if (count($parts) !== 2) {
            return null;
        }

        [$local, $domain] = $parts;

        if ($local === '' || $domain === '') {
            return null;
        }

        $domain = rtrim($domain, '.');

        if ($domain === '' || str_contains($domain, '..') || str_starts_with($domain, '.') || str_ends_with($domain, '.')) {
            return null;
        }

        if (preg_match('/[^\x20-\x7e]/', $domain) === 1) {
            if (! function_exists('idn_to_ascii')) {
                return null;
            }

            $ascii = idn_to_ascii($domain, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);

            if ($ascii === false) {
                return null;
            }

            $domain = Str::lower($ascii);
        }

        if (! $this->isSafeHostname($domain)) {
            return null;
        }

        return $local.'@'.$domain;
    }

    public function normalizeDomain(string $domain): ?string
    {
        $normalized = $this->normalize('local@'.trim($domain));

        if ($normalized === null) {
            return null;
        }

        return Str::after($normalized, '@');
    }

    public function evaluate(string $email): UniversityEmailEvaluation
    {
        $normalized = $this->normalize($email);

        if ($normalized === null) {
            return new UniversityEmailEvaluation(false, null, $this->defaultRejectionMessage());
        }

        $host = Str::after($normalized, '@');

        $row = InstitutionEmailDomain::query()
            ->with('institution')
            ->where('domain', $host)
            ->first();

        if ($row === null) {
            return new UniversityEmailEvaluation(false, $normalized, $this->defaultRejectionMessage());
        }

        $institution = $row->institution;

        if ($row->is_active && $institution !== null && $institution->is_active) {
            return new UniversityEmailEvaluation(true, $normalized, $this->defaultRejectionMessage());
        }

        $label = filled($institution?->support_label)
            ? (string) $institution->support_label
            : (string) config('registration.support_label');
        $supportEmail = filled($institution?->support_email)
            ? (string) $institution->support_email
            : (string) config('registration.support_email');

        return new UniversityEmailEvaluation(
            false,
            $normalized,
            $this->formatMessage($label, $supportEmail),
        );
    }

    protected function formatMessage(string $label, string $email): string
    {
        return str_replace(
            [':label', ':email'],
            [$label, $email],
            (string) config('registration.rejection_message'),
        );
    }

    protected function isSafeHostname(string $domain): bool
    {
        return (bool) preg_match(
            '/^(?:[a-z0-9](?:[a-z0-9\-]*[a-z0-9])?\.)+[a-z]{2,}$|^[a-z0-9](?:[a-z0-9\-]*[a-z0-9])?$/',
            $domain,
        );
    }
}
