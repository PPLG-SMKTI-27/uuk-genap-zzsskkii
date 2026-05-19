<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionService
{
    public function create(array $data, int $userId): Transaction
    {
        return DB::transaction(function () use ($data, $userId) {
            $transaction = Transaction::create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'transaction_no' => $this->generateTransactionNumber(),
                'user_id' => $userId,
                'date' => $data['date'],
                'customer_name' => $data['customer_name'] ?: 'Umum',
                'total_price' => 0,
                'status' => $data['status'],
            ]);

            $total = $this->syncDetails($transaction, $data['items']);

            $transaction->update([
                'total_price' => $total,
            ]);

            return $transaction->load(['details.product', 'user']);
        });
    }

    public function update(Transaction $transaction, array $data): Transaction
    {
        return DB::transaction(function () use ($transaction, $data) {
            $transaction->update([
                'date' => $data['date'],
                'customer_name' => $data['customer_name'] ?: 'Umum',
                'status' => $data['status'],
            ]);

            $total = $this->syncDetails($transaction, $data['items']);

            $transaction->update([
                'total_price' => $total,
            ]);

            return $transaction->load(['details.product', 'user']);
        });
    }

    public function delete(Transaction $transaction): void
    {
        DB::transaction(function () use ($transaction) {
            foreach ($transaction->details as $detail) {
                $detail->product()->increment('stock', $detail->quantity);
            }

            $transaction->details()->delete();
            $transaction->delete();
        });
    }

    protected function syncDetails(Transaction $transaction, array $items): float
    {
        $transaction->loadMissing('details.product');

        foreach ($transaction->details as $detail) {
            $detail->product()->increment('stock', $detail->quantity);
        }

        $transaction->details()->delete();

        $total = 0;

        foreach ($items as $item) {
            $product = Product::query()->findOrFail($item['product_id']);
            $quantity = (float) $item['quantity'];

            if ($product->stock < $quantity) {
                throw ValidationException::withMessages([
                    'items' => "Stok produk {$product->product_name} tidak mencukupi.",
                ]);
            }

            $unitPrice = (float) $product->price;
            $subtotal = $quantity * $unitPrice;

            $transaction->details()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
            ]);

            $product->decrement('stock', $quantity);

            $total += $subtotal;
        }

        return $total;
    }

    protected function generateInvoiceNumber(): string
    {
        $prefix = 'INV-'.now()->format('Ymd');
        $count = Transaction::query()
            ->whereDate('created_at', today())
            ->count() + 1;

        return sprintf('%s-%03d', $prefix, $count);
    }

    protected function generateTransactionNumber(): string
    {
        return 'TRX-'.now()->format('YmdHis').'-'.str_pad((string) random_int(1, 99), 2, '0', STR_PAD_LEFT);
    }
}
