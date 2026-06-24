@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-head"><h2>🛒 Keranjang Belanja</h2></div>

        @auth
            @if($items->count())
                <div class="shop-layout">
                    <div class="card" style="padding:0">
                      <div class="table-scroll">
                        <table>
                            <thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th class="text-right">Subtotal</th><th></th></tr></thead>
                            <tbody>
                            @foreach($items as $item)
                                <tr>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:12px">
                                            <div style="width:48px;height:48px;border-radius:10px;background:linear-gradient(135deg,#e7d3c1,#d9bfa6);display:flex;align-items:center;justify-content:center;font-size:24px">☕</div>
                                            <div>
                                                <b>{{ $item->product->name }}</b><br>
                                                <small style="color:var(--muted)">{{ $item->product->roastLabel() }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp{{ number_format($item->product->price,0,',','.') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('cart.update', $item) }}" style="display:flex;gap:6px;align-items:center">
                                            @csrf @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                                   style="width:64px;padding:7px;border:1px solid var(--line);border-radius:8px">
                                            <button class="btn sm ghost">↻</button>
                                        </form>
                                    </td>
                                    <td class="text-right"><b>Rp{{ number_format($item->lineTotal(),0,',','.') }}</b></td>
                                    <td class="text-right">
                                        <form method="POST" action="{{ route('cart.remove', $item) }}" onsubmit="return confirm('Hapus item ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn sm danger">🗑</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                      </div>
                    </div>

                    <div class="card">
                        <h3>Ringkasan</h3>
                        <div class="summary-row"><span>Subtotal</span><span>Rp{{ number_format($subtotal,0,',','.') }}</span></div>
                        <div class="summary-row"><span>Ongkir</span><span style="color:var(--muted)">dihitung saat checkout</span></div>
                        <div class="summary-row total"><span>Total</span><span>Rp{{ number_format($subtotal,0,',','.') }}</span></div>
                        <a href="{{ route('checkout.index') }}" class="btn block lg" style="margin-top:16px">Lanjut ke Checkout →</a>
                        <a href="{{ route('home') }}" class="btn ghost block" style="margin-top:10px">Lanjut Belanja</a>
                    </div>
                </div>
            @else
                <div class="empty"><div class="ic">🛒</div>
                    Keranjang Anda masih kosong.<br>
                    <a href="{{ route('home') }}" class="btn" style="margin-top:16px">Mulai Belanja</a>
                </div>
            @endif
        @else
            <div class="empty"><div class="ic">🔒</div>
                Masuk dulu untuk menggunakan keranjang.<br>
                <a href="{{ route('login') }}" class="btn" style="margin-top:16px">Masuk</a>
            </div>
        @endauth
    </div>
</section>
@endsection
