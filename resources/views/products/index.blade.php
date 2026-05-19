<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Produk</h2>
                <p class="text-sm text-gray-500">Kelola produk toko dan pencarian stok.</p>
            </div>
            <a href="{{ route('products.create') }}" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">
                Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white shadow">
                <div class="border-b border-gray-100 px-6 py-4">
                    @if (session('status'))
                        <p class="mb-3 text-sm text-green-600">{{ session('status') }}</p>
                    @endif
                    <form method="GET" class="flex gap-3">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari produk, kategori, atau satuan..." class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <button class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white">Cari</button>
                    </form>
                </div>
                <div class="overflow-x-auto p-6">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-500">
                            <tr>
                                <th class="pb-3">Produk</th>
                                <th class="pb-3">Kategori</th>
                                <th class="pb-3">Harga</th>
                                <th class="pb-3">Stok</th>
                                <th class="pb-3">Satuan</th>
                                <th class="pb-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            @forelse ($products as $product)
                                <tr class="border-t border-gray-100">
                                    <td class="py-3 font-medium">{{ $product->product_name }}</td>
                                    <td class="py-3">{{ $product->category?->category_name }}</td>
                                    <td class="py-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td class="py-3">{{ rtrim(rtrim(number_format($product->stock, 2, '.', ''), '0'), '.') }}</td>
                                    <td class="py-3">{{ $product->unit }}</td>
                                    <td class="py-3">
                                        <div class="flex justify-end gap-3">
                                            <a href="{{ route('products.show', $product) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Detail</a>
                                            <a href="{{ route('products.edit', $product) }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">Edit</a>
                                            <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-sm font-medium text-red-600 hover:text-red-500">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-center text-gray-500">Belum ada produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 pb-6">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
