<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== SAMPLE DATA PRODUK TOKO LISTRIK ===" . PHP_EOL . PHP_EOL;

$products = App\Models\Product::with('category', 'unit')->limit(15)->get();

foreach($products as $p) {
    echo sprintf(
        "%-40s | %-20s | Stock: %3d | Retail: Rp %s",
        $p->name,
        $p->category->name,
        $p->current_stock,
        number_format($p->retail_price, 0, ',', '.')
    ) . PHP_EOL;
}

echo PHP_EOL . "=== SAMPLE DATA SUPPLIER ===" . PHP_EOL . PHP_EOL;

$suppliers = App\Models\Supplier::limit(5)->get();
foreach($suppliers as $s) {
    echo sprintf("%-40s | %-15s | %s", $s->name, $s->phone, $s->email) . PHP_EOL;
}

echo PHP_EOL . "=== SAMPLE DATA CUSTOMER ===" . PHP_EOL . PHP_EOL;

$customers = App\Models\Customer::limit(5)->get();
foreach($customers as $c) {
    $member = $c->is_member ? 'Member' : 'Non-Member';
    echo sprintf(
        "%-30s | %-12s | Points: %4d | Discount: %.1f%%",
        $c->name,
        $member,
        $c->loyalty_points,
        $c->member_discount
    ) . PHP_EOL;
}

echo PHP_EOL . "=== SAMPLE TRANSAKSI PENJUALAN ===" . PHP_EOL . PHP_EOL;

$sales = App\Models\Sale::with('customer')->latest('sale_date')->limit(5)->get();
foreach($sales as $s) {
    echo sprintf(
        "%s | %s | Total: Rp %s | Customer: %s",
        $s->invoice_number,
        $s->sale_date->format('d M Y'),
        number_format($s->total_amount, 0, ',', '.'),
        $s->customer->name ?? 'N/A'
    ) . PHP_EOL;
}

echo PHP_EOL;
