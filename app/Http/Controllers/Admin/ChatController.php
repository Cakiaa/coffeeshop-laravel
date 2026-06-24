<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    // Daftar percakapan (per pelanggan) + thread terpilih
    public function index(Request $request)
    {
        $threads = ChatMessage::select('user_id', DB::raw('MAX(id) as last_id'))
            ->groupBy('user_id')->orderByDesc('last_id')->get();

        $customers = User::whereIn('id', $threads->pluck('user_id'))->get()->keyBy('id');

        $unread = ChatMessage::where('sender_role', 'customer')->where('is_read', false)
            ->select('user_id', DB::raw('COUNT(*) as c'))->groupBy('user_id')->pluck('c', 'user_id');

        return view('admin.chat.index', compact('threads', 'customers', 'unread'));
    }

    public function show(User $user)
    {
        $messages = ChatMessage::where('user_id', $user->id)->orderBy('id')->get();

        ChatMessage::where('user_id', $user->id)->where('sender_role', 'customer')
            ->where('is_read', false)->update(['is_read' => true]);

        // ringkasan daftar percakapan untuk sidebar
        $threads = ChatMessage::select('user_id', DB::raw('MAX(id) as last_id'))
            ->groupBy('user_id')->orderByDesc('last_id')->get();
        $customers = User::whereIn('id', $threads->pluck('user_id'))->get()->keyBy('id');

        return view('admin.chat.show', compact('user', 'messages', 'threads', 'customers'));
    }

    public function reply(Request $request, User $user)
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);

        ChatMessage::create([
            'user_id' => $user->id,
            'sender_id' => Auth::id(),
            'sender_role' => 'admin',
            'body' => $data['body'],
        ]);

        Notification::send($user->id, 'Balasan dari penjual 💬',
            \Illuminate\Support\Str::limit($data['body'], 60), route('chat.index'), '💬');

        return redirect()->route('admin.chat.show', $user);
    }
}
