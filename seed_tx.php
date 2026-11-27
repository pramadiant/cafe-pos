<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;

if (Sale::count() == 0) {
    $admin = User::first();
    $p1 = Product::find(1); // Espresso
    $p2 = Product::find(2); // Latte

    // Tx 1: Cash
    $s1 = Sale::create([
        'invoice_number' => 'INV-' . date('Ymd') . '-0001',
        'cashier_id' => $admin->id,
        'subtotal' => 43000,
        'discount' => 0,
        'tax' => 0,
        'grand_total' => 43000,
        'status' => 'completed',
        'transaction_date' => now()->subHours(3),
    ]);
    SaleDetail::create([
        'transaction_id' => $s1->id,
        'product_id' => $p1->id,
        'product_name' => $p1->name,
        'price' => $p1->price,
        'quantity' => 1,
        'subtotal' => $p1->price,
    ]);
    SaleDetail::create([
        'transaction_id' => $s1->id,
        'product_id' => $p2->id,
        'product_name' => $p2->name,
        'price' => $p2->price,
        'quantity' => 1,
        'subtotal' => $p2->price,
    ]);
    Payment::create([
        'transaction_id' => $s1->id,
        'payment_method' => 'cash',
        'amount_paid' => 50000,
        'change_amount' => 7000,
        'payment_status' => 'paid',
        'paid_at' => now()->subHours(3),
    ]);

    // Tx 2: QRIS
    $s2 = Sale::create([
        'invoice_number' => 'INV-' . date('Ymd') . '-0002',
        'cashier_id' => $admin->id,
        'subtotal' => 50000,
        'discount' => 0,
        'tax' => 0,
        'grand_total' => 50000,
        'status' => 'completed',
        'transaction_date' => now()->subHours(1),
    ]);
    SaleDetail::create([
        'transaction_id' => $s2->id,
        'product_id' => $p2->id,
        'product_name' => $p2->name,
        'price' => $p2->price,
        'quantity' => 2,
        'subtotal' => 50000,
    ]);
    Payment::create([
        'transaction_id' => $s2->id,
        'payment_method' => 'qris',
        'amount_paid' => 50000,
        'change_amount' => 0,
        'payment_status' => 'paid',
        'paid_at' => now()->subHours(1),
    ]);

    echo "Seeded 2 realistic transactions!\n";
} else {
    echo "Transactions already exist.\n";
}
