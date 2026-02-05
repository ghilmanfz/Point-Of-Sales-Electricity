<?php

namespace Database\Seeders;

use App\Models\Outlet;
use Illuminate\Database\Seeder;

class ElectricalOutletSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $outlets = [
            [
                'name' => 'Toko Listrik Cahaya - Pusat',
                'address' => 'Jl. Pasar Baru No. 123, Jakarta Pusat',
                'phone' => '021-3456789',
                'email' => 'pusat@tokolistrik.com',
                'tax_rate' => 11.00,
                'is_active' => true,
            ],
            [
                'name' => 'Toko Listrik Cahaya - Cabang Bekasi',
                'address' => 'Jl. Raya Bekasi KM 20, Bekasi',
                'phone' => '021-8765432',
                'email' => 'bekasi@tokolistrik.com',
                'tax_rate' => 11.00,
                'is_active' => true,
            ],
            [
                'name' => 'Toko Listrik Cahaya - Cabang Tangerang',
                'address' => 'Jl. Daan Mogot KM 15, Tangerang',
                'phone' => '021-5678901',
                'email' => 'tangerang@tokolistrik.com',
                'tax_rate' => 11.00,
                'is_active' => true,
            ],
        ];

        foreach ($outlets as $outlet) {
            Outlet::create($outlet);
        }
    }
}
