<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class TransactionController extends Controller
{
    public function __construct(private readonly TransactionService $transactionService)
    {
    }

    public function index(): View
    {
        $search = request('search');

        $transactions = Transaction::query()
            ->with(['user', 'details.product'])
            ->when($search, function ($query, $search) {
                $query->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhereHas('details.product', fn ($product) => $product->where('product_name', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('transactions.index', compact('transactions', 'search'));
    }

    public function create(): View
    {
        return view('transactions.create', [
            'transaction' => new Transaction([
                'date' => now()->toDateString(),
                'status' => 'sudah',
            ]),
            'products' => Product::query()->orderBy('product_name')->get(),
            'selectedItems' => [],
        ]);
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $transaction = $this->transactionService->create($request->validated(), $request->user()->id);

        return redirect()->route('transactions.show', $transaction)->with('status', 'Transaksi berhasil ditambahkan.');
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load(['user', 'details.product']);

        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction): View
    {
        $transaction->load('details.product');

        return view('transactions.edit', [
            'transaction' => $transaction,
            'products' => Product::query()->orderBy('product_name')->get(),
            'selectedItems' => $transaction->details->map(fn ($detail) => [
                'product_id' => $detail->product_id,
                'quantity' => (float) $detail->quantity,
            ])->all(),
        ]);
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $transaction = $this->transactionService->update($transaction, $request->validated());

        return redirect()->route('transactions.show', $transaction)->with('status', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $this->transactionService->delete($transaction);

        return redirect()->route('transactions.index')->with('status', 'Transaksi berhasil dihapus.');
    }
}
