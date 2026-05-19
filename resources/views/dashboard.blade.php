<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Dashboard POS
                </h2>
                <p class="text-sm text-gray-500">
                    Ringkasan aktivitas toko dan transaksi terbaru.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                <div class="rounded-lg bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">User</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $stats['users'] }}</p>
                </div>
                <div class="rounded-lg bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">Kategori</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $stats['categories'] }}</p>
                </div>
                <div class="rounded-lg bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">Produk</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $stats['products'] }}</p>
                </div>
                <div class="rounded-lg bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">Transaksi</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $stats['transactions'] }}</p>
                </div>
                <div class="rounded-lg bg-white p-5 shadow">
                    <p class="text-sm text-gray-500">Pendapatan</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-lg bg-white shadow">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h3 class="font-semibold text-gray-900">Produk Stok Rendah</h3>
                    </div>
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="text-left text-gray-500">
                                    <tr>
                                        <th class="pb-3">Produk</th>
                                        <th class="pb-3">Kategori</th>
                                        <th class="pb-3">Stok</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700">
                                    @forelse ($lowStockProducts as $product)
                                        <tr class="border-t border-gray-100">
                                            <td class="py-3">{{ $product->product_name }}</td>
                                            <td class="py-3">{{ $product->category?->category_name }}</td>
                                            <td class="py-3">{{ rtrim(rtrim(number_format($product->stock, 2, '.', ''), '0'), '.') }} {{ $product->unit }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-3 text-center text-gray-500">Belum ada data produk.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white shadow">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h3 class="font-semibold text-gray-900">Transaksi Terbaru</h3>
                    </div>
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="text-left text-gray-500">
                                    <tr>
                                        <th class="pb-3">Invoice</th>
                                        <th class="pb-3">Pelanggan</th>
                                        <th class="pb-3">Kasir</th>
                                        <th class="pb-3">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700">
                                    @forelse ($recentTransactions as $transaction)
                                        <tr class="border-t border-gray-100">
                                            <td class="py-3">{{ $transaction->invoice_number ?? '-' }}</td>
                                            <td class="py-3">{{ $transaction->customer_name }}</td>
                                            <td class="py-3">{{ $transaction->user?->name ?? '-' }}</td>
                                            <td class="py-3">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-3 text-center text-gray-500">Belum ada transaksi.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
