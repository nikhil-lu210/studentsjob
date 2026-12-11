<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Enums\EmployerApprovalStatus;
use App\Enums\EmployerInstitutionStatus;
use App\Enums\Role;
use App\Models\Employer;
use App\Models\EmployerInstitution;
use App\Models\Institution;
use App\Models\InstitutionEmailDomain;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\Auth\UniversityEmailGate;
use App\Support\Text\PlainTextSanitizer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Spatie\Permission\Models\Role as RoleModel;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    public function __construct(
        protected UniversityEmailGate $universityEmailGate,
        protected PlainTextSanitizer $sanitizer,
    ) {}

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): User
    {
        $role = (string) ($input['role'] ?? Role::Student->value);

        if ($role === Role::Employer->value) {
            return $this->createEmployer($input);
        }

        if ($role === Role::Institute->value) {
            return $this->createInstitute($input);
        }

        return $this->createStudent($input);
    }

    /**
     * @param  array<string, mixed>  $input
     */
    protected function createStudent(array $input): User
    {
        $institutionId = (int) ($input['institution_id'] ?? 0);
        $studentId = trim((string) ($input['student_id'] ?? ''));

        $emailLocal = $this->normalizeEmailLocal((string) ($input['email_local'] ?? ''));

        $emailLocalFieldValidator = Validator::make(
            ['email_local' => $emailLocal],
            ['email_local' => ['required', 'string', 'max:64']],
        );

        if ($emailLocalFieldValidator->fails()) {
            $this->assertWithinRateLimits(null);
            $this->recordRegistrationFailure(null);

            throw new ValidationException($emailLocalFieldValidator);
        }

        $institution = Institution::query()
            ->with(['emailDomains' => fn ($q) => $q->where('is_active', true)])
            ->whereKey($institutionId)
            ->where('is_active', true)
            ->first();

        $hasSingleActiveDomain = $institution !== null
            && $institution->emailDomains->count() === 1;
        $domain = $hasSingleActiveDomain ? $institution->singleActiveDomain() : null;

        if ($institution === null || $domain === null) {
            $this->assertWithinRateLimits(null);
            $this->recordRegistrationFailure(null);

            throw ValidationException::withMessages([
                'institution_id' => [__('Select your university from the list.')],
            ]);
        }

        $composed = $emailLocal.'@'.$domain;
        $evaluation = $this->universityEmailGate->evaluate($composed);
        $this->assertWithinRateLimits($evaluation->normalizedEmail);

        if (! $evaluation->approved || $evaluation->normalizedEmail === null) {
            $this->recordRegistrationFailure($evaluation->normalizedEmail);

            throw ValidationException::withMessages([
                'email' => [$evaluation->message],
            ]);
        }

        $normalizedHost = Str::after($evaluation->normalizedEmail, '@');
        if ($normalizedHost !== Str::lower($domain)) {
            $this->recordRegistrationFailure($evaluation->normalizedEmail);

            throw ValidationException::withMessages([
                'email' => [$this->universityEmailGate->defaultRejectionMessage()],
            ]);
        }

        if (
            $evaluation->institutionId !== null
            && $evaluation->institutionId !== $institution->id
        ) {
            $this->recordRegistrationFailure($evaluation->normalizedEmail);

            throw ValidationException::withMessages([
                'email' => [$this->universityEmailGate->defaultRejectionMessage()],
            ]);
        }

        $input['email'] = $evaluation->normalizedEmail;
        $input['name'] = trim((string) ($input['name'] ?? ''));
        $input['student_id'] = $studentId;
        $input['institution_id'] = $institution->id;

        $validator = Validator::make($input, [
            ...$this->profileRulesWithoutEmailUnique(),
            'institution_id' => ['required', 'integer'],
            'student_id' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => $this->passwordRules(),
            'role' => ['nullable', Rule::in([Role::Student->value])],
        ]);

        $validator->after(function ($validator) use ($input): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            if (User::query()->where('email', $input['email'])->exists()) {
                $validator->errors()->add('email', $this->universityEmailGate->defaultRejectionMessage());
            }

            foreach (StudentProfile::studentIdUniquenessErrors($input['student_id']) as $field => $messages) {
                foreach ($messages as $message) {
                    $validator->errors()->add($field, $message);
                }
            }
        });

        if ($validator->fails()) {
            $this->recordRegistrationFailure($evaluation->normalizedEmail);

            throw new ValidationException($validator);
        }

        return DB::transaction(function () use ($input, $institution): User {
            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => $input['password'],
                'institution_id' => $institution->id,
            ]);

            RoleModel::findOrCreate(Role::Student->value);
            $user->assignRole(Role::Student->value);

            StudentProfile::query()->create([
                'user_id' => $user->id,
                'institution_id' => $institution->id,
                'student_id' => $input['student_id'],
            ]);

            return $user;
        });
    }

    /**
     * @param  array<string, mixed>  $input
     */
    protected function createInstitute(array $input): User
    {
        $institutionName = $this->sanitizer->clean((string) ($input['institution_name'] ?? ''));
        $name = $this->sanitizer->clean((string) ($input['name'] ?? ''));

        $emailLocal = $this->normalizeEmailLocal((string) ($input['email_local'] ?? ''));

        $emailLocalFieldValidator = Validator::make(
            ['email_local' => $emailLocal],
            ['email_local' => ['required', 'string', 'max:64']],
        );

        if ($emailLocalFieldValidator->fails()) {
            $this->assertWithinRateLimits(null);
            $this->recordRegistrationFailure(null);

            throw new ValidationException($emailLocalFieldValidator);
        }

        try {
            $domain = $this->universityEmailGate->assertApprovingDomainAllowed((string) ($input['domain'] ?? ''));
        } catch (ValidationException $exception) {
            $this->assertWithinRateLimits(null);
            $this->recordRegistrationFailure(null);

            throw $exception;
        }

        if (InstitutionEmailDomain::query()->where('domain', $domain)->exists()) {
            $this->assertWithinRateLimits(null);
            $this->recordRegistrationFailure(null);

            throw ValidationException::withMessages([
                'domain' => [__('That university email domain is already registered. Contact support if you need access.')],
            ]);
        }

        $email = $emailLocal.'@'.$domain;
        $this->assertWithinRateLimits($email);

        $takenEmailMessage = $this->universityEmailGate->defaultRejectionMessage();

        $input['institution_name'] = $institutionName;
        $input['name'] = $name;
        $input['email'] = $email;
        $input['domain'] = $domain;
        $input['email_local'] = $emailLocal;

        $validator = Validator::make($input, [
            'institution_name' => ['required', 'string', 'min:2', 'max:255'],
            ...$this->profileRulesWithoutEmailUnique(),
            'domain' => ['required', 'string', 'max:255'],
            'email_local' => ['required', 'string', 'max:64'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => $this->passwordRules(),
            'role' => ['nullable', Rule::in([Role::Institute->value])],
        ]);

        $validator->after(function ($validator) use ($input, $takenEmailMessage): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            if (User::query()->where('email', $input['email'])->exists()) {
                $validator->errors()->add('email', $takenEmailMessage);
            }
        });

        if ($validator->fails()) {
            $this->recordRegistrationFailure($email);

            throw new ValidationException($validator);
        }

        return DB::transaction(function () use ($input, $institutionName, $domain, $email): User {
            $baseSlug = Str::slug($institutionName);
            $slug = $baseSlug !== '' ? $baseSlug : 'institution';
            $suffix = 2;

            while (Institution::query()->where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$suffix;
                $suffix++;
            }

            $institution = Institution::query()->create([
                'name' => $institutionName,
                'slug' => $slug,
                'is_active' => false,
                'support_email' => $email,
                'support_label' => (string) config('registration.support_label'),
            ]);

            InstitutionEmailDomain::query()->create([
                'institution_id' => $institution->id,
                'domain' => $domain,
                'is_active' => false,
            ]);

            $user = User::create([
                'name' => $input['name'],
                'email' => $email,
                'password' => $input['password'],
                'institution_id' => $institution->id,
            ]);

            RoleModel::findOrCreate(Role::Institute->value);
            $user->assignRole(Role::Institute->value);

            return $user;
        });
    }

    protected function normalizeEmailLocal(string $value): string
    {
        $value = Str::lower(trim($value));

        if ($value === '') {
            return '';
        }

        if (str_contains($value, '@')) {
            $value = Str::before($value, '@');
        }

        return trim($value);
    }

    /**
     * @param  array<string, mixed>  $input
     */
    protected function createEmployer(array $input): User
    {
        $normalizedEmail = $this->normalizeEmployerEmail((string) ($input['email'] ?? ''));
        $this->assertWithinRateLimits($normalizedEmail !== '' ? $normalizedEmail : null);

        $companyName = $this->sanitizer->clean((string) ($input['company_name'] ?? $input['name'] ?? ''));
        $registrationId = $this->sanitizer->clean((string) ($input['registration_id'] ?? ''));
        $phone = $this->sanitizer->clean((string) ($input['phone'] ?? ''));

        $input['company_name'] = $companyName;
        $input['registration_id'] = $registrationId;
        $input['phone'] = $phone === '' ? null : $phone;
        $input['name'] = $companyName;
        $input['email'] = $normalizedEmail;

        $takenEmailMessage = $this->universityEmailGate->defaultRejectionMessage();

        $validator = Validator::make($input, [
            'company_name' => ['required', 'string', 'min:2', 'max:255'],
            'registration_id' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'min:5', 'max:40'],
            'institution_ids' => ['required', 'array', 'min:1'],
            'institution_ids.*' => ['integer', 'distinct', Rule::exists('institutions', 'id')->where(fn ($q) => $q->where('is_active', true))],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => $this->passwordRules(),
            'role' => ['required', Rule::in([Role::Employer->value])],
        ]);

        $validator->after(function ($validator) use ($input, $takenEmailMessage): void {
            $errors = $validator->errors();
            foreach ($errors->keys() as $key) {
                if (preg_match('/^institution_ids\.\d+$/', $key) === 1) {
                    foreach ($errors->get($key) as $message) {
                        $errors->add('institution_ids', $message);
                    }
                }
            }

            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            if (User::query()->where('email', $input['email'])->exists()) {
                $validator->errors()->add('email', $takenEmailMessage);
            }
        });

        if ($validator->fails()) {
            $this->recordRegistrationFailure($normalizedEmail !== '' ? $normalizedEmail : null);

            throw new ValidationException($validator);
        }

        $user = DB::transaction(function () use ($input): User {
            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => $input['password'],
            ]);

            RoleModel::findOrCreate(Role::Employer->value);
            $user->assignRole(Role::Employer->value);

            $employer = Employer::query()->create([
                'user_id' => $user->id,
                'company_name' => $input['company_name'],
                'registration_id' => $input['registration_id'],
                'phone' => $input['phone'],
                'approval_status' => EmployerApprovalStatus::Approved,
            ]);

            $ids = array_values(array_unique(array_map('intval', $input['institution_ids'] ?? [])));
            foreach ($ids as $institutionId) {
                EmployerInstitution::query()->create([
                    'employer_id' => $employer->id,
                    'institution_id' => $institutionId,
                    'status' => EmployerInstitutionStatus::Pending,
                ]);
            }

            return $user;
        });

        // Successful employer sign-ups also consume rate-limit budget.
        $this->recordRegistrationFailure($normalizedEmail !== '' ? $normalizedEmail : null);

        return $user;
    }

    protected function normalizeEmployerEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected function profileRulesWithoutEmailUnique(): array
    {
        return [
            'name' => $this->nameRules(),
        ];
    }

    protected function assertWithinRateLimits(?string $normalizedEmail): void
    {
        $message = (string) config('registration.rate_limit_message');

        if (RateLimiter::tooManyAttempts($this->ipThrottleKey(), $this->ipMaxAttempts())) {
            throw ValidationException::withMessages([
                'email' => [$message],
            ]);
        }

        if (
            $normalizedEmail !== null
            && RateLimiter::tooManyAttempts($this->emailThrottleKey($normalizedEmail), $this->emailMaxAttempts())
        ) {
            throw ValidationException::withMessages([
                'email' => [$message],
            ]);
        }
    }

    protected function recordRegistrationFailure(?string $normalizedEmail): void
    {
        RateLimiter::hit($this->ipThrottleKey(), $this->ipDecaySeconds());

        if ($normalizedEmail !== null) {
            RateLimiter::hit($this->emailThrottleKey($normalizedEmail), $this->emailDecaySeconds());
        }
    }

    protected function ipThrottleKey(): string
    {
        return 'register:ip:'.sha1((string) request()->ip());
    }

    protected function emailThrottleKey(string $normalizedEmail): string
    {
        return 'register:email:'.hash('sha256', $normalizedEmail);
    }

    protected function ipMaxAttempts(): int
    {
        return (int) config('registration.rate_limits.ip.max_attempts', 60);
    }

    protected function ipDecaySeconds(): int
    {
        return (int) config('registration.rate_limits.ip.decay_seconds', 600);
    }

    protected function emailMaxAttempts(): int
    {
        return (int) config('registration.rate_limits.email.max_attempts', 5);
    }

    protected function emailDecaySeconds(): int
    {
        return (int) config('registration.rate_limits.email.decay_seconds', 1800);
    }
}
