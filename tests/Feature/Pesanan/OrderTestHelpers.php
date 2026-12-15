<?php

namespace Tests\Feature\Pesanan;

use App\Models\CakeSize;
use App\Models\Flavor;
use App\Models\Order;
use App\Models\User;

trait OrderTestHelpers
{
    protected function orderPayload(array $override = []): array
    {
        return $override + [
            'customer_name' => 'Nadia Putri',
            'customer_phone' => '081234567890',
            'product_id' => '',
            'flavor_id' => Flavor::orderBy('id')->skip(1)->first()->id,
            'cake_size_id' => CakeSize::where('diameter_cm', 20)->first()->id,
            'cake_text' => 'Selamat Ulang Tahun',
            'decoration_notes' => 'Warna pink pastel',
            'pickup_date' => now()->addDays(3)->toDateString(),
            'pickup_time' => '10:00',
        ];
    }

    protected function createOrderFor(User $user, string $status = 'menunggu_pembayaran'): Order
    {
        $this->actingAs($user)->post(route('pesan.store'), $this->orderPayload())->assertSessionHasNoErrors();
        $order = Order::where('user_id', $user->id)->latest('id')->firstOrFail();
        if ($status !== 'menunggu_pembayaran') {
            $order->update(['status' => $status]);
        }

        return $order;
    }
}