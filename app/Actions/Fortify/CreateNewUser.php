<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Enums\Role;
use App\Models\User;
use App\Support\Auth\UniversityEmailGate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Spatie\Permission\Models\Role as RoleModel;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    public function __construct(
        protected UniversityEmailGate $universityEmailGate,
    ) {}

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        $evaluation = $this->universityEmailGate->evaluate((string) ($input['email'] ?? ''));

        $this->assertWithinRateLimits($evaluation->normalizedEmail);

        if (! $evaluation->approved || $evaluation->normalizedEmail === null) {
            $this->recordRegistrationFailure($evaluation->normalizedEmail);

            throw ValidationException::withMessages([
                'email' => [$evaluation->message],
            ]);
        }

        $input['email'] = $evaluation->normalizedEmail;

        $validator = Validator::make($input, [
            ...$this->profileRulesWithoutEmailUnique(),
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => $this->passwordRules(),
        ]);

        $validator->after(function ($validator) use ($input): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            if (User::query()->where('email', $input['email'])->exists()) {
                $validator->errors()->add(
                    'email',
                    $this->universityEmailGate->defaultRejectionMessage(),
                );
            }
        });

        if ($validator->fails()) {
            $this->recordRegistrationFailure($evaluation->normalizedEmail);

            throw new ValidationException($validator);
        }

        $user = User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'password' => $input['password'],
        ]);

        RoleModel::findOrCreate(Role::Student->value);
        $user->assignRole(Role::Student->value);

        return $user;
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
