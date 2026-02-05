<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class ElectricalUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            [
                'name' => 'Pcs',
                'symbol' => 'pcs',
                'is_active' => true,
            ],
            [
                'name' => 'Meter',
                'symbol' => 'm',
                'is_active' => true,
            ],
            [
                'name' => 'Roll',
                'symbol' => 'roll',
                'is_active' => true,
            ],
            [
                'name' => 'Box',
                'symbol' => 'box',
                'is_active' => true,
            ],
            [
                'name' => 'Set',
                'symbol' => 'set',
                'is_active' => true,
            ],
            [
                'name' => 'Pack',
                'symbol' => 'pack',
                'is_active' => true,
            ],
            [
                'name' => 'Unit',
                'symbol' => 'unit',
                'is_active' => true,
            ],
            [
                'name' => 'Lusin',
                'symbol' => 'lusin',
                'is_active' => true,
            ],
            [
                'name' => 'Kg',
                'symbol' => 'kg',
                'is_active' => true,
            ],
        ];

        foreach ($units as $unit) {
            Unit::create($unit);
        }
    }
}
