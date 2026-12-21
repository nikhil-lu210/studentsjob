<?php

namespace App\Livewire\Admin;

use App\Enums\Role;
use App\Livewire\Concerns\InteractsWithPortal;
use App\Models\MailSetting;
use Illuminate\Validation\Rule;
use Livewire\Component;

class EmailSettings extends Component
{
    use InteractsWithPortal;

    public string $mailer = 'smtp';

    public string $host = '';

    public string $port = '';

    public string $username = '';

    public string $password = '';

    public string $scheme = '';

    public string $fromAddress = '';

    public string $fromName = '';

    /** @var array<string, array{send: bool, receive: bool}> */
    public array $roleMail = [];

    public bool $demoNotice = false;

    public function mount(): void
    {
        $stored = MailSetting::current();
        $this->roleMail = MailSetting::defaultRoleMail();

        if ($stored === null) {
            $this->mailer = (string) config('mail.default', 'smtp');
            $this->host = (string) config('mail.mailers.smtp.host', '');
            $this->port = (string) config('mail.mailers.smtp.port', '');
            $this->username = (string) config('mail.mailers.smtp.username', '');
            $this->scheme = (string) config('mail.mailers.smtp.scheme', '');
            $this->fromAddress = (string) config('mail.from.address', '');
            $this->fromName = (string) config('mail.from.name', '');

            return;
        }

        $this->mailer = $stored->mailer ?: 'smtp';
        $this->host = (string) $stored->host;
        $this->port = $stored->port ? (string) $stored->port : '';
        $this->username = (string) $stored->username;
        $this->scheme = (string) $stored->scheme;
        $this->fromAddress = (string) $stored->from_address;
        $this->fromName = (string) $stored->from_name;
        $this->roleMail = array_replace_recursive($this->roleMail, $stored->role_mail ?? []);
        $this->demoNotice = (bool) $stored->demo_notice;
    }

    public function saveServer(): void
    {
        if ($this->scheme === 'null') {
            $this->scheme = '';
        }

        $this->validate([
            'mailer' => ['required', Rule::in(['smtp', 'log', 'sendmail'])],
            'host' => ['nullable', 'string', 'max:255'],
            'port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'username' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'max:255'],
            'scheme' => ['nullable', Rule::in(['', 'smtp', 'smtps'])],
            'fromAddress' => ['nullable', 'email', 'max:255'],
            'fromName' => ['nullable', 'string', 'max:255'],
        ]);

        $stored = MailSetting::query()->first() ?? new MailSetting;
        $stored->fill([
            'mailer' => $this->mailer,
            'host' => $this->host !== '' ? $this->host : null,
            'port' => $this->port !== '' ? (int) $this->port : null,
            'username' => $this->username !== '' ? $this->username : null,
            'scheme' => $this->scheme !== '' ? $this->scheme : null,
            'from_address' => $this->fromAddress !== '' ? $this->fromAddress : null,
            'from_name' => $this->fromName !== '' ? $this->fromName : null,
        ]);

        if (! $stored->exists) {
            $stored->role_mail = MailSetting::defaultRoleMail();
        }

        if ($this->password !== '') {
            $stored->password = $this->password;
        }

        $stored->save();
        $this->password = '';
        $stored->applyToConfig();
        $this->toast(__('Mail server saved.'));
    }

    public function saveRoles(): void
    {
        $this->validate([
            'roleMail' => ['required', 'array'],
        ]);

        $roles = MailSetting::defaultRoleMail();

        foreach ($roles as $role => $flags) {
            $roles[$role] = [
                'send' => (bool) ($this->roleMail[$role]['send'] ?? false),
                'receive' => (bool) ($this->roleMail[$role]['receive'] ?? false),
            ];
        }

        $stored = MailSetting::query()->first() ?? new MailSetting([
            'mailer' => 'smtp',
        ]);
        $stored->role_mail = $roles;
        $stored->save();
        $this->roleMail = $roles;
        $this->toast(__('Email rules saved.'));
    }

    public function saveDemoNotice(): void
    {
        $stored = MailSetting::query()->first() ?? new MailSetting([
            'mailer' => 'smtp',
            'role_mail' => MailSetting::defaultRoleMail(),
        ]);
        $stored->demo_notice = $this->demoNotice;
        $stored->save();
        $this->toast(__('Demo warning saved.'));
    }

    public function render()
    {
        return $this->portalView(
            'livewire.admin.email-settings',
            'settings-email',
            'Settings',
            __('Email'),
            [
                'roles' => collect(Role::cases())->map(fn (Role $role) => [
                    'value' => $role->value,
                    'label' => $role->label(),
                ])->all(),
            ],
            'Super Admin',
        );
    }
}
