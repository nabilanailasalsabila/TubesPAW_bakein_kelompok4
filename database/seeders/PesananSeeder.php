<?php

namespace Database\Seeders;

use App\Models\CakeSize;
use App\Models\Flavor;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        // Master data rasa dan ukuran custom cake (CRUD milik modul Pesanan).
        $flavors = [
            ['Belgian Chocolate', 'Cokelat pekat dan lembut', 0, '#6b3b26'],
            ['Vanilla Berry', 'Ringan dan segar', 15000, '#e8a0b4'],
            ['Red Velvet', 'Lembut dengan cream cheese', 20000, '#b4372b'],
            ['Earl Grey', 'Harum teh, manisnya pas', 25000, '#9aa77c'],
        ];
        foreach ($flavors as [$name, $desc, $extra, $color]) {
            Flavor::updateOrCreate(['name' => $name], ['description' => $desc, 'extra_price' => $extra, 'color' => $color, 'is_active' => true]);
        }

        $sizes = [[18, 8, 350000, false], [20, 12, 450000, true], [22, 16, 550000, false]];
        foreach ($sizes as [$d, $p, $price, $popular]) {
            CakeSize::updateOrCreate(['diameter_cm' => $d], ['portions' => $p, 'price' => $price, 'is_popular' => $popular, 'is_active' => true]);
        }

        if (Order::count() > 0) {
            return;
        }

        // Contoh pesanan butuh akun pelanggan (modul Akun) dan produk (modul Katalog).
        if (! User::where('role', 'pelanggan')->exists() || ! Product::exists()) {
            return;
        }

        $kasir = User::where('role', 'kasir')->first();
        $qris = PaymentMethod::where('type', 'qris')->first();
        $bca = PaymentMethod::where('name', 'Transfer BCA')->first();
        $tunai = PaymentMethod::where('type', 'tunai')->first();

        // Pesanan custom cake online dengan status yang berbeda-beda.
        $online = [
            ['nadia@contoh.id', 'Sage Garden', 'Belgian Chocolate', 20, 'Happy 27th, Ara', 2, 'menunggu_verifikasi', $bca],
            ['amanda@contoh.id', 'Pink Drip Birthday', 'Vanilla Berry', 18, 'Selamat Ulang Tahun Mama', 3, 'diproses', $qris],
            ['raka@contoh.id', 'Choco Bloom', 'Red Velvet', 22, 'Congrats Dimas', 1, 'siap_diambil', $bca],
            ['nadia@contoh.id', 'Minimalis Putih', 'Earl Grey', 18, 'Happy Anniversary', 5, 'selesai', $qris],
            ['amanda@contoh.id', 'Sage Garden', 'Earl Grey', 20, 'Barakallah Hafiz', 4, 'menunggu_pembayaran', null],
        ];

        $flow = ['menunggu_pembayaran', 'menunggu_verifikasi', 'disetujui', 'diproses', 'siap_diambil', 'selesai'];

        foreach ($online as $i => [$email, $design, $flavorName, $diameter, $text, $pickupInDays, $status, $method]) {
            $user = User::where('email', $email)->first();
            $product = Product::where('name', $design)->first();
            $flavor = Flavor::where('name', $flavorName)->first();
            $size = CakeSize::where('diameter_cm', $diameter)->first();
            $price = $size->price + $flavor->extra_price;
            $createdAt = Carbon::now()->subDays(6 - $i)->setTime(9 + $i, 15);

            $order = Order::create([
                'channel' => 'online',
                'user_id' => $user->id,
                'customer_name' => $user->name,
                'customer_phone' => $user->phone,
                'pickup_at' => Carbon::now()->addDays($pickupInDays)->setTime(16, 0),
                'subtotal' => $price,
                'total' => $price,
                'status' => 'menunggu_pembayaran',
            ]);
            $order->forceFill(['created_at' => $createdAt])->save();
            $order->items()->create([
                'product_id' => $product->id,
                'flavor_id' => $flavor->id,
                'cake_size_id' => $size->id,
                'item_name' => 'Custom Cake '.$design,
                'qty' => 1,
                'unit_price' => $price,
                'subtotal' => $price,
                'cake_text' => $text,
                'decoration_notes' => 'Dominan warna lembut, tanpa fondant.',
            ]);
            $order->statusLogs()->create(['to_status' => 'menunggu_pembayaran', 'changed_by' => $user->id, 'note' => 'Pesanan dibuat oleh pelanggan.']);

            $target = array_search($status, $flow, true);
            for ($step = 1; $step <= $target; $step++) {
                $next = $flow[$step];
                if ($next === 'menunggu_verifikasi' && $method) {
                    $order->payments()->create([
                        'payment_method_id' => $method->id,
                        'amount' => $order->total,
                        'status' => $target > 1 ? 'terverifikasi' : 'menunggu',
                        'verified_by' => $target > 1 ? $kasir->id : null,
                        'verified_at' => $target > 1 ? now() : null,
                    ]);
                }
                $order->changeStatus($next, $next === 'menunggu_verifikasi' ? $user : $kasir, $next === 'menunggu_verifikasi' ? 'Bukti pembayaran diunggah.' : null);
            }
        }

        // Transaksi POS tujuh hari terakhir untuk grafik dan laporan.
        // Butuh metode bayar dari Modul Pembayaran; dilewati bila modul itu belum digabung.
        if (! $tunai || ! $qris) {
            return;
        }

        $posProducts = Product::where('is_custom_design', false)->get();
        for ($day = 6; $day >= 0; $day--) {
            $count = 2 + (($day * 3) % 4);
            for ($n = 0; $n < $count; $n++) {
                $picked = $posProducts->shuffle()->take(2);
                $subtotal = 0;
                $items = [];
                foreach ($picked as $p) {
                    $qty = 1 + ($n % 2);
                    $subtotal += $p->price * $qty;
                    $items[] = ['product_id' => $p->id, 'item_name' => $p->name, 'qty' => $qty, 'unit_price' => $p->price, 'subtotal' => $p->price * $qty];
                }
                $tax = (int) round($subtotal * 0.1);
                $total = $subtotal + $tax;
                $order = Order::create([
                    'channel' => 'pos',
                    'cashier_id' => $kasir->id,
                    'customer_name' => 'Pelanggan Outlet',
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'total' => $total,
                    'status' => 'selesai',
                ]);
                $order->forceFill(['created_at' => Carbon::now()->subDays($day)->setTime(10 + $n, 5 * $n)])->save();
                $order->items()->createMany($items);
                $method = $n % 2 === 0 ? $tunai : $qris;
                $cash = $method->type === 'tunai' ? (int) (ceil($total / 50000) * 50000) : $total;
                $order->payments()->create([
                    'payment_method_id' => $method->id,
                    'amount' => $total,
                    'cash_received' => $cash,
                    'change_amount' => $cash - $total,
                    'status' => 'terverifikasi',
                    'verified_by' => $kasir->id,
                    'verified_at' => $order->created_at,
                ]);
                $order->statusLogs()->create(['to_status' => 'selesai', 'changed_by' => $kasir->id, 'note' => 'Transaksi kasir POS.']);
            }
        }
    }
}