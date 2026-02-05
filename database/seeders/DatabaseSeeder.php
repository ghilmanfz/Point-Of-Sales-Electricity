<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Data Master
            ElectricalUnitSeeder::class,
            ElectricalCategorySeeder::class,
            ElectricalOutletSeeder::class,
            
            // Data Relasi
            SupplierSeeder::class,
            CustomerSeeder::class,
            
            // Data Produk
            ElectricalProductSeeder::class,
            
            // Users & Roles
            RolesSeeder::class,
            AdminUserSeeder::class,
            
            // Data Transaksi (Opsional - Comment jika tidak diperlukan)
            PurchaseSeeder::class,
            SaleSeeder::class,
            
            // Data Manajemen Gudang
            StockOpnameSeeder::class,
            StockTransferSeeder::class,
            ReturnSaleSeeder::class,
        ]);
    }
}
