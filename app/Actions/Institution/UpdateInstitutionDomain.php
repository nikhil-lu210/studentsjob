<?php

namespace App\Actions\Institution;

use App\Models\Institution;
use App\Models\User;
use App\Support\Auth\UniversityEmailGate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UpdateInstitutionDomain
{
    public function __construct(
        protected UniversityEmailGate $universityEmailGate,
    ) {}

    /**
     * Update the institution domain and rewrite matching user emails.
     *
     * @return int Number of user emails updated
     *
     * @throws ValidationException
     */
    public function __invoke(Institution $institution, string $newDomain): int
    {
        $new = $this->universityEmailGate->assertApprovingDomainAllowed($newDomain);
        $old = filled($institution->domain) ? (string) $institution->domain : null;

        if ($old !== null && Str::lower($old) === $new) {
            return 0;
        }

        if (
            Institution::query()
                ->where('domain', $new)
                ->whereKeyNot($institution->id)
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'domain' => [__('That university email domain is already registered. Contact support if you need access.')],
            ]);
        }

        return DB::transaction(function () use ($institution, $old, $new): int {
            $updated = 0;

            if ($old !== null) {
                $users = User::query()
                    ->where('institution_id', $institution->id)
                    ->whereRaw('LOWER(email) LIKE ?', ['%@'.Str::lower($old)])
                    ->lockForUpdate()
                    ->get();

                foreach ($users as $user) {
                    $local = Str::before($user->email, '@');
                    $normalized = $this->universityEmailGate->normalize($local.'@'.$new);

                    if ($normalized === null) {
                        throw ValidationException::withMessages([
                            'domain' => [__('Could not rewrite one or more user emails for the new domain.')],
                        ]);
                    }

                    if (
                        User::query()
                            ->where('email', $normalized)
                            ->whereKeyNot($user->id)
                            ->exists()
                    ) {
                        throw ValidationException::withMessages([
                            'domain' => [__('Updating this domain would conflict with an existing email address.')],
                        ]);
                    }

                    if ($user->email !== $normalized) {
                        $user->forceFill(['email' => $normalized])->save();
                        $updated++;
                    }
                }
            }

            $institution->forceFill(['domain' => $new])->save();

            activity()
                ->performedOn($institution)
                ->event('domain_updated')
                ->withProperties([
                    'old_domain' => $old,
                    'new_domain' => $new,
                    'emails_updated' => $updated,
                ])
                ->log('institution domain updated');

            return $updated;
        });
    }
}
