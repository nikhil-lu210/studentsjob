<?php

namespace App\Support\Jobs;

use App\Models\JobListing;
use Illuminate\Support\Facades\Auth;
use Vinkla\Hashids\Facades\Hashids;

class JobIdEncoder
{
    /**
     * Encode a job listing primary key to an opaque Hashids string.
     */
    public function encode(int $id): string
    {
        return Hashids::connection('jobs')->encode($id);
    }

    /**
     * Decode a Hashids string to a listing id, or null if invalid.
     */
    public function decode(string $hash): ?int
    {
        $decoded = Hashids::connection('jobs')->decode($hash);

        if ($decoded === [] || ! isset($decoded[0])) {
            return null;
        }

        return (int) $decoded[0];
    }

    /**
     * Resolve a Hashids string to a listing that is open to students, or null.
     */
    public function findPublished(string $hash): ?JobListing
    {
        $id = $this->decode($hash);

        if ($id === null) {
            return null;
        }

        return JobListing::query()
            ->openToStudents()
            ->visibleToStudentInstitution(Auth::user()?->institution_id)
            ->withinWorkAllowance(Auth::user())
            ->with('sector')
            ->find($id);
    }

    /**
     * Resolve a Hashids string to any listing row (employer edit / applicants).
     */
    public function findAny(string $hash): ?JobListing
    {
        $id = $this->decode($hash);

        if ($id === null) {
            return null;
        }

        return JobListing::query()->with('sector')->find($id);
    }
}
