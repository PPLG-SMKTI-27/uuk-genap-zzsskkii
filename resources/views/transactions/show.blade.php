<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Detail Transaksi</h2>
                <p class="text-sm text-gray-500">{{ $transaction->invoice_number }}</p>
            </div>
            <a href="{{ route('transactions.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Kembali</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="rounded-lg bg-white p-6 shadow">
                <dl class="grid gap-4 md:grid-cols-4">
                    <div><dt class="text-sm text-gray-500">Tanggal</dt><dd class="mt-1 font-medium">{{ $transaction->date?->format('d-m-Y') }}</dd></div>
                    <div><dt class="text-sm text-gray-500">Pelanggan</dt><dd class="mt-1 font-medium">{{ $transaction->customer_name }}</dd></div>
                    <div><dt class="text-sm text-gray-500">Kasir</dt><dd class="mt-1 font-medium">{{ $transaction->user?->name ?? '-' }}</dd></div>
                    <div><dt class="text-sm text-gray-500">Status</dt><dd class="mt-1 font-medium uppercase">{{ $transaction->status }}</dd></div>
                </dl>
            </div>

            <div class="rounded-lg bg-white p-6 shadow">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-500">
                            <tr>
                                <th class="pb-3">Produk</th>
                                <th class="pb-3">Qty</th>
                                <th class="pb-3">Harga</th>
                                <th class="pb-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaction->details as $detail)
                                <tr class="border-t border-gray-100">
                                    <td class="py-3">{{ $detail->product?->product_name }}</td>
                                    <td class="py-3">{{ rtrim(rtrim(number_format($detail->quantity, 2, '.', ''), '0'), '.') }} {{ $detail->product?->unit }}</td>
                                    <td class="py-3">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                                    <td class="py-3">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-gray-200">
                                <th colspan="3" class="py-4 text-right">Total</th>
                                <th class="py-4">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
