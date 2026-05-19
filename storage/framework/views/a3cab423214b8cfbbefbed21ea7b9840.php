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
                <h2 class="text-xl font-semibold leading-tight text-gray-800">Detail Transaksi</h2>
                <p class="text-sm text-gray-500"><?php echo e($transaction->invoice_number); ?></p>
            </div>
            <a href="<?php echo e(route('transactions.index')); ?>" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Kembali</a>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="rounded-lg bg-white p-6 shadow">
                <dl class="grid gap-4 md:grid-cols-4">
                    <div><dt class="text-sm text-gray-500">Tanggal</dt><dd class="mt-1 font-medium"><?php echo e($transaction->date?->format('d-m-Y')); ?></dd></div>
                    <div><dt class="text-sm text-gray-500">Pelanggan</dt><dd class="mt-1 font-medium"><?php echo e($transaction->customer_name); ?></dd></div>
                    <div><dt class="text-sm text-gray-500">Kasir</dt><dd class="mt-1 font-medium"><?php echo e($transaction->user?->name ?? '-'); ?></dd></div>
                    <div><dt class="text-sm text-gray-500">Status</dt><dd class="mt-1 font-medium uppercase"><?php echo e($transaction->status); ?></dd></div>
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
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $transaction->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="border-t border-gray-100">
                                    <td class="py-3"><?php echo e($detail->product?->product_name); ?></td>
                                    <td class="py-3"><?php echo e(rtrim(rtrim(number_format($detail->quantity, 2, '.', ''), '0'), '.')); ?> <?php echo e($detail->product?->unit); ?></td>
                                    <td class="py-3">Rp <?php echo e(number_format($detail->unit_price, 0, ',', '.')); ?></td>
                                    <td class="py-3">Rp <?php echo e(number_format($detail->subtotal, 0, ',', '.')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-gray-200">
                                <th colspan="3" class="py-4 text-right">Total</th>
                                <th class="py-4">Rp <?php echo e(number_format($transaction->total_price, 0, ',', '.')); ?></th>
                            </tr>
                        </tfoot>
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
<?php /**PATH /Users/zaskiarahmaadiya/coba coca/uuk/resources/views/transactions/show.blade.php ENDPATH**/ ?>