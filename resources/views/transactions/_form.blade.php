@php
    $oldItems = old('items', $selectedItems);
    $oldItems = count($oldItems) ? array_values($oldItems) : [['product_id' => '', 'quantity' => 1]];
    $productOptions = $products->map(fn ($product) => [
        'id' => $product->id,
        'name' => $product->product_name,
        'price' => (float) $product->price,
        'stock' => (float) $product->stock,
        'unit' => $product->unit,
    ])->values();
@endphp

@csrf
@if ($transaction->exists)
    @method('PUT')
@endif

<div class="grid gap-6 md:grid-cols-3">
    <div>
        <x-input-label for="date" :value="'Tanggal'" />
        <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" :value="old('date', optional($transaction->date)->format('Y-m-d') ?? $transaction->date)" required />
        <x-input-error :messages="$errors->get('date')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="customer_name" :value="'Nama Pelanggan'" />
        <x-text-input id="customer_name" name="customer_name" class="mt-1 block w-full" :value="old('customer_name', $transaction->customer_name)" />
        <x-input-error :messages="$errors->get('customer_name')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="status" :value="'Status'" />
        <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
            <option value="sudah" @selected(old('status', $transaction->status) === 'sudah')>Sudah</option>
            <option value="belum" @selected(old('status', $transaction->status) === 'belum')>Belum</option>
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>
</div>

<div class="mt-6" x-data="transactionForm({ items: {{ Illuminate\Support\Js::from($oldItems) }}, products: {{ Illuminate\Support\Js::from($productOptions) }} })">
    <div class="mb-3 flex items-center justify-between">
        <div>
            <h3 class="font-semibold text-gray-900">Item Transaksi</h3>
            <x-input-error :messages="$errors->get('items')" class="mt-1" />
        </div>
        <button type="button" @click="addItem()" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700">
            Tambah Item
        </button>
    </div>

    <template x-for="(item, index) in items" :key="index">
        <div class="mb-4 grid gap-4 rounded-lg border border-gray-200 p-4 md:grid-cols-12">
            <div class="md:col-span-6">
                <label class="text-sm font-medium text-gray-700">Produk</label>
                <select class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" :name="`items[${index}][product_id]`" x-model="item.product_id">
                    <option value="">Pilih produk</option>
                    <template x-for="product in products" :key="product.id">
                        <option :value="String(product.id)" x-text="`${product.name} | stok: ${trimNumber(product.stock)} ${product.unit} | Rp ${rupiah(product.price)}`"></option>
                    </template>
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="text-sm font-medium text-gray-700">Qty</label>
                <input type="number" min="0.01" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" :name="`items[${index}][quantity]`" x-model="item.quantity">
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-medium text-gray-700">Subtotal</label>
                <div class="mt-1 rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-700" x-text="`Rp ${rupiah(subtotal(item))}`"></div>
            </div>
            <div class="flex items-end md:col-span-1">
                <button type="button" @click="removeItem(index)" class="w-full rounded-md border border-red-200 px-3 py-2 text-sm font-medium text-red-600">
                    Hapus
                </button>
            </div>
        </div>
    </template>

    <div class="rounded-lg bg-gray-50 px-4 py-3 text-right text-sm font-semibold text-gray-700">
        Total: <span x-text="`Rp ${rupiah(grandTotal())}`"></span>
    </div>
</div>

<div class="mt-6 flex justify-end gap-3">
    <a href="{{ route('transactions.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Batal</a>
    <button class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white">Simpan</button>
</div>

<script>
    function transactionForm({ items, products }) {
        return {
            items,
            products,
            addItem() {
                this.items.push({ product_id: '', quantity: 1 });
            },
            removeItem(index) {
                if (this.items.length === 1) {
                    this.items = [{ product_id: '', quantity: 1 }];
                    return;
                }

                this.items.splice(index, 1);
            },
            findProduct(productId) {
                return this.products.find((product) => String(product.id) === String(productId));
            },
            subtotal(item) {
                const product = this.findProduct(item.product_id);
                const quantity = parseFloat(item.quantity || 0);

                return product ? product.price * quantity : 0;
            },
            grandTotal() {
                return this.items.reduce((total, item) => total + this.subtotal(item), 0);
            },
            rupiah(value) {
                return Number(value || 0).toLocaleString('id-ID');
            },
            trimNumber(value) {
                return Number(value || 0).toLocaleString('id-ID', { maximumFractionDigits: 2 });
            },
        };
    }
</script>
