<?php

namespace Database\Seeders;

use App\Models\ReturnSale;
use App\Models\ReturnItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Outlet;
use App\Models\User;
use App\Models\StockMovement;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ReturnSaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sales = Sale::with('saleItems')->where('status', 'completed')->limit(10)->get();
        $outlet = Outlet::first();
        $user = User::where('email', 'kasir@pos.com')->first();

        if ($sales->isEmpty() || !$outlet || !$user) {
            $this->command->warn('Skipping ReturnSaleSeeder: No completed sales found.');
            return;
        }

        // Buat 5 retur penjualan dari sales yang ada
        $returCount = min(5, $sales->count());
        
        for ($i = 0; $i < $returCount; $i++) {
            $sale = $sales[$i];
            $returnDate = Carbon::parse($sale->sale_date)->addDays(rand(1, 7));
            
            $returnSale = ReturnSale::create([
                'return_number' => 'RET-' . $returnDate->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'sale_id' => $sale->id,
                'outlet_id' => $outlet->id,
                'user_id' => $user->id,
                'return_date' => $returnDate,
                'type' => ['exchange', 'refund'][rand(0, 1)],
                'refund_amount' => 0, // akan di-update
                'status' => 'completed',
                'notes' => ['Barang rusak', 'Salah beli', 'Tidak sesuai', 'Cacat produk'][rand(0, 3)],
            ]);

            // Pilih 1-2 item untuk diretur dari sale items
            $saleItems = $sale->saleItems;
            if ($saleItems->isEmpty()) continue;
            
            $itemsToReturn = $saleItems->random(min(rand(1, 2), $saleItems->count()));
            $totalAmount = 0;

            foreach ($itemsToReturn as $saleItem) {
                // Quantity retur bisa sebagian atau semua
                $returnQuantity = rand(1, $saleItem->quantity);
                $returnAmount = $returnQuantity * $saleItem->unit_price;
                
                ReturnItem::create([
                    'return_sale_id' => $returnSale->id,
                    'product_id' => $saleItem->product_id,
                    'quantity' => $returnQuantity,
                    'unit_price' => $saleItem->unit_price,
                    'total_price' => $returnAmount,
                    'reason' => $returnSale->notes,
                ]);

                $totalAmount += $returnAmount;

                // Update stock product (kembalikan stock)
                $product = Product::find($saleItem->product_id);
                $stockBefore = $product->current_stock;
                $product->increment('current_stock', $returnQuantity);
                $product->refresh();

                // Catat stock movement
                StockMovement::create([
                    'product_id' => $product->id,
                    'outlet_id' => $outlet->id,
                    'type' => 'in',
                    'quantity' => $returnQuantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $product->current_stock,
                    'reference' => 'RET-' . $returnSale->id,
                    'notes' => 'Retur penjualan: ' . $returnSale->notes,
                ]);
            }

            // Update refund amount
            $returnSale->update([
                'refund_amount' => $totalAmount,
            ]);
        }

        $this->command->info('Created ' . $returCount . ' return sale records with items.');
    }
}
