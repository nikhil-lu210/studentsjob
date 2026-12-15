<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\StudentProfile;
use App\Notifications\PortalNotice;
use App\Support\Notifications\PortalNotifier;
use App\Support\Student\StudentStudySummary;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class StudentShow extends Component
{
    use InteractsWithPortal;

    public StudentProfile $profile;

    public bool $banOpen = false;

    public string $banReason = '';

    public function openBan(): void
    {
        $this->banReason = '';
        $this->resetErrorBag();
        $this->banOpen = true;
    }

    public function banStudent(PlainTextSanitizer $sanitizer, PortalNotifier $notifier): void
    {
        $reason = $sanitizer->clean($this->banReason);

        if (mb_strlen($reason) < 5) {
            throw ValidationException::withMessages([
                'banReason' => __('A reason of at least 5 characters is required.'),
            ]);
        }

        $user = $this->profile->user;
        if ($user === null) {
            abort(404);
        }

        $user->banned_at = now();
        $user->save();
        DB::table('sessions')->where('user_id', $user->id)->delete();

        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->withProperties(['reason' => $reason, 'student_profile_id' => $this->profile->id])
            ->log('student.banned');

        $notifier->send($user, new PortalNotice(
            __('Account suspended'),
            __('Your account was suspended. :reason', ['reason' => $reason]),
            '/login',
            __('Sign in'),
        ));

        $this->banOpen = false;
        $this->profile->refresh()->load('user');
        $this->toast(__('Student banned. They can no longer sign in.'));
    }

    public function unbanStudent(PortalNotifier $notifier): void
    {
        $user = $this->profile->user;
        if ($user === null) {
            abort(404);
        }

        $user->banned_at = null;
        $user->save();

        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->log('student.unbanned');

        $notifier->send($user, new PortalNotice(
            __('Account restored'),
            __('Your account can sign in again.'),
            '/login',
            __('Sign in'),
        ));

        $this->profile->refresh()->load('user');
        $this->toast(__('Student restored.'));
    }

    public function render()
    {
        $this->profile->loadMissing(['user', 'institution', 'program']);
        $study = app(StudentStudySummary::class)->forProfile($this->profile);
        $applications = $this->profile->jobApplications()
            ->with(['jobListing.employer'])
            ->latest('id')
            ->limit(20)
            ->get();

        return $this->portalView(
            'livewire.admin.student-show',
            'students',
            'Students',
            $this->profile->user?->name ?: __('Student'),
            [
                'profile' => $this->profile,
                'study' => $study,
                'applications' => $applications,
            ],
            'Super Admin',
        );
    }
}
