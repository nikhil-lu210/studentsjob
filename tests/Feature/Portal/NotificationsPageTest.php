<?php

namespace Tests\Feature\Portal;

use App\Livewire\Portal\NotificationMenu;
use App\Livewire\Portal\Notifications;
use App\Models\User;
use App\Notifications\PortalNotice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class NotificationsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_notices_are_labelled_and_can_be_marked_read(): void
    {
        $user = User::factory()->create();
        $user->notify(new PortalNotice('Campus update', 'A partner posted a role.', '/student/jobs'));
        $user->notify(new PortalNotice('Older note', 'Already opened.', '/student/jobs'));
        $user->notifications()->where('data->title', 'Older note')->first()?->markAsRead();

        Livewire::actingAs($user)
            ->test(NotificationMenu::class)
            ->set('open', true)
            ->assertSee('New')
            ->assertSee('Campus update')
            ->assertSee('See all')
            ->assertSee('Mark all as read')
            ->call('markAllRead')
            ->assertDontSee('New');

        $this->assertSame(0, $user->fresh()->unreadNotifications()->count());

        $user->notify(new PortalNotice('Second update', 'Please review.', '/student/jobs'));

        $this->actingAs($user)
            ->get(route('notifications'))
            ->assertOk()
            ->assertSee('Second update')
            ->assertSee('New')
            ->assertSee('Mark all as read');

        Livewire::actingAs($user)
            ->test(Notifications::class)
            ->call('markAllRead')
            ->assertDontSee('New');

        $this->assertSame(0, $user->fresh()->unreadNotifications()->count());
    }
}
