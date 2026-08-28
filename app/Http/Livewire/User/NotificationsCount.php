<?php

namespace App\Http\Livewire\User;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class NotificationsCount extends Component
{
    public $notificationsCount = 0;

    #[On('notificationMarkedAsRead')]
    #[On('allNotificationsMarkedAsRead')]
    #[On('notificationDeleted')]
    #[On('refreshNotificationCount')]
    public function refresh(): void
    {
        // Triggers re-render via the #[On] pattern
    }

    protected $notificationService;

    public function boot(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function render()
    {
        $this->notificationsCount = $this->notificationService->countUnreadForUser(Auth::id());
        return view('livewire.user.notifications-count');
    }
}
