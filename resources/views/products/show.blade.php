<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Detail Produk</h2>
            <a href="{{ route('products.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Kembali</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="rounded-lg bg-white p-6 shadow">
                <dl class="grid gap-4 md:grid-cols-2">
                    <div><dt class="text-sm text-gray-500">Nama Produk</dt><dd class="mt-1 font-medium">{{ $product->product_name }}</dd></div>
                    <div><dt class="text-sm text-gray-500">Kategori</dt><dd class="mt-1 font-medium">{{ $product->category?->category_name }}</dd></div>
                    <div><dt class="text-sm text-gray-500">Harga</dt><dd class="mt-1 font-medium">Rp {{ number_format($product->price, 0, ',', '.') }}</dd></div>
                    <div><dt class="text-sm text-gray-500">Stok</dt><dd class="mt-1 font-medium">{{ rtrim(rtrim(number_format($product->stock, 2, '.', ''), '0'), '.') }} {{ $product->unit }}</dd></div>
                </dl>
            </div>

            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="font-semibold text-gray-900">Riwayat Penjualan</h3>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-500">
                            <tr>
                                <th class="pb-3">Invoice</th>
                                <th class="pb-3">Qty</th>
                                <th class="pb-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($product->transactionDetails as $detail)
                                <tr class="border-t border-gray-100">
                                    <td class="py-3">{{ $detail->transaction?->invoice_number }}</td>
                                    <td class="py-3">{{ rtrim(rtrim(number_format($detail->quantity, 2, '.', ''), '0'), '.') }}</td>
                                    <td class="py-3">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-4 text-center text-gray-500">Belum ada riwayat penjualan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
