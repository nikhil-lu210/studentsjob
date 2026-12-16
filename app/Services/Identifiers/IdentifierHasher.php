<?php

namespace App\Services\Identifiers;

use RuntimeException;

class IdentifierHasher
{
    public function normalize(string $value): string
    {
        $value = trim($value);
        $value = strtoupper($value);

        return (string) preg_replace('/[\s\-\.]/', '', $value);
    }

    public function hash(string $normalizedValue): string
    {
        return hash_hmac('sha256', $normalizedValue, $this->hashKey());
    }

    public function hashRaw(string $value): string
    {
        return $this->hash($this->normalize($value));
    }

    protected function hashKey(): string
    {
        $key = config('identifiers.hash_key');

        if (! is_string($key) || $key === '') {
            throw new RuntimeException(
                'IDENTIFIER_HASH_KEY is not configured. Set it in the environment before storing student identifiers.',
            );
        }

        return $key;
    }
}
