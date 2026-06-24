@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<section class="section" id="checkout-wrap">
    <div class="container">
        <div class="section-head"><h2>Checkout</h2></div>

        <form id="checkout-form" method="POST" action="{{ route('checkout.place') }}">
            @csrf
            {{-- Hidden: diisi otomatis oleh JS saat user memilih layanan ongkir --}}
            <input type="hidden" name="shipping_courier" id="inp_courier">
            <input type="hidden" name="shipping_cost"   id="inp_cost" value="0">

            <div class="shop-layout" style="--col2:360px">

                {{-- ===== KIRI ===== --}}
                <div>

                    {{-- Data pengiriman --}}
                    <div class="card" style="margin-bottom:16px">
                        <h3>Data Pengiriman</h3>
                        <div class="grid2">
                            <div class="form-row">
                                <label>Nama Penerima</label>
                                <input name="customer_name" value="{{ old('customer_name', $user->name) }}" required>
                            </div>
                            <div class="form-row">
                                <label>No. HP / WhatsApp</label>
                                <input name="customer_phone" value="{{ old('customer_phone', $user->phone) }}" placeholder="08xx" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <label>Alamat Lengkap (jalan, nomor, RT/RW)</label>
                            <textarea name="shipping_address" rows="2" placeholder="Jalan, nomor rumah, RT/RW…" required>{{ old('shipping_address') }}</textarea>
                        </div>

                        {{-- Pilih lokasi --}}
                        @if($shippingConfigured)
                        <div class="grid2">
                            <div class="form-row">
                                <label>Provinsi</label>
                                <select id="sel_province" onchange="loadCities(this.value)">
                                    <option value="">— Pilih Provinsi —</option>
                                    @foreach($provinces as $prov)
                                        <option value="{{ $prov['province_id'] }}">{{ $prov['province'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-row">
                                <label>Kota / Kabupaten</label>
                                <select id="sel_city" onchange="onCityChange(this.value, this.options[this.selectedIndex].text)" disabled>
                                    <option value="">— Pilih Kota —</option>
                                </select>
                            </div>
                        </div>
                        @else
                        <p style="font-size:13px;color:var(--orange);background:var(--grad-soft);padding:10px 14px;border-radius:10px;margin-top:4px;border:1px solid var(--line-2)">
                            ⚠️ API ongkir belum dikonfigurasi. Isi <code>RAJAONGKIR_KEY</code> di <code>.env</code> untuk aktifkan cek ongkir real-time.
                        </p>
                        @endif
                    </div>

                    {{-- Pilihan ongkir --}}
                    @if($shippingConfigured)
                    <div class="card" id="ongkir-section" style="margin-bottom:16px;display:none">
                        <h3>Pilih Ekspedisi</h3>
                        <div id="ongkir-loading" style="display:none;text-align:center;padding:20px 0;color:var(--muted)">
                            <span class="spinner"></span> Mengambil data ongkir…
                        </div>
                        <div id="ongkir-error" style="display:none;color:var(--red);background:var(--orange-l);border:1px solid var(--line-2);border-radius:10px;font-size:13px;padding:10px 14px;margin-bottom:8px"></div>
                        <div id="ongkir-list"></div>
                        {{-- Opsi ambil di toko selalu tersedia --}}
                        <div class="ongkir-opt pickup" onclick="selectService('Ambil di Toko', 0, this)">
                            <div class="ongkir-left">
                                <span class="ongkir-courier">🏪 Ambil di Toko</span>
                                <span class="ongkir-desc">Ambil langsung — Jakarta Selatan</span>
                            </div>
                            <div class="ongkir-right">
                                <span class="ongkir-price">Gratis</span>
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Metode pembayaran --}}
                    <div class="card">
                        <h3>Metode Pembayaran</h3>
                        <div class="pay-methods">
                            <label class="pay-opt">
                                <input type="radio" name="payment_method" value="midtrans" checked>
                                <span class="pi">💳</span>
                                <span class="pt"><b>Midtrans</b><small>Kartu, Virtual Account, e-Wallet</small></span>
                            </label>
                            <label class="pay-opt">
                                <input type="radio" name="payment_method" value="qris">
                                <span class="pi">📱</span>
                                <span class="pt"><b>QRIS</b><small>Scan dari semua e-wallet & m-banking</small></span>
                            </label>
                            <label class="pay-opt">
                                <input type="radio" name="payment_method" value="doku">
                                <span class="pi">🏦</span>
                                <span class="pt"><b>DOKU</b><small>Checkout DOKU</small></span>
                            </label>
                            <label class="pay-opt">
                                <input type="radio" name="payment_method" value="bank_transfer">
                                <span class="pi">🧾</span>
                                <span class="pt"><b>Transfer Bank</b><small>Transfer manual + konfirmasi</small></span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- ===== KANAN: ringkasan ===== --}}
                <div class="card" style="align-self:start;position:sticky;top:24px;background:var(--grad-soft)">
                    <h3>Ringkasan Pesanan</h3>
                    @foreach($items as $item)
                        <div class="summary-row">
                            <span>{{ $item->product->name }} <small style="color:var(--muted)">×{{ $item->quantity }}</small></span>
                            <span>Rp{{ number_format($item->lineTotal(), 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <div class="summary-row" style="border-top:1.5px solid var(--line-2);margin-top:8px;padding-top:10px">
                        <span>Subtotal</span>
                        <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row" id="row-ongkir">
                        <span>Ongkir</span>
                        <span id="lbl-ongkir" style="color:#a78bfa;font-size:12.5px">— pilih ekspedisi</span>
                    </div>
                    <div class="summary-row total" style="margin-top:8px;padding-top:10px;border-top:2px solid var(--line-2)">
                        <span><b>Total</b></span>
                        <span id="lbl-total"><b>Rp{{ number_format($subtotal, 0, ',', '.') }}</b></span>
                    </div>

                    <button class="btn block lg" id="btn-submit" type="submit"
                            style="margin-top:16px"
                            @if($shippingConfigured) disabled title="Pilih ekspedisi dahulu" @endif>
                        Buat Pesanan & Bayar
                    </button>
                    @if($shippingConfigured)
                    <p id="hint-submit" style="font-size:12px;color:var(--orange);margin-top:8px;text-align:center;font-weight:500;opacity:.7">
                        ✨ Pilih kota & ekspedisi untuk melanjutkan
                    </p>
                    @endif
                </div>

            </div>{{-- /.shop-layout --}}
        </form>
    </div>
</section>

<style>
/* ── Spinner ─────────────────────────────────────────────── */
.spinner {
    display: inline-block;
    width: 18px; height: 18px;
    border: 2px solid var(--orange-l);
    border-top-color: var(--orange);
    border-radius: 50%;
    animation: spin .7s linear infinite;
    vertical-align: middle;
    margin-right: 6px;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* ── Card headings gradient text ─────────────────────────── */
#checkout-wrap .card h3 {
    background: var(--grad);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* ── Submit button disabled state ────────────────────────── */
#btn-submit:disabled {
    background: #e5e7eb !important;
    color: #9ca3af;
    box-shadow: none;
}

/* ── Total label gradient text ───────────────────────────── */
#lbl-total b {
    background: var(--grad);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* ── Ongkir options ──────────────────────────────────────── */
.ongkir-opt {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 13px 15px;
    border: 1.5px solid var(--line-2);
    border-radius: 12px;
    margin-bottom: 8px;
    cursor: pointer;
    transition: border-color .15s, background .15s, box-shadow .15s, transform .1s;
    background: #fdfcff;
}
.ongkir-opt:hover {
    border-color: var(--orange);
    background: var(--grad-soft);
    transform: translateY(-1px);
    box-shadow: var(--shadow-sm);
}
.ongkir-opt.active {
    border-color: var(--orange);
    background: var(--grad-soft);
    box-shadow: 0 0 0 3px rgba(124,58,237,.12), var(--shadow);
    transform: translateY(-1px);
}
.ongkir-opt.pickup { border-style: dashed; border-color: var(--pink-l); }
.ongkir-opt.pickup:hover { border-color: var(--pink); }
.ongkir-opt.pickup.active { border-style: solid; border-color: var(--pink); background: var(--grad-soft); }
.ongkir-courier  { font-weight: 800; font-size: 13.5px; display: block; color: var(--orange); }
.ongkir-service  { font-size: 12px; color: var(--muted); }
.ongkir-desc     { font-size: 12px; color: var(--muted); display: block; }
.ongkir-etd      { font-size: 11px; color: var(--cyan); font-weight: 600; }
.ongkir-price    { font-weight: 800; font-size: 15px; white-space: nowrap;
                   background: var(--grad); -webkit-background-clip: text;
                   -webkit-text-fill-color: transparent; background-clip: text; }
.ongkir-right    { text-align: right; }
</style>

<script>
const SUBTOTAL    = {{ $subtotal }};
const WEIGHT      = {{ $totalWeight }};
const URL_CITIES  = '{{ route('shipping.cities') }}';
const URL_COST    = '{{ route('shipping.cost') }}';
const CSRF        = '{{ csrf_token() }}';

function fmt(n) {
    return 'Rp' + Number(n).toLocaleString('id-ID');
}

async function loadCities(provinceId) {
    const sel = document.getElementById('sel_city');
    sel.disabled = true;
    sel.innerHTML = '<option>Memuat…</option>';
    resetShipping();

    if (!provinceId) { sel.innerHTML = '<option value="">— Pilih Kota —</option>'; return; }

    const res  = await fetch(URL_CITIES + '?province_id=' + provinceId);
    const data = await res.json();
    sel.innerHTML = '<option value="">— Pilih Kota —</option>' +
        data.map(c => `<option value="${c.city_id}">${c.type} ${c.city_name}</option>`).join('');
    sel.disabled = false;
}

function onCityChange(cityId, cityName) {
    resetShipping();
    if (!cityId) return;
    fetchOngkir(cityId);
}

async function fetchOngkir(cityId) {
    const section = document.getElementById('ongkir-section');
    const loading = document.getElementById('ongkir-loading');
    const errBox  = document.getElementById('ongkir-error');
    const list    = document.getElementById('ongkir-list');

    section.style.display = '';
    loading.style.display = '';
    errBox.style.display  = 'none';
    list.innerHTML        = '';

    try {
        const res  = await fetch(URL_COST, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: JSON.stringify({ destination_city_id: cityId, weight: WEIGHT }),
        });
        const data = await res.json();
        loading.style.display = 'none';

        if (!res.ok) {
            errBox.textContent    = data.error ?? 'Gagal mengambil data ongkir.';
            errBox.style.display  = '';
            return;
        }

        if (data.length === 0) {
            errBox.textContent   = 'Tidak ada layanan pengiriman tersedia ke kota ini.';
            errBox.style.display = '';
            return;
        }

        list.innerHTML = data.map(s => `
            <div class="ongkir-opt"
                 onclick="selectService('${s.courier_name} - ${s.service}', ${s.cost}, this)"
                 data-cost="${s.cost}">
                <div class="ongkir-left">
                    <span class="ongkir-courier">${s.courier_name}</span>
                    <span class="ongkir-service">${s.service} · <span class="ongkir-desc">${s.description}</span></span>
                    ${s.etd ? `<span class="ongkir-etd">Estimasi ${s.etd} hari kerja</span>` : ''}
                </div>
                <div class="ongkir-right">
                    <span class="ongkir-price">${s.cost === 0 ? 'Gratis' : fmt(s.cost)}</span>
                </div>
            </div>`).join('');

    } catch (e) {
        loading.style.display = 'none';
        errBox.textContent    = 'Koneksi gagal. Coba lagi.';
        errBox.style.display  = '';
    }
}

function selectService(label, cost, el) {
    document.querySelectorAll('.ongkir-opt').forEach(o => o.classList.remove('active'));
    el.classList.add('active');

    document.getElementById('inp_courier').value = label;
    document.getElementById('inp_cost').value    = cost;
    document.getElementById('lbl-ongkir').textContent = cost === 0 ? 'Gratis ✨' : fmt(cost);
    document.getElementById('lbl-ongkir').style.color = 'var(--orange)';
    document.getElementById('lbl-total').innerHTML    = '<b>' + fmt(SUBTOTAL + cost) + '</b>';

    const btn  = document.getElementById('btn-submit');
    const hint = document.getElementById('hint-submit');
    btn.disabled = false;
    btn.removeAttribute('title');
    if (hint) hint.style.display = 'none';
}

function resetShipping() {
    document.getElementById('inp_courier').value     = '';
    document.getElementById('inp_cost').value        = '0';
    document.getElementById('lbl-ongkir').textContent = '— pilih ekspedisi';
    document.getElementById('lbl-ongkir').style.color = 'var(--muted)';
    document.getElementById('lbl-total').innerHTML    = '<b>' + fmt(SUBTOTAL) + '</b>';
    document.getElementById('btn-submit').disabled    = true;
    document.getElementById('ongkir-section').style.display = 'none';
    document.querySelectorAll('.ongkir-opt').forEach(o => o.classList.remove('active'));
}
</script>
@endsection
