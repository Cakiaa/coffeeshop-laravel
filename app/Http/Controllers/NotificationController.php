<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->orderByDesc('id')->paginate(20);

        Notification::where('user_id', Auth::id())->where('is_read', false)
            ->update(['is_read' => true]);

        return view('notifications.index', compact('notifications'));
    }

    public function open(Notification $notification)
    {
        abort_unless($notification->user_id === (int) Auth::id(), 403);
        $notification->update(['is_read' => true]);

        return redirect($notification->url ?: route('notifications.index'));
    }

    // Polling jumlah notifikasi belum dibaca (untuk badge real-time)
    public function unreadCount()
    {
        $count = Notification::where('user_id', Auth::id())->where('is_read', false)->count();
        return response()->json(['count' => $count]);
    }
}
