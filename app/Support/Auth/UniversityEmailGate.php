<?php

namespace App\Support\Auth;

use App\Models\InstitutionEmailDomain;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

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

    /**
     * Validate a domain host for Super Admin approval lists.
     *
     * @throws ValidationException
     */
    public function assertApprovingDomainAllowed(string $domain): string
    {
        $normalized = $this->normalizeDomain($domain);

        if ($normalized === null) {
            throw ValidationException::withMessages([
                'domain' => __('Enter a valid email domain host (letters, numbers, dots, hyphens).'),
            ]);
        }

        if (! str_contains($normalized, '.')) {
            throw ValidationException::withMessages([
                'domain' => __('Use a full domain with a dot (for example university.edu), not a single word.'),
            ]);
        }

        if ($this->isBlockedPublicSuffix($normalized)) {
            throw ValidationException::withMessages([
                'domain' => __('That looks like a shared public suffix (for example ac.cy), not a full university domain. Add the full host students use.'),
            ]);
        }

        if ($this->isBlockedFreeMailDomain($normalized)) {
            throw ValidationException::withMessages([
                'domain' => __('Free mail providers cannot be approved for student registration.'),
            ]);
        }

        return $normalized;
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
            return new UniversityEmailEvaluation(
                true,
                $normalized,
                $this->defaultRejectionMessage(),
                $institution->id,
            );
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
            $institution?->id,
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

    protected function isBlockedPublicSuffix(string $domain): bool
    {
        /** @var list<string> $suffixes */
        $suffixes = config('registration.blocked_public_suffixes', []);

        return in_array($domain, $suffixes, true);
    }

    protected function isBlockedFreeMailDomain(string $domain): bool
    {
        /** @var list<string> $providers */
        $providers = config('registration.blocked_free_mail_domains', []);

        return in_array($domain, $providers, true);
    }
}
