<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Admin & pelanggan demo ---
        $admin = User::updateOrCreate(
            ['email' => 'admin@ruangrasa.test'],
            ['name' => 'Admin Ruang Rasa', 'password' => Hash::make('admin123'), 'role' => 'admin', 'provider' => 'demo', 'phone' => '081200000000']
        );

        $customers = [];
        foreach ([['Budi Santoso', 'budi@ruangrasa.test'], ['Dewi Lestari', 'dewi@ruangrasa.test'], ['Rizki Pratama', 'rizki@ruangrasa.test'], ['Sinta Maharani', 'sinta@ruangrasa.test']] as $i => $c) {
            $customers[] = User::updateOrCreate(
                ['email' => $c[1]],
                ['name' => $c[0], 'password' => Hash::make('customer123'), 'role' => 'customer', 'provider' => 'demo', 'phone' => '0812345678'.str_pad($i, 2, '0', STR_PAD_LEFT)]
            );
        }

        // --- Produk kopi: [nama, kategori, roast, origin, desc, harga, harga_coret, stok, berat, rating, jml_rating, terjual, unggulan] ---
        $products = [
            ['Arabica Gayo Wine', 'single_origin', 'light', 'Aceh, Gayo', 'Proses wine, aroma floral dan buah tropis dengan keasaman cerah. Cocok untuk V60.', 145000, 175000, 40, 250, 4.9, 312, 1280, true],
            ['Arabica Toraja Sapan', 'single_origin', 'medium', 'Sulawesi, Toraja', 'Body tebal, cokelat dan rempah dengan aftertaste manis. Pas untuk tubruk & espresso.', 135000, null, 35, 250, 4.8, 240, 960, true],
            ['Arabica Kintamani Natural', 'single_origin', 'light', 'Bali, Kintamani', 'Natural process, citrus dan jeruk bali yang juicy. Manis seperti madu.', 130000, 150000, 30, 250, 4.7, 188, 740, false],
            ['Arabica Flores Bajawa', 'single_origin', 'medium', 'NTT, Flores', 'Cokelat dark, kacang, dan sedikit floral. Seimbang untuk semua metode.', 128000, null, 28, 250, 4.6, 132, 520, false],
            ['Robusta Lampung Premium', 'single_origin', 'dark', 'Lampung', 'Robusta pilihan, body kuat, pahit cokelat dan kacang. Crema tebal untuk espresso.', 95000, 120000, 50, 250, 4.5, 410, 2150, true],
            ['House Blend Nusantara', 'blend', 'medium', 'Indonesia', 'Racikan Arabica & Robusta seimbang. Serbaguna untuk manual brew maupun susu.', 110000, null, 60, 250, 4.8, 520, 3120, true],
            ['Espresso Blend Gelap', 'blend', 'dark', 'Indonesia', 'Sangrai gelap, cokelat pekat dan karamel. Khusus untuk mesin espresso.', 118000, 138000, 45, 250, 4.7, 286, 1340, false],
            ['Kopi Bubuk Halus Tubruk', 'bubuk', 'dark', 'Jawa', 'Bubuk halus siap seduh tubruk. Rasa klasik, pahit-manis seimbang.', 75000, null, 70, 200, 4.4, 640, 4380, false],
            ['Kopi Bubuk Drip Sachet', 'bubuk', 'medium', 'Indonesia', 'Praktis, bubuk kemasan untuk drip harian. Aroma kuat dan konsisten.', 68000, 85000, 80, 200, 4.5, 380, 2760, false],
            ['Paket Sampler 4x100g', 'sampler', 'medium', 'Indonesia', 'Coba 4 single origin terbaik dalam kemasan 100g. Hadiah sempurna untuk pencinta kopi.', 185000, 220000, 25, 400, 4.9, 156, 610, true],
            ['Paket Sampler Light Roast', 'sampler', 'light', 'Indonesia', 'Kurasi 3 light roast favorit untuk penggemar manual brew. 3x100g.', 165000, null, 20, 300, 4.8, 98, 340, false],
            ['Cold Brew Concentrate', 'blend', 'medium', 'Indonesia', 'Konsentrat cold brew siap tuang. Halus, rendah asam, manis alami.', 98000, 115000, 12, 500, 4.6, 210, 880, false],
        ];

        foreach ($products as $p) {
            [$name, $cat, $roast, $origin, $desc, $price, $orig, $stock, $weight, $rating, $rc, $sold, $feat] = $p;
            Product::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name, 'category' => $cat, 'roast_level' => $roast, 'origin' => $origin,
                    'description' => $desc, 'price' => $price, 'original_price' => $orig,
                    'stock' => $stock, 'weight_gram' => $weight, 'image_url' => null, 'is_active' => true,
                    'rating' => $rating, 'rating_count' => $rc, 'sold' => $sold, 'is_featured' => $feat,
                ]
            );
        }

        // --- Pesanan contoh (14 hari terakhir) agar dashboard punya data nyata ---
        if (Order::count() === 0) {
            $allProducts = Product::all();
            $methods = ['midtrans', 'qris', 'doku', 'bank_transfer'];
            $couriers = ['JNE Reguler' => 18000, 'J&T Express' => 17000, 'SiCepat' => 16000, 'Ambil di Toko' => 0];

            for ($d = 13; $d >= 0; $d--) {
                $perDay = random_int(1, 5);
                for ($k = 0; $k < $perDay; $k++) {
                    $cust = $customers[array_rand($customers)];
                    $date = now()->subDays($d)->setTime(random_int(8, 21), random_int(0, 59));

                    $picks = $allProducts->random(random_int(1, 3));
                    $subtotal = 0;
                    $lines = [];
                    foreach ($picks as $prod) {
                        $qty = random_int(1, 3);
                        $line = $qty * (float) $prod->price;
                        $subtotal += $line;
                        $lines[] = [$prod, $qty, $line];
                    }
                    $courier = array_rand($couriers);
                    $ship = $couriers[$courier];
                    $total = $subtotal + $ship;

                    // 75% lunas, sisanya pending/cancel
                    $r = random_int(1, 100);
                    if ($r <= 75) { $payStatus = 'paid'; $ordStatus = ['processing', 'shipped', 'completed'][array_rand([0, 1, 2])]; }
                    elseif ($r <= 90) { $payStatus = 'pending'; $ordStatus = 'pending'; }
                    else { $payStatus = 'failed'; $ordStatus = 'cancelled'; }

                    $order = Order::create([
                        'order_number' => 'RR-'.$date->format('Ymd').'-'.Str::upper(Str::random(5)),
                        'user_id' => $cust->id,
                        'customer_name' => $cust->name,
                        'customer_phone' => $cust->phone,
                        'shipping_address' => 'Jl. Contoh No. '.random_int(1, 99).', Jakarta',
                        'shipping_courier' => $courier,
                        'shipping_cost' => $ship,
                        'subtotal' => $subtotal,
                        'total_amount' => $total,
                        'payment_method' => $methods[array_rand($methods)],
                        'payment_status' => $payStatus,
                        'order_status' => $ordStatus,
                        'paid_at' => $payStatus === 'paid' ? $date : null,
                        'created_at' => $date,
                        'updated_at' => $date,
                    ]);

                    foreach ($lines as [$prod, $qty, $line]) {
                        OrderItem::create([
                            'order_id' => $order->id, 'product_id' => $prod->id, 'product_name' => $prod->name,
                            'quantity' => $qty, 'unit_price' => $prod->price, 'subtotal' => $line,
                            'created_at' => $date, 'updated_at' => $date,
                        ]);
                    }
                }
            }
        }
    }
}
