<?php

namespace App\Livewire\Portal;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class NotificationMenu extends Component
{
    public bool $open = false;

    public function markRead(string $id): void
    {
        $user = Auth::user();
        $notification = $user?->notifications()->whereKey($id)->first();

        if ($notification === null) {
            return;
        }

        $notification->markAsRead();
        $url = $notification->data['url'] ?? null;
        $this->open = false;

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
        $items = $user?->notifications()->latest()->limit(8)->get() ?? collect();

        return view('livewire.portal.notification-menu', [
            'items' => $items,
            'unread' => $user?->unreadNotifications()->count() ?? 0,
        ]);
    }
}
