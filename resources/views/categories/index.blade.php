<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Kategori</h2>
                <p class="text-sm text-gray-500">Data kategori dari seeder tugas POS.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white shadow">
                <div class="border-b border-gray-100 px-6 py-4">
                    <form method="GET" class="flex gap-3">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari kategori..." class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <button class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white">Cari</button>
                    </form>
                </div>
                <div class="overflow-x-auto p-6">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-500">
                            <tr>
                                <th class="pb-3">Nama Kategori</th>
                                <th class="pb-3">Deskripsi</th>
                                <th class="pb-3">Jumlah Produk</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            @forelse ($categories as $category)
                                <tr class="border-t border-gray-100">
                                    <td class="py-3 font-medium">{{ $category->category_name }}</td>
                                    <td class="py-3">{{ $category->description }}</td>
                                    <td class="py-3">{{ $category->products_count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-4 text-center text-gray-500">Kategori belum tersedia.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 pb-6">
                    {{ $categories->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
