<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

/**
 * Proteksi anti-IDOR: pelanggan hanya boleh mengakses pesanan miliknya.
 * Pemilik: Nabila Naila Salsabila
 */
class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Order $order): bool
    {
        return $user->isInternal() || ($order->user_id !== null && $order->user_id === $user->id);
    }

    public function update(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->isEditableByCustomer();
    }

    public function cancel(User $user, Order $order): bool
    {
        return $this->update($user, $order);
    }

    public function pay(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->status === 'menunggu_pembayaran';
    }

    public function approve(User $user, Order $order): bool
    {
        return $user->isInternal() && $order->status === 'menunggu_verifikasi';
    }

    public function delete(User $user, Order $order): bool
    {
        return $user->role === 'admin';
    }
}