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
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Transaksi</h2>
                <p class="text-sm text-gray-500">Kelola transaksi penjualan dan pencarian data.</p>
            </div>
            <a href="<?php echo e(route('transactions.create')); ?>" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">
                Tambah Transaksi
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white shadow">
                <div class="border-b border-gray-100 px-6 py-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('status')): ?>
                        <p class="mb-3 text-sm text-green-600"><?php echo e(session('status')); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <form method="GET" class="flex gap-3">
                        <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Cari invoice, pelanggan, atau produk..." class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <button class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white">Cari</button>
                    </form>
                </div>
                <div class="overflow-x-auto p-6">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-gray-500">
                            <tr>
                                <th class="pb-3">Invoice</th>
                                <th class="pb-3">Tanggal</th>
                                <th class="pb-3">Pelanggan</th>
                                <th class="pb-3">Kasir</th>
                                <th class="pb-3">Status</th>
                                <th class="pb-3">Total</th>
                                <th class="pb-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="border-t border-gray-100">
                                    <td class="py-3 font-medium"><?php echo e($transaction->invoice_number); ?></td>
                                    <td class="py-3"><?php echo e($transaction->date?->format('d-m-Y')); ?></td>
                                    <td class="py-3"><?php echo e($transaction->customer_name); ?></td>
                                    <td class="py-3"><?php echo e($transaction->user?->name ?? '-'); ?></td>
                                    <td class="py-3 uppercase"><?php echo e($transaction->status); ?></td>
                                    <td class="py-3">Rp <?php echo e(number_format($transaction->total_price, 0, ',', '.')); ?></td>
                                    <td class="py-3">
                                        <div class="flex justify-end gap-3">
                                            <a href="<?php echo e(route('transactions.show', $transaction)); ?>" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Detail</a>
                                            <a href="<?php echo e(route('transactions.edit', $transaction)); ?>" class="text-sm font-medium text-gray-700 hover:text-gray-900">Edit</a>
                                            <form method="POST" action="<?php echo e(route('transactions.destroy', $transaction)); ?>" onsubmit="return confirm('Hapus transaksi ini? Stok akan dikembalikan.')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button class="text-sm font-medium text-red-600 hover:text-red-500">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="7" class="py-4 text-center text-gray-500">Belum ada transaksi.</td></tr>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="px-6 pb-6">
                    <?php echo e($transactions->links()); ?>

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
<?php /**PATH /Users/zaskiarahmaadiya/coba coca/uuk/resources/views/transactions/index.blade.php ENDPATH**/ ?>