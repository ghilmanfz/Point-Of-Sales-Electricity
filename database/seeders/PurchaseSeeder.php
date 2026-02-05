<?php

namespace Database\Seeders;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Outlet;
use App\Models\User;
use App\Models\StockMovement;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = Supplier::all();
        $outlet = Outlet::first();
        $products = Product::all();
        $user = User::where('email', 'admin@pos.com')->first();

        if ($suppliers->isEmpty() || !$outlet || $products->isEmpty() || !$user) {
            $this->command->warn('Skipping PurchaseSeeder: Required data (suppliers, outlets, products, user) not found.');
            return;
        }

        // Buat 10 transaksi pembelian dalam 3 bulan terakhir
        for ($i = 0; $i < 10; $i++) {
            $supplier = $suppliers->random();
            $purchaseDate = Carbon::now()->subDays(rand(1, 90));
            
            $purchase = Purchase::create([
                'supplier_id' => $supplier->id,
                'outlet_id' => $outlet->id,
                'user_id' => $user->id,
                'purchase_number' => 'PB-' . $purchaseDate->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'purchase_date' => $purchaseDate,
                'total_amount' => 0, // akan di-update setelah menambah items
                'status' => 'completed', // Semua completed agar stock ter-update
                'notes' => $i % 2 == 0 ? 'Pembelian rutin ' . $purchaseDate->format('F Y') : null,
            ]);

            // Tambahkan 3-8 item per pembelian
            $itemCount = rand(3, 8);
            $totalAmount = 0;

            for ($j = 0; $j < $itemCount; $j++) {
                $product = $products->random();
                $quantity = rand(5, 50);
                $unitPrice = $product->purchase_price;
                $totalPrice = $quantity * $unitPrice;
                
                // Simpan stock sebelumnya
                $stockBefore = $product->current_stock;

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);

                // Update stock product
                $product->increment('current_stock', $quantity);
                
                // Refresh product untuk mendapatkan stock terbaru
                $product->refresh();

                // Catat stock movement
                StockMovement::create([
                    'product_id' => $product->id,
                    'outlet_id' => $outlet->id,
                    'type' => 'in',
                    'quantity' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $product->current_stock,
                    'reference' => 'PB-' . $purchase->id,
                    'notes' => 'Pembelian dari ' . $supplier->name,
                ]);

                $totalAmount += $totalPrice;
            }

            // Update total pembelian
            $purchase->update([
                'total_amount' => $totalAmount,
            ]);
        }

        $this->command->info('Created 10 purchase transactions with items and stock movements.');
    }
}
