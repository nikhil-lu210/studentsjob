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
        $this->ensureIsNotRateLimited();

        $evaluation = $this->universityEmailGate->evaluate((string) ($input['email'] ?? ''));

        if (! $evaluation->approved || $evaluation->normalizedEmail === null) {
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

        $validator->validate();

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

    protected function ensureIsNotRateLimited(): void
    {
        $key = $this->registrationThrottleKey();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            abort(429, __('Too many registration attempts. Please try again in a minute.'));
        }

        RateLimiter::hit($key, 60);
    }

    protected function registrationThrottleKey(): string
    {
        return 'register:'.request()->ip();
    }
}
