<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // Live chat pelanggan <-> admin (penjual). Pelanggan punya satu thread.
    public function index()
    {
        $user = Auth::user();
        $messages = ChatMessage::where('user_id', $user->id)->orderBy('id')->get();

        // tandai pesan dari admin sebagai terbaca
        ChatMessage::where('user_id', $user->id)->where('sender_role', 'admin')
            ->where('is_read', false)->update(['is_read' => true]);

        return view('chat.index', compact('messages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        $user = Auth::user();

        ChatMessage::create([
            'user_id' => $user->id,
            'sender_id' => $user->id,
            'sender_role' => 'customer',
            'body' => $data['body'],
        ]);

        // beri tahu admin (semua admin)
        foreach (User::where('role', 'admin')->pluck('id') as $adminId) {
            Notification::send($adminId, 'Pesan baru dari '.$user->name,
                \Illuminate\Support\Str::limit($data['body'], 60),
                route('admin.chat.show', $user), '💬');
        }

        if ($request->wantsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()->route('chat.index');
    }

    // Polling JSON untuk update pesan secara real-time (tanpa WebSocket)
    public function poll(Request $request)
    {
        $user = Auth::user();
        $after = (int) $request->input('after', 0);

        $messages = ChatMessage::where('user_id', $user->id)
            ->where('id', '>', $after)->orderBy('id')->get(['id', 'sender_role', 'body', 'created_at']);

        ChatMessage::where('user_id', $user->id)->where('sender_role', 'admin')
            ->where('is_read', false)->update(['is_read' => true]);

        return response()->json($messages->map(fn ($m) => [
            'id' => $m->id,
            'role' => $m->sender_role,
            'body' => $m->body,
            'time' => $m->created_at->format('H:i'),
        ]));
    }
}
