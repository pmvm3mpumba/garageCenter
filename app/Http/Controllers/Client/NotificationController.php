<?php

namespace App\Http\Controllers\Client;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends ClientController
{
    public function index()
    {
        $notifications = Auth::user()->notifications()->latest()->paginate(20);

        return view('client.notifications.index', compact('notifications'));
    }

    public function markRead(Notification $notification)
    {
        abort_unless($notification->user_id === Auth::id(), 403);

        $notification->update(['lu' => true]);

        return back();
    }

    public function markAllRead()
    {
        Auth::user()->notifications()->where('lu', false)->update(['lu' => true]);

        return back()->with('status', 'Notifications marquées comme lues.');
    }
}
