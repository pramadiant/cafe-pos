<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index()
    {
        abort_unless(
            in_array(auth()->user()->role, ['admin', 'cashier']),
            403
        );

        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('cashier.pos', compact('products'));
    }

    public function checkout(Request $request)
    {
        abort_unless(
            in_array(auth()->user()->role, ['admin', 'cashier']),
            403
        );

        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,qris,debit',
            'amount_paid' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        $sale = DB::transaction(function () use ($validated) {

            $subtotal = 0;
            $details = [];

            foreach ($validated['items'] as $item) {
                $product = Product::where('id', $item['product_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$product || !$product->is_active) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk tidak tersedia.',
                    ]);
                }

                if ($product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi.",
                    ]);
                }

                $price = (float) $product->price;
                $quantity = (int) $item['quantity'];
                $itemSubtotal = $price * $quantity;

                $subtotal += $itemSubtotal;

                $details[] = [
                    'product' => $product,
                    'product_name' => $product->name,
                    'price' => $price,
                    'quantity' => $quantity,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $discount = (float) ($validated['discount'] ?? 0);
            if ($discount > $subtotal) {
                throw ValidationException::withMessages([
                    'discount' => 'Nilai diskon tidak boleh melebihi subtotal belanja.',
                ]);
            }
            $tax = 0;
            $grandTotal = $subtotal - $discount + $tax;

            $amountPaid = (float) $validated['amount_paid'];

            if ($amountPaid < $grandTotal) {
                throw ValidationException::withMessages([
                    'amount_paid' => 'Uang pembayaran kurang.',
                ]);
            }

            $sale = Sale::create([
                'invoice_number' => 'INV-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
                'cashier_id' => auth()->id(),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'grand_total' => $grandTotal,
                'status' => 'completed',
                'transaction_date' => now(),
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($details as $detail) {
                SaleDetail::create([
                    'transaction_id' => $sale->id,
                    'product_id' => $detail['product']->id,
                    'product_name' => $detail['product_name'],
                    'price' => $detail['price'],
                    'quantity' => $detail['quantity'],
                    'subtotal' => $detail['subtotal'],
                ]);

                $detail['product']->decrement(
                    'stock',
                    $detail['quantity']
                );
            }

            Payment::create([
                'transaction_id' => $sale->id,
                'payment_method' => $validated['payment_method'],
                'amount_paid' => $amountPaid,
                'change_amount' => $amountPaid - $grandTotal,
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);

            return $sale;
        });

        return redirect()
            ->route('cashier.pos')
            ->with('success', 'Transaksi berhasil. Nomor invoice: ' . $sale->invoice_number);
    }
}
