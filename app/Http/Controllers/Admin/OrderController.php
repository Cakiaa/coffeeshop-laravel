<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::orderByDesc('id');
        if ($s = $request->input('status')) {
            $query->where('order_status', $s);
        }
        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders', 's'));
    }

    public function show(Order $order)
    {
        $order->load('items');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'order_status' => ['required', 'in:pending,processing,shipped,completed,cancelled'],
        ]);
        $order->update($data);

        Notification::send(
            $order->user_id,
            'Status pesanan diperbarui',
            'Pesanan '.$order->order_number.' kini: '.strtoupper($data['order_status']),
            route('orders.show', $order),
            '🚚'
        );

        return back()->with('ok', 'Status pesanan diperbarui.');
    }

    public function markPaid(Order $order)
    {
        if ($order->payment_status !== 'paid') {
            $order->update([
                'payment_status' => 'paid',
                'order_status' => 'processing',
                'paid_at' => now(),
            ]);
            Notification::send($order->user_id, 'Pembayaran dikonfirmasi ✅',
                'Pesanan '.$order->order_number.' sedang diproses.', route('orders.show', $order), '✅');
        }

        return back()->with('ok', 'Pesanan ditandai lunas.');
    }
}
