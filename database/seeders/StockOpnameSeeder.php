<?php

namespace Database\Seeders;

use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use App\Models\Product;
use App\Models\Outlet;
use App\Models\User;
use App\Models\StockMovement;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class StockOpnameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $outlet = Outlet::first();
        $products = Product::all();
        $user = User::where('email', 'admin@pos.com')->first();

        if (!$outlet || $products->isEmpty() || !$user) {
            $this->command->warn('Skipping StockOpnameSeeder: Required data not found.');
            return;
        }

        // Buat 5 stock opname dalam 2 bulan terakhir
        for ($i = 0; $i < 5; $i++) {
            $opnameDate = Carbon::now()->subDays(rand(1, 60));
            
            $stockOpname = StockOpname::create([
                'opname_number' => 'SO-' . $opnameDate->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'outlet_id' => $outlet->id,
                'user_id' => $user->id,
                'opname_date' => $opnameDate,
                'status' => ['draft', 'completed'][rand(0, 1)],
                'notes' => $i % 2 == 0 ? 'Stock opname rutin ' . $opnameDate->format('F Y') : null,
            ]);

            // Pilih 5-15 produk random untuk di-opname
            $selectedProducts = $products->random(rand(5, 15));
            
            foreach ($selectedProducts as $product) {
                $systemStock = $product->current_stock;
                
                // Simulasi selisih stock (kadang ada selisih, kadang tidak)
                $variance = rand(0, 3) == 0 ? rand(-5, 5) : 0;
                $physicalStock = max(0, $systemStock + $variance);
                $difference = $physicalStock - $systemStock;
                
                // Tentukan adjustment type
                $adjustmentType = 'none';
                if ($difference > 0) {
                    $adjustmentType = 'addition';
                } elseif ($difference < 0) {
                    $adjustmentType = 'reduction';
                }
                
                StockOpnameItem::create([
                    'stock_opname_id' => $stockOpname->id,
                    'product_id' => $product->id,
                    'system_stock' => $systemStock,
                    'physical_stock' => $physicalStock,
                    'difference' => $difference,
                    'adjustment_type' => $adjustmentType,
                    'notes' => $difference != 0 ? 'Selisih ' . ($difference > 0 ? '+' : '') . $difference : null,
                ]);

                // Jika stock opname sudah completed, update stock product
                if ($stockOpname->status === 'completed' && $difference != 0) {
                    $stockBefore = $product->current_stock;
                    
                    // Update stock sesuai physical stock
                    $product->current_stock = $physicalStock;
                    $product->save();

                    // Catat stock movement
                    StockMovement::create([
                        'product_id' => $product->id,
                        'outlet_id' => $outlet->id,
                        'type' => 'adjustment',
                        'quantity' => $difference,
                        'stock_before' => $stockBefore,
                        'stock_after' => $physicalStock,
                        'reference' => 'SO-' . $stockOpname->id,
                        'notes' => 'Stock opname adjustment: ' . ($difference > 0 ? 'kelebihan' : 'kekurangan') . ' ' . abs($difference),
                    ]);
                }
            }
        }

        $this->command->info('Created 5 stock opname records with items.');
    }
}
