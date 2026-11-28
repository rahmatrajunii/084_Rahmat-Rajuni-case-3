<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::query()->where('email', 'demo@ruangstok.test')->firstOrFail();

        $products = [
            ['sku' => 'EL-001', 'name' => 'Laptop Lenovo ThinkPad', 'category' => 'Elektronik', 'quantity' => 12, 'minimum_stock' => 5, 'unit' => 'pcs', 'location' => 'Ruang IT', 'notes' => 'Untuk kebutuhan operasional'],
            ['sku' => 'ATK-014', 'name' => 'Buku Catatan A5', 'category' => 'ATK', 'quantity' => 4, 'minimum_stock' => 10, 'unit' => 'pcs', 'location' => 'Gudang ATK', 'notes' => 'Stok perlu segera ditambah'],
            ['sku' => 'EL-008', 'name' => 'Mouse Wireless Logitech', 'category' => 'Elektronik', 'quantity' => 18, 'minimum_stock' => 6, 'unit' => 'pcs', 'location' => 'Lemari A-02', 'notes' => null],
            ['sku' => 'FR-003', 'name' => 'Kursi Kerja Ergonomis', 'category' => 'Furniture', 'quantity' => 7, 'minimum_stock' => 3, 'unit' => 'pcs', 'location' => 'Ruang Meeting', 'notes' => null],
            ['sku' => 'PR-002', 'name' => 'Kertas A4 80gsm', 'category' => 'Peralatan', 'quantity' => 3, 'minimum_stock' => 8, 'unit' => 'pcs', 'location' => 'Gudang ATK', 'notes' => 'Simpan di tempat kering'],
        ];

        foreach ($products as $product) {
            Product::query()->firstOrCreate(
                ['user_id' => $user->id, 'sku' => $product['sku']],
                $product,
            );
        }
    }
}
