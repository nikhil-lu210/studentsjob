<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;

class MailSetting extends Model
{
    protected $fillable = [
        'mailer',
        'host',
        'port',
        'username',
        'password',
        'scheme',
        'from_address',
        'from_name',
        'role_mail',
        'demo_notice',
    ];

    protected function casts(): array
    {
        return [
            'port' => 'integer',
            'password' => 'encrypted',
            'role_mail' => 'array',
            'demo_notice' => 'boolean',
        ];
    }

    /**
     * @return array<string, array{send: bool, receive: bool}>
     */
    public static function defaultRoleMail(): array
    {
        $roles = [];

        foreach (Role::cases() as $role) {
            $roles[$role->value] = ['send' => true, 'receive' => true];
        }

        return $roles;
    }

    public static function current(): ?self
    {
        return static::query()->first();
    }

    public function applyToConfig(): void
    {
        $config = [];

        if (filled($this->mailer)) {
            $config['mail.default'] = $this->mailer;
        }

        if (filled($this->host)) {
            $config['mail.mailers.smtp.host'] = $this->host;
        }

        if ($this->port) {
            $config['mail.mailers.smtp.port'] = $this->port;
        }

        if (filled($this->username)) {
            $config['mail.mailers.smtp.username'] = $this->username;
        }

        if (filled($this->password)) {
            $config['mail.mailers.smtp.password'] = $this->password;
        }

        if (filled($this->scheme)) {
            $config['mail.mailers.smtp.scheme'] = $this->scheme;
        }

        if (filled($this->from_address)) {
            $config['mail.from.address'] = $this->from_address;
        }

        if (filled($this->from_name)) {
            $config['mail.from.name'] = $this->from_name;
        }

        if ($config === []) {
            return;
        }

        config($config);

        try {
            Mail::purge($this->mailer ?: 'smtp');
        } catch (\Throwable) {
            // The mailer is rebuilt on the next send.
        }
    }

    public function allowsSend(?User $actor): bool
    {
        if ($actor === null) {
            return true;
        }

        return $this->flag($actor, 'send');
    }

    public function allowsReceive(mixed $notifiable): bool
    {
        if (! $notifiable instanceof User) {
            return true;
        }

        return $this->flag($notifiable, 'receive');
    }

    protected function flag(User $user, string $direction): bool
    {
        $role = $this->primaryRole($user);

        if ($role === null) {
            return true;
        }

        $rules = array_replace_recursive(self::defaultRoleMail(), $this->role_mail ?? []);

        return (bool) ($rules[$role][$direction] ?? true);
    }

    protected function primaryRole(User $user): ?string
    {
        foreach (Role::cases() as $role) {
            if ($user->hasRole($role->value)) {
                return $role->value;
            }
        }

        return null;
    }
}
