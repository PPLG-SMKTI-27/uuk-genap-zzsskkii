@csrf
@if ($product->exists)
    @method('PUT')
@endif

<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="product_name" :value="'Nama Produk'" />
        <x-text-input id="product_name" name="product_name" class="mt-1 block w-full" :value="old('product_name', $product->product_name)" required />
        <x-input-error :messages="$errors->get('product_name')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="category_id" :value="'Kategori'" />
        <select id="category_id" name="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                    {{ $category->category_name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="price" :value="'Harga'" />
        <x-text-input id="price" name="price" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('price', $product->price)" required />
        <x-input-error :messages="$errors->get('price')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="stock" :value="'Stok'" />
        <x-text-input id="stock" name="stock" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('stock', $product->stock)" required />
        <x-input-error :messages="$errors->get('stock')" class="mt-2" />
    </div>
    <div class="md:col-span-2">
        <x-input-label for="unit" :value="'Satuan'" />
        <x-text-input id="unit" name="unit" class="mt-1 block w-full" :value="old('unit', $product->unit)" required />
        <x-input-error :messages="$errors->get('unit')" class="mt-2" />
    </div>
</div>

<div class="mt-6 flex justify-end gap-3">
    <a href="{{ route('products.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
    <button class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white">Simpan</button>
</div>
