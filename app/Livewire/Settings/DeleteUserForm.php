<?php

namespace App\Livewire\Settings;

use App\Concerns\PasswordValidationRules;
use App\Livewire\Actions\Logout;
use App\Services\Student\StudentAccountPurger;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DeleteUserForm extends Component
{
    use PasswordValidationRules;

    public string $password = '';

    public bool $confirmOpen = false;

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout, StudentAccountPurger $purger): void
    {
        $this->validate([
            'password' => $this->currentPasswordRules(),
        ]);

        $user = Auth::user();

        $purger->purge($user);

        tap($user, $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}
