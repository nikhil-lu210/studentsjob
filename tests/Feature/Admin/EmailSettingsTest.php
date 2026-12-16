<?php

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Livewire\Admin\EmailSettings;
use App\Models\MailSetting;
use App\Models\User;
use App\Notifications\PortalNotice;
use App\Support\Notifications\PortalNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Tests\TestCase;

class EmailSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_save_the_mail_server_and_role_switches(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);

        Livewire::actingAs($admin)
            ->test(EmailSettings::class)
            ->set('mailer', 'smtp')
            ->set('host', 'smtp.studentsjob.test')
            ->set('port', '587')
            ->set('username', 'mailer')
            ->set('password', 'secret-pass')
            ->set('scheme', 'smtp')
            ->set('fromAddress', 'desk@studentsjob.test')
            ->set('fromName', 'StudentsJob')
            ->call('saveServer')
            ->assertHasNoErrors();

        $stored = MailSetting::query()->first();
        $this->assertNotNull($stored);
        $this->assertSame('smtp.studentsjob.test', $stored->host);
        $this->assertSame(587, $stored->port);
        $this->assertSame('secret-pass', $stored->password);
        $this->assertTrue($stored->role_mail['institute']['receive']);

        Livewire::actingAs($admin)
            ->test(EmailSettings::class)
            ->set('roleMail.institute.receive', false)
            ->set('roleMail.institute.send', false)
            ->call('saveRoles')
            ->assertHasNoErrors();

        $stored->refresh();
        $this->assertSame('smtp.studentsjob.test', $stored->host);
        $this->assertFalse($stored->role_mail['institute']['receive']);
        $this->assertFalse($stored->role_mail['institute']['send']);
        $this->assertTrue($stored->role_mail['student']['receive']);

        Livewire::actingAs($admin)
            ->test(EmailSettings::class)
            ->set('password', '')
            ->call('saveServer')
            ->assertHasNoErrors();

        $this->assertSame('secret-pass', $stored->fresh()->password);
    }

    public function test_receive_and_send_switches_skip_email_and_keep_the_in_app_notice(): void
    {
        Notification::fake();
        RoleModel::findOrCreate(Role::Superadmin->value);
        RoleModel::findOrCreate(Role::Institute->value);
        RoleModel::findOrCreate(Role::Student->value);

        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);
        $officer = User::factory()->create();
        $officer->assignRole(Role::Institute->value);
        $student = User::factory()->create();
        $student->assignRole(Role::Student->value);

        MailSetting::query()->create([
            'mailer' => 'log',
            'role_mail' => array_replace(MailSetting::defaultRoleMail(), [
                Role::Institute->value => ['send' => true, 'receive' => false],
            ]),
        ]);

        $this->actingAs($admin);
        app(PortalNotifier::class)->send($officer, new PortalNotice('Hello', 'Body', '/admin'));

        Notification::assertSentTo($officer, PortalNotice::class, fn ($notice, array $channels): bool => $channels === ['database']);
        $this->assertTrue(
            Notification::sent($officer, PortalNotice::class, fn ($notice, array $channels): bool => in_array('mail', $channels, true))->isEmpty()
        );

        Notification::fake();
        MailSetting::query()->first()->update([
            'role_mail' => array_replace(MailSetting::defaultRoleMail(), [
                Role::Institute->value => ['send' => false, 'receive' => true],
            ]),
        ]);

        $this->actingAs($officer);
        app(PortalNotifier::class)->send($student, new PortalNotice('Update', 'Changed', '/student'));

        Notification::assertSentTo($student, PortalNotice::class, fn ($notice, array $channels): bool => $channels === ['database']);
        $this->assertTrue(
            Notification::sent($student, PortalNotice::class, fn ($notice, array $channels): bool => in_array('mail', $channels, true))->isEmpty()
        );
    }
}
