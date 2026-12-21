<?php

namespace App\Support\Jobs;

use App\Models\JobListing;
use App\Support\BusinessClock;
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
            ->visibleToStudentInstitution(Auth::user()?->campusId())
            ->withinWorkAllowance(Auth::user())
            ->with(['sector', 'skills.skill'])
            ->find($id);
    }

    /**
     * A published role a student may open, including one that has hired everyone.
     * Hour limits still hide a role that is not full. The page explains a full role.
     */
    public function findForStudentVisit(string $hash): ?JobListing
    {
        $open = $this->findPublished($hash);

        if ($open !== null) {
            return $open;
        }

        $id = $this->decode($hash);

        if ($id === null) {
            return null;
        }

        $today = BusinessClock::todayDateString();

        $listing = JobListing::query()
            ->published()
            ->visibleToStudentInstitution(Auth::user()?->campusId())
            ->where(function ($query) use ($today): void {
                $query->whereNull('ends_on')->orWhereDate('ends_on', '>=', $today);
            })
            ->with(['sector', 'skills.skill'])
            ->withHiredCount()
            ->find($id);

        return $listing?->isFilled() ? $listing : null;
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

        return JobListing::query()->with(['sector', 'skills.skill'])->find($id);
    }
}
