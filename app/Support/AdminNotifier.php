<?php

namespace App\Support;

use App\Models\User;
use App\Notifications\AdminActivityNotification;
use Illuminate\Support\Facades\Notification;

class AdminNotifier
{
    public static function notifyAdmins(string $event, string $title, string $message, string $url): void
    {
        Notification::send(
            User::query()->where('role', 'admin')->get(),
            new AdminActivityNotification($event, $title, $message, $url)
        );
    }
}
