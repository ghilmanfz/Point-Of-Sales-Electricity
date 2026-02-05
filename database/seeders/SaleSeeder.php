<?php

namespace Database\Seeders;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Outlet;
use App\Models\User;
use App\Models\StockMovement;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = Customer::all();
        $outlet = Outlet::first();
        $products = Product::where('current_stock', '>', 0)->get();
        $user = User::where('email', 'kasir@pos.com')->first();

        if ($customers->isEmpty() || !$outlet || $products->isEmpty() || !$user) {
            $this->command->warn('Skipping SaleSeeder: Required data not found.');
            return;
        }

        // Buat 30 transaksi penjualan dalam 30 hari terakhir
        for ($i = 0; $i < 30; $i++) {
            $customer = $customers->random();
            $saleDate = Carbon::now()->subDays(rand(0, 30));
            
            $sale = Sale::create([
                'customer_id' => $customer->id,
                'outlet_id' => $outlet->id,
                'user_id' => $user->id,
                'invoice_number' => 'INV-' . $saleDate->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'sale_date' => $saleDate,
                'subtotal' => 0,
                'discount_amount' => 0,
                'tax_amount' => 0,
                'total_amount' => 0,
                'paid_amount' => 0,
                'change_amount' => 0,
                'status' => 'completed',
                'notes' => null,
            ]);

            // Tambahkan 1-5 item per penjualan
            $itemCount = rand(1, 5);
            $subtotal = 0;

            for ($j = 0; $j < $itemCount; $j++) {
                $product = $products->where('current_stock', '>', 0)->random();
                
                // Quantity random tapi tidak melebihi stock
                $maxQty = min($product->current_stock, 10);
                if ($maxQty < 1) continue;
                
                $quantity = rand(1, $maxQty);
                
                // Gunakan harga retail atau wholesale tergantung customer
                $unitPrice = $customer->is_member && rand(0, 1) == 0 
                    ? $product->wholesale_price 
                    : $product->retail_price;
                
                $itemSubtotal = $quantity * $unitPrice;
                
                // Simpan stock sebelumnya
                $stockBefore = $product->current_stock;

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'discount_amount' => 0,
                    'total_price' => $itemSubtotal,
                ]);

                // Kurangi stock product
                $product->decrement('current_stock', $quantity);
                
                // Refresh product untuk mendapatkan stock terbaru
                $product->refresh();

                // Catat stock movement
                StockMovement::create([
                    'product_id' => $product->id,
                    'outlet_id' => $outlet->id,
                    'type' => 'out',
                    'quantity' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $product->current_stock,
                    'reference' => 'INV-' . $sale->id,
                    'notes' => 'Penjualan ke ' . $customer->name,
                ]);

                $subtotal += $itemSubtotal;
            }

            // Hitung diskon dan total
            $discountAmount = ($subtotal * $customer->member_discount) / 100;
            $afterDiscount = $subtotal - $discountAmount;
            $taxAmount = 0; // Tidak ada pajak untuk penjualan retail
            $totalAmount = $afterDiscount + $taxAmount;
            
            // Hitung kembalian (assume customer bayar pas atau lebih)
            $paidAmount = ceil($totalAmount / 1000) * 1000; // Pembulatan ke atas ribuan
            $changeAmount = $paidAmount - $totalAmount;

            $sale->update([
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
            ]);

            // Update loyalty points untuk member
            if ($customer->is_member) {
                $points = floor($totalAmount / 10000); // 1 point per 10rb
                $customer->increment('loyalty_points', $points);
            }
        }

        $this->command->info('Created 30 sale transactions with items and stock movements.');
    }
}
