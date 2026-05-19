<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Detail Produk</h2>
            <a href="<?php echo e(route('products.index')); ?>" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Kembali</a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <dl class="grid gap-4 md:grid-cols-2">
                    <div><dt class="text-sm text-gray-500">Nama Produk</dt><dd class="mt-1 font-medium"><?php echo e($product->product_name); ?></dd></div>
                    <div><dt class="text-sm text-gray-500">Kategori</dt><dd class="mt-1 font-medium"><?php echo e($product->category?->category_name); ?></dd></div>
                    <div><dt class="text-sm text-gray-500">Harga</dt><dd class="mt-1 font-medium">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></dd></div>
                    <div><dt class="text-sm text-gray-500">Stok</dt><dd class="mt-1 font-medium"><?php echo e(rtrim(rtrim(number_format($product->stock, 2, '.', ''), '0'), '.')); ?> <?php echo e($product->unit); ?></dd></div>
                </dl>
            </div>

            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h3 class="font-semibold text-gray-900 dark:text-white">Riwayat Penjualan</h3>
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $product->transactionDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="border-t border-gray-100">
                                    <td class="py-3"><?php echo e($detail->transaction?->invoice_number); ?></td>
                                    <td class="py-3"><?php echo e(rtrim(rtrim(number_format($detail->quantity, 2, '.', ''), '0'), '.')); ?></td>
                                    <td class="py-3">Rp <?php echo e(number_format($detail->subtotal, 0, ',', '.')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="3" class="py-4 text-center text-gray-500">Belum ada riwayat penjualan.</td></tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH /Users/zaskiarahmaadiya/coba coca/uuk/resources/views/products/show.blade.php ENDPATH**/ ?>