<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class ElectricalCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kabel Listrik',
                'description' => 'Berbagai jenis kabel listrik untuk instalasi rumah dan industri',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'MCB & ELCB',
                'description' => 'Miniature Circuit Breaker dan Earth Leakage Circuit Breaker',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Stop Kontak & Saklar',
                'description' => 'Stop kontak, colokan, dan saklar berbagai jenis',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Lampu',
                'description' => 'Lampu LED, TL, Bohlam, dan perlengkapan lampu',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Fitting & Holder',
                'description' => 'Fitting lampu, dudukan lampu, dan aksesori',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Pipa & Conduit',
                'description' => 'Pipa PVC, conduit, dan aksesori instalasi kabel',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Box Panel & MCB Box',
                'description' => 'Box panel listrik, MCB box, dan komponen panel',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Konektor & Terminal',
                'description' => 'Konektor kabel, terminal block, dan sambungan listrik',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Stabilizer & UPS',
                'description' => 'Stabilizer tegangan dan UPS',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Extension & Kabel Roll',
                'description' => 'Kabel extension, kabel roll, dan stop kontak portable',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Timer & Relay',
                'description' => 'Timer listrik, relay, dan kontaktor',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Alat Ukur Listrik',
                'description' => 'Multimeter, Tang Ampere, Tespen, dan alat ukur lainnya',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Motor Listrik',
                'description' => 'Motor listrik AC/DC dan komponennya',
                'image' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Isolasi & Perlengkapan',
                'description' => 'Isolasi listrik, cable ties, dan perlengkapan instalasi',
                'image' => null,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
