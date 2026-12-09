<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seeder dipecah per modul supaya setiap anggota mengelola datanya sendiri.
     */
    public function run(): void
    {
        $seeders = [
            AkunSeeder::class,        // Abiyyu
            KatalogSeeder::class,     // Galih
            PembayaranSeeder::class,  // Davina
            PesananSeeder::class,     // Nabila
        ];

        foreach ($seeders as $seeder) {
            if (class_exists($seeder)) {
                $this->call($seeder);
            }
        }
    }
}
