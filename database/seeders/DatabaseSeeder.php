<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        Barang::factory()->createMany([
            [
                'nama_barang' => 'Laptop',
                'kode_barang' => 'LB001',
                'harga_barang' => 15000000.00,
            ],
            [
                'nama_barang' => 'Smartphone',
                'kode_barang' => 'SP001',
                'harga_barang' => 8000000.00,
            ],
            [
                'nama_barang' => 'Tablet',
                'kode_barang' => 'TB001',
                'harga_barang' => 5000000.00,
            ],
        ]);
    }
}
