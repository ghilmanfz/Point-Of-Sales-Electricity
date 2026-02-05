<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'PT Schneider Electric Indonesia',
                'contact_person' => 'Budi Santoso',
                'phone' => '021-5551234',
                'email' => 'sales@schneider.co.id',
                'address' => 'Jl. Sudirman Kav 52-53, Jakarta Selatan',
                'is_active' => true,
            ],
            [
                'name' => 'PT Panasonic Gobel Indonesia',
                'contact_person' => 'Siti Nurhaliza',
                'phone' => '021-5552345',
                'email' => 'info@panasonic.co.id',
                'address' => 'Jl. Dewi Sartika No. 14, Jakarta Timur',
                'is_active' => true,
            ],
            [
                'name' => 'CV Mitra Elektrik Jaya',
                'contact_person' => 'Ahmad Yani',
                'phone' => '021-5553456',
                'email' => 'mitraelektrik@gmail.com',
                'address' => 'Jl. Raya Bekasi KM 18, Bekasi',
                'is_active' => true,
            ],
            [
                'name' => 'PT Broco Indonesia',
                'contact_person' => 'Dewi Lestari',
                'phone' => '021-5554567',
                'email' => 'sales@broco.co.id',
                'address' => 'Jl. Daan Mogot KM 19, Jakarta Barat',
                'is_active' => true,
            ],
            [
                'name' => 'PT Supreme Cable Manufacturing',
                'contact_person' => 'Rudi Hartono',
                'phone' => '021-5555678',
                'email' => 'info@supreme-cable.com',
                'address' => 'Jl. Raya Narogong KM 26, Bekasi',
                'is_active' => true,
            ],
            [
                'name' => 'PT Philips Indonesia',
                'contact_person' => 'Linda Wijaya',
                'phone' => '021-5556789',
                'email' => 'sales@philips.co.id',
                'address' => 'Jl. Buncit Raya Kav 99-100, Jakarta Selatan',
                'is_active' => true,
            ],
            [
                'name' => 'CV Cahaya Elektrik',
                'contact_person' => 'Hendra Gunawan',
                'phone' => '021-5557890',
                'email' => 'cahayaelektrik@yahoo.com',
                'address' => 'Jl. Pasar Baru No. 45, Jakarta Pusat',
                'is_active' => true,
            ],
            [
                'name' => 'PT Eaton Indonesia',
                'contact_person' => 'Maria Angelina',
                'phone' => '021-5558901',
                'email' => 'sales@eaton.co.id',
                'address' => 'Jl. TB Simatupang Kav 88, Jakarta Selatan',
                'is_active' => true,
            ],
            [
                'name' => 'PT ABB Sakti Industri',
                'contact_person' => 'Bambang Suryadi',
                'phone' => '021-5559012',
                'email' => 'info@abb.co.id',
                'address' => 'Jl. Jababeka Raya Blok F, Cikarang',
                'is_active' => true,
            ],
            [
                'name' => 'CV Sumber Listrik Abadi',
                'contact_person' => 'Rina Kusuma',
                'phone' => '021-5550123',
                'email' => 'sumberlistrik@gmail.com',
                'address' => 'Jl. Kramat Raya No. 78, Jakarta Pusat',
                'is_active' => true,
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
