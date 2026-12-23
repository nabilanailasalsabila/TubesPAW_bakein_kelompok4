<?php
namespace Database\Seeders;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
class PembayaranSeeder extends Seeder
{
public function run(): void
{
// Salin gambar QRIS contoh ke storage publik.
$qrisPath = 'qris/qris-bakein.png';
if (! Storage::disk('public')->exists($qrisPath) &&
file_exists(public_path('images/qris-bakein.png'))) {
Storage::disk('public')->put($qrisPath, file_get_contents(public_path('images/qris-bakein.png')));
}
$methods = [
['name' => 'QRIS Bake In', 'type' => 'qris', 'qris_image' => $qrisPath,
'for_online' => true, 'for_pos' => true],
['name' => 'Transfer BCA', 'type' => 'transfer', 'bank_name' => 'BCA',
'account_number' => '5270824891', 'account_name' => 'Bake In Purwokerto', 'for_online' => true,
'for_pos' => false],
['name' => 'Transfer Mandiri', 'type' => 'transfer', 'bank_name' => 'Mandiri',
'account_number' => '1390012345678', 'account_name' => 'Bake In Purwokerto', 'for_online' =>
true, 'for_pos' => false],
['name' => 'Tunai', 'type' => 'tunai', 'for_online' => false, 'for_pos' => true],
['name' => 'Kartu Debit', 'type' => 'debit', 'for_online' => false, 'for_pos' =>
true],
];
foreach ($methods as $data) {
PaymentMethod::updateOrCreate(['name' => $data['name']], $data + ['is_active' =>
true]);
}
}
}