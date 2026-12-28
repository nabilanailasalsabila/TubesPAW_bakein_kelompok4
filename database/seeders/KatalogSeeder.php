<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Custom Cake'   => 'Desain kue yang bisa disesuaikan rasa, ukuran, dan tulisannya.',
            'Whole Cake'    => 'Kue utuh siap ambil di outlet.',
            'Sliced Cake'   => 'Potongan kue untuk dinikmati langsung.',
            'Roti & Pastry' => 'Roti dan pastry yang dipanggang setiap pagi.',
            'Minuman'       => 'Kopi dan teh teman makan kue.',
        ];

        $cat = [];
        foreach ($categories as $name => $desc) {
            $cat[$name] = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $desc]
            )->id;
        }

        // Format: [kategori, nama, deskripsi, harga, stok, desain custom?]
        $products = [
            ['Custom Cake', 'Sage Garden', 'Buttercream floral warna sage dengan hiasan bunga kecil di pinggir kue.', 350000, 0, true],
            ['Custom Cake', 'Choco Bloom', 'Ganache cokelat meleleh dengan rosette buttercream dan tulisan ucapan.', 350000, 0, true],
            ['Custom Cake', 'Pink Drip Birthday', 'Kue ulang tahun dengan drip cokelat merah muda dan sprinkles.', 350000, 0, true],
            ['Custom Cake', 'Minimalis Putih', 'Tampilan polos elegan, cocok untuk lamaran dan syukuran.', 350000, 0, true],
            ['Whole Cake', 'Burnt Cheesecake', 'Cheesecake gaya Basque dengan permukaan karamel gosong.', 325000, 3, false],
            ['Sliced Cake', 'Strawberry Shortcake', 'Sponge lembut, krim segar, dan stroberi.', 38000, 4, false],
            ['Sliced Cake', 'Belgian Choco Slice', 'Potongan kue cokelat Belgia berlapis ganache.', 42000, 8, false],
            ['Roti & Pastry', 'Butter Croissant', 'Croissant mentega berlapis renyah.', 22000, 12, false],
            ['Roti & Pastry', 'Pain au Chocolat', 'Pastry mentega isi cokelat batang.', 26000, 7, false],
            ['Minuman', 'Sea Salt Latte', 'Kopi susu dengan krim asin gurih.', 32000, 18, false],
            ['Minuman', 'Earl Grey Milk Tea', 'Teh earl grey dengan susu segar.', 25000, 15, false],
        ];

        foreach ($products as [$category, $name, $desc, $price, $stock, $custom]) {
            Product::updateOrCreate(['slug' => Str::slug($name)], [
                'category_id'      => $cat[$category],
                'name'             => $name,
                'description'      => $desc,
                'price'            => $price,
                'stock'            => $stock,
                'is_custom_design' => $custom,
                'is_active'        => true,
            ]);
        }
    }
}