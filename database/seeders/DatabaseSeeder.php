<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin
        User::create([
            'name' => 'Admin Rental',
            'email' => 'admin@rentgame.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // 2. Seed Pembeli
        User::create([
            'name' => 'Pembeli Game',
            'email' => 'pembeli@rentgame.com',
            'password' => Hash::make('pembeli123'),
            'role' => 'pembeli',
        ]);

        // 3. Seed Mock Products
        Produk::create([
            'nama_produk' => 'Cyberpunk 2077',
            'deskripsi' => 'An open-world, action-adventure RPG set in the megalopolis of Night City, where you play as a cyberpunk mercenary.',
            'kategori' => 'game',
            'harga_sewa' => 15000.00,
            'stok' => 5,
            'gambar' => null,
            'link_akses' => 'https://github.com/cyberpunk-game-mock-download',
        ]);

        Produk::create([
            'nama_produk' => 'Elden Ring',
            'deskripsi' => 'Rise, Tarnished, and be guided by grace to brandish the power of the Elden Ring and become an Elden Lord in the Lands Between.',
            'kategori' => 'game',
            'harga_sewa' => 20000.00,
            'stok' => 3,
            'gambar' => null,
            'link_akses' => 'https://itch.io/elden-ring-mock-download',
        ]);

        Produk::create([
            'nama_produk' => 'Tasker Premium App',
            'deskripsi' => 'Automate everything from settings to SMS. Customize your Android experience with one of the most powerful tools available.',
            'kategori' => 'android',
            'harga_sewa' => 5000.00,
            'stok' => 10,
            'gambar' => null,
            'link_akses' => 'https://github.com/tasker-automation-app',
        ]);

        Produk::create([
            'nama_produk' => 'Nova Launcher Prime',
            'deskripsi' => 'Nova Launcher is a powerful, customizable, and versatile home screen replacement for Android users.',
            'kategori' => 'android',
            'harga_sewa' => 8000.00,
            'stok' => 8,
            'gambar' => null,
            'link_akses' => 'https://itch.io/nova-launcher-app',
        ]);
    }
}
