<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function open(DatabaseNotification $notification)
    {
        $notification = auth()->user()->notifications()->findOrFail($notification->id);
        $notification->markAsRead();

        return redirect()->to($notification->data['url'] ?? route('admin.dashboard'));
    }
}
