<?php

namespace App\Livewire\Portal;

use App\Livewire\Concerns\InteractsWithPortal;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Notifications extends Component
{
    use InteractsWithPortal;
    use WithPagination;

    public function markRead(string $id): void
    {
        $notification = Auth::user()?->notifications()->whereKey($id)->first();

        if ($notification === null) {
            return;
        }

        $notification->markAsRead();
        $url = $notification->data['url'] ?? null;

        if (is_string($url) && $url !== '') {
            $this->redirect($url, navigate: true);
        }
    }

    public function markAllRead(): void
    {
        Auth::user()?->unreadNotifications()->get()->markAsRead();
    }

    public function render()
    {
        $user = Auth::user();

        return $this->portalView(
            'livewire.portal.notifications',
            'notifications',
            __('Notifications'),
            __('All'),
            [
                'notifications' => $user?->notifications()->latest()->paginate(15) ?? collect(),
                'unread' => $user?->unreadNotifications()->count() ?? 0,
            ],
            __('Notifications'),
        );
    }
}
