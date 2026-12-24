<?php

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Livewire\Admin\EmailSettings;
use App\Models\MailSetting;
use App\Models\User;
use App\Notifications\PortalNotice;
use App\Support\Mail\DemoNotice;
use App\Support\Notifications\PortalNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Spatie\Permission\Models\Role as RoleModel;
use Symfony\Component\Mime\Email;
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

    public function test_demo_warning_is_saved_separately_and_stamps_every_outgoing_email(): void
    {
        RoleModel::findOrCreate(Role::Superadmin->value);
        $admin = User::factory()->create();
        $admin->assignRole(Role::Superadmin->value);

        MailSetting::query()->create([
            'mailer' => 'log',
            'host' => 'smtp.studentsjob.test',
            'role_mail' => MailSetting::defaultRoleMail(),
            'demo_notice' => false,
        ]);

        $plain = (new Email)->html('<html><body><p>Hello</p></body></html>')->text('Hello');
        Event::dispatch(new MessageSending($plain));
        $this->assertStringNotContainsString(DemoNotice::MARKER, (string) $plain->getHtmlBody());
        $this->assertSame('Hello', $plain->getTextBody());

        Livewire::actingAs($admin)
            ->test(EmailSettings::class)
            ->set('demoNotice', true)
            ->call('saveDemoNotice')
            ->assertHasNoErrors();

        $stored = MailSetting::query()->first();
        $this->assertTrue($stored->demo_notice);
        $this->assertSame('smtp.studentsjob.test', $stored->host);

        $message = (new Email)->html('<html><body><p>Hello</p></body></html>')->text('Hello');
        Event::dispatch(new MessageSending($message));
        Event::dispatch(new MessageSending($message));

        $html = (string) $message->getHtmlBody();
        $this->assertSame(1, substr_count($html, DemoNotice::MARKER));
        $this->assertStringContainsString('StudentsJob thesis demo', $html);
        $this->assertStringContainsString('the thesis author', $html);
        $this->assertStringContainsString('Neapolis University Paphos', $html);
        $this->assertStringContainsString('Dr. Salomi Evripidou', $html);
        $this->assertStringContainsString('please ignore it', $html);
        $this->assertStringContainsString('<p>Hello</p>', $html);
        $this->assertStringStartsWith('STUDENTSJOB THESIS DEMO', (string) $message->getTextBody());
        $this->assertSame(1, substr_count((string) $message->getTextBody(), 'STUDENTSJOB THESIS DEMO'));
    }

    public function test_outgoing_mail_keeps_the_standard_layout_and_the_demo_notice(): void
    {
        $html = (string) (new MailMessage)
            ->subject('Hello')
            ->greeting('Hello')
            ->line('A line of text for the thesis demo.')
            ->action('Open your account', 'https://studentsjob.test/login')
            ->render();

        $this->assertStringContainsString('inner-body', $html);
        $this->assertStringContainsString('button-primary', $html);
        $this->assertStringContainsString('text-decoration: none', $html);
        $this->assertStringContainsString('Open your account', $html);

        $message = (new Email)->html('<html><body>'.$html.'</body></html>');
        MailSetting::query()->create([
            'mailer' => 'log',
            'role_mail' => MailSetting::defaultRoleMail(),
            'demo_notice' => true,
        ]);
        Event::dispatch(new MessageSending($message));

        $stamped = (string) $message->getHtmlBody();
        $this->assertStringContainsString('StudentsJob thesis demo', $stamped);
        $this->assertStringContainsString('Neapolis University Paphos', $stamped);
        $this->assertStringContainsString('Open your account', $stamped);
    }
}
