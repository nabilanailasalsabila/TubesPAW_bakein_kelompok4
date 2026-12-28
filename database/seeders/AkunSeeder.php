<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
class AkunSeeder extends Seeder
{
public function run(): void
{
$users = [
['name' => 'Alya Rahma', 'email' => 'admin@bakein.id', 'phone' => '081226001122', 
'role' => 'admin', 'password' => 'bakein123'],
['name' => 'Rina Kartika', 'email' => 'kasir@bakein.id', 'phone' => '081226003344', 
'role' => 'kasir', 'password' => 'bakein123'],
['name' => 'Nadia Putri', 'email' => 'nadia@contoh.id', 'phone' => '081294775301', 
'role' => 'pelanggan', 'password' => 'password123'],
['name' => 'Amanda Yusuf', 'email' => 'amanda@contoh.id', 'phone' => 
'085712014430', 'role' => 'pelanggan', 'password' => 'password123'],
['name' => 'Raka Ananta', 'email' => 'raka@contoh.id', 'phone' => '087889901221', 
'role' => 'pelanggan', 'password' => 'password123'],
];
foreach ($users as $data) {
User::updateOrCreate(['email' => $data['email']], $data + ['is_active' => true]);
}
}
}