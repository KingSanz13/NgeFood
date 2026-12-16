<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);

        User::updateOrCreate(
            ['email' => 'pelanggan@gofood.test'],
            [
                'name' => 'Budi Santoso',
                'password' => 'password',
                'role' => 'user',
            ]
        );

        $menus = [
            [
                'nama' => 'Nasi Goreng Spesial Kampung',
                'deskripsi' => 'Nasi goreng rempah autentik dengan telur mata sapi, suwiran ayam panggang, acar segar, dan kerupuk udang.',
                'harga' => 28000,
                'kategori' => 'Makanan',
                'tersedia' => true,
                'prep_time' => 15,
                'is_featured' => true,
                'badge' => 'Best Seller',
            ],
            [
                'nama' => 'Ayam Geprek Sambal Matah',
                'deskripsi' => 'Ayam krispi renyah digeprek dengan sambal matah Bali segar, lalapan, dan nasi hangat pulen.',
                'harga' => 25000,
                'kategori' => 'Makanan',
                'tersedia' => true,
                'prep_time' => 15,
                'is_featured' => true,
                'badge' => 'Pedas Nikmat',
            ],
            [
                'nama' => 'Soto Ayam Lamongan Koya',
                'deskripsi' => 'Kuah kuning gurih kaya rempah dengan suwiran ayam kampung, soun, telur rebus, dan taburan koya gurih.',
                'harga' => 24000,
                'kategori' => 'Makanan',
                'tersedia' => true,
                'prep_time' => 12,
                'is_featured' => false,
                'badge' => 'Favorit',
            ],
            [
                'nama' => 'Beef Smash Burger Deluxe',
                'deskripsi' => 'Double patty daging sapi panggang juicy dengan keju cheddar leleh, caramelized onion, dan saus spesial.',
                'harga' => 42000,
                'kategori' => 'Fast Food',
                'tersedia' => true,
                'prep_time' => 18,
                'is_featured' => true,
                'badge' => 'Chef Choice',
            ],
            [
                'nama' => 'Es Kopi Susu Gula Aren',
                'deskripsi' => 'Espresso arabika pilihan dipadukan susu segar creamy dan gula aren organik asli.',
                'harga' => 18000,
                'kategori' => 'Kopi',
                'tersedia' => true,
                'prep_time' => 7,
                'is_featured' => true,
                'badge' => 'Best Seller',
            ],
            [
                'nama' => 'Matcha Oat Latte Premium',
                'deskripsi' => 'Uji matcha Jepang autentik dengan susu oat lembut, manis seimbang dan menyegarkan.',
                'harga' => 22000,
                'kategori' => 'Minuman',
                'tersedia' => true,
                'prep_time' => 8,
                'is_featured' => false,
                'badge' => 'Baru',
            ],
            [
                'nama' => 'Es Teh Leci Mint Segar',
                'deskripsi' => 'Seduhan teh melati wangi dengan buah leci manis, daun mint, dan perasan jeruk nipis.',
                'harga' => 15000,
                'kategori' => 'Minuman',
                'tersedia' => true,
                'prep_time' => 5,
                'is_featured' => false,
                'badge' => null,
            ],
            [
                'nama' => 'Kentang Goreng Truffle Parmesan',
                'deskripsi' => 'Kentang goreng renyah berbalut minyak truffle aromatik dan taburan keju parmesan.',
                'harga' => 19000,
                'kategori' => 'Snack',
                'tersedia' => true,
                'prep_time' => 10,
                'is_featured' => false,
                'badge' => 'Camilan',
            ],
            [
                'nama' => 'Cheesecake Burnt Basque',
                'deskripsi' => 'Kue keju panggang karamel bertekstur lembut lumer di mulut dengan saus beri.',
                'harga' => 29000,
                'kategori' => 'Dessert',
                'tersedia' => true,
                'prep_time' => 10,
                'is_featured' => true,
                'badge' => 'Manis',
            ],
        ];

        foreach ($menus as $item) {
            Menu::firstOrCreate(['nama' => $item['nama']], $item);
        }

        $vouchers = [
            [
                'code' => 'HEMAT15',
                'nama' => 'Diskon Spesial 15%',
                'deskripsi' => 'Potongan 15% hingga Rp 15.000 untuk semua menu favorit.',
                'type' => 'percent',
                'value' => 15,
                'min_order' => 20000,
                'max_discount' => 15000,
                'quota' => 500,
                'is_active' => true,
            ],
            [
                'code' => 'GOFOOD10K',
                'nama' => 'Potongan Langsung Rp 10.000',
                'deskripsi' => 'Hemat Rp 10.000 dengan minimal belanja Rp 40.000.',
                'type' => 'fixed',
                'value' => 10000,
                'min_order' => 40000,
                'max_discount' => null,
                'quota' => 300,
                'is_active' => true,
            ],
        ];

        foreach ($vouchers as $voucher) {
            Voucher::firstOrCreate(['code' => $voucher['code']], $voucher);
        }
    }
}
