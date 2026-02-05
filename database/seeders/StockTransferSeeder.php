<?php

namespace Database\Seeders;

use App\Models\StockTransfer;
use App\Models\Product;
use App\Models\Outlet;
use App\Models\User;
use App\Models\StockMovement;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class StockTransferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $outlets = Outlet::all();
        $products = Product::where('current_stock', '>', 10)->get();
        $userAdmin = User::where('email', 'admin@pos.com')->first();
        $userKasir = User::where('email', 'kasir@pos.com')->first();

        if ($outlets->count() < 2 || $products->isEmpty() || !$userAdmin) {
            $this->command->warn('Skipping StockTransferSeeder: Need at least 2 outlets and products.');
            return;
        }

        $outletPusat = $outlets->first();
        $outletCabang = $outlets->skip(1)->first();

        // Buat 15 transfer stok individual (1 product per transfer)
        for ($i = 0; $i < 15; $i++) {
            $transferDate = Carbon::now()->subDays(rand(1, 45));
            
            // Alternatif arah transfer
            $fromOutlet = $i % 2 == 0 ? $outletPusat : $outletCabang;
            $toOutlet = $i % 2 == 0 ? $outletCabang : $outletPusat;
            
            // Pilih 1 produk untuk ditransfer
            $product = $products->random();
            $quantity = rand(5, 20);
            
            $status = ['pending', 'approved', 'completed', 'cancelled'][rand(0, 3)];
            $approvedBy = ($status === 'approved' || $status === 'completed') ? $userAdmin->id : null;
            $transferredAt = $status === 'completed' ? $transferDate->copy()->addHours(rand(1, 24)) : null;
            
            $stockTransfer = StockTransfer::create([
                'transfer_number' => 'TRF-' . $transferDate->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'from_outlet_id' => $fromOutlet->id,
                'to_outlet_id' => $toOutlet->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'status' => $status,
                'requested_by' => $userKasir->id ?? $userAdmin->id,
                'approved_by' => $approvedBy,
                'transferred_at' => $transferredAt,
                'notes' => 'Transfer dari ' . $fromOutlet->name . ' ke ' . $toOutlet->name,
            ]);

            // Jika status completed, catat stock movement
            if ($status === 'completed') {
                $stockBefore = $product->current_stock;
                
                // Stock movement OUT dari outlet asal
                StockMovement::create([
                    'product_id' => $product->id,
                    'outlet_id' => $fromOutlet->id,
                    'type' => 'transfer',
                    'quantity' => -$quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => max(0, $stockBefore - $quantity),
                    'reference' => 'TRF-OUT-' . $stockTransfer->id,
                    'notes' => 'Transfer keluar ke ' . $toOutlet->name,
                ]);

                // Stock movement IN ke outlet tujuan
                StockMovement::create([
                    'product_id' => $product->id,
                    'outlet_id' => $toOutlet->id,
                    'type' => 'transfer',
                    'quantity' => $quantity,
                    'stock_before' => 0, // Simplified - assume tracking per outlet
                    'stock_after' => $quantity,
                    'reference' => 'TRF-IN-' . $stockTransfer->id,
                    'notes' => 'Transfer masuk dari ' . $fromOutlet->name,
                ]);
            }
        }

        $this->command->info('Created 15 stock transfer records.');
    }
}
