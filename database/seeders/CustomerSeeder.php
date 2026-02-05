<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Toko Bangunan Jaya',
                'email' => 'tokobangunan@gmail.com',
                'phone' => '081234567890',
                'address' => 'Jl. Raya Bogor KM 25, Jakarta Timur',
                'birth_date' => null,
                'gender' => null,
                'is_member' => true,
                'loyalty_points' => 500,
                'member_discount' => 5.00,
                'is_active' => true,
            ],
            [
                'name' => 'CV Konstruksi Prima',
                'email' => 'konstruksiprima@yahoo.com',
                'phone' => '081234567891',
                'address' => 'Jl. Gatot Subroto No. 123, Jakarta Selatan',
                'birth_date' => null,
                'gender' => null,
                'is_member' => true,
                'loyalty_points' => 1200,
                'member_discount' => 7.50,
                'is_active' => true,
            ],
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@gmail.com',
                'phone' => '081234567892',
                'address' => 'Jl. Mawar No. 15, Depok',
                'birth_date' => '1985-03-15',
                'gender' => 'male',
                'is_member' => true,
                'loyalty_points' => 250,
                'member_discount' => 3.00,
                'is_active' => true,
            ],
            [
                'name' => 'PT Maju Bersama',
                'email' => 'majubersama@company.com',
                'phone' => '081234567893',
                'address' => 'Jl. Sudirman Kav 45, Jakarta Pusat',
                'birth_date' => null,
                'gender' => null,
                'is_member' => true,
                'loyalty_points' => 2500,
                'member_discount' => 10.00,
                'is_active' => true,
            ],
            [
                'name' => 'Budi Wijaya',
                'email' => 'budi.wijaya@hotmail.com',
                'phone' => '081234567894',
                'address' => 'Jl. Anggrek No. 88, Tangerang',
                'birth_date' => '1990-07-20',
                'gender' => 'male',
                'is_member' => false,
                'loyalty_points' => 0,
                'member_discount' => 0.00,
                'is_active' => true,
            ],
            [
                'name' => 'Siti Rahayu',
                'email' => 'siti.rahayu@gmail.com',
                'phone' => '081234567895',
                'address' => 'Jl. Melati No. 22, Bekasi',
                'birth_date' => '1988-11-10',
                'gender' => 'female',
                'is_member' => true,
                'loyalty_points' => 350,
                'member_discount' => 3.00,
                'is_active' => true,
            ],
            [
                'name' => 'Toko Listrik Terang',
                'email' => 'listrikterang@gmail.com',
                'phone' => '081234567896',
                'address' => 'Jl. Pasar Minggu No. 67, Jakarta Selatan',
                'birth_date' => null,
                'gender' => null,
                'is_member' => true,
                'loyalty_points' => 800,
                'member_discount' => 5.00,
                'is_active' => true,
            ],
            [
                'name' => 'Hendra Kusuma',
                'email' => 'hendra.kusuma@yahoo.com',
                'phone' => '081234567897',
                'address' => 'Jl. Kebon Jeruk No. 99, Jakarta Barat',
                'birth_date' => '1982-05-25',
                'gender' => 'male',
                'is_member' => false,
                'loyalty_points' => 0,
                'member_discount' => 0.00,
                'is_active' => true,
            ],
            [
                'name' => 'CV Bangun Karya',
                'email' => 'bangunkarya@company.id',
                'phone' => '081234567898',
                'address' => 'Jl. Raya Cibubur KM 10, Depok',
                'birth_date' => null,
                'gender' => null,
                'is_member' => true,
                'loyalty_points' => 1500,
                'member_discount' => 7.50,
                'is_active' => true,
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@gmail.com',
                'phone' => '081234567899',
                'address' => 'Jl. Cempaka No. 33, Jakarta Timur',
                'birth_date' => '1995-09-18',
                'gender' => 'female',
                'is_member' => true,
                'loyalty_points' => 180,
                'member_discount' => 3.00,
                'is_active' => true,
            ],
            [
                'name' => 'Customer Umum',
                'email' => null,
                'phone' => null,
                'address' => null,
                'birth_date' => null,
                'gender' => null,
                'is_member' => false,
                'loyalty_points' => 0,
                'member_discount' => 0.00,
                'is_active' => true,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
