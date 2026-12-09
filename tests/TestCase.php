<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    /**
     * Isi database dengan data contoh lengkap (akun, katalog, pembayaran, pesanan).
     */
    protected function seedBakeIn(): void
    {
        Storage::fake('public');
        $this->seed();
    }

    protected function admin(): User
    {
        return User::where('email', 'admin@bakein.id')->firstOrFail();
    }

    protected function kasir(): User
    {
        return User::where('email', 'kasir@bakein.id')->firstOrFail();
    }

    protected function pelanggan(string $email = 'nadia@contoh.id'): User
    {
        return User::where('email', $email)->firstOrFail();
    }
}
