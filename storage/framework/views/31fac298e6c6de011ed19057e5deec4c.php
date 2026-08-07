<?php $__env->startSection('title', 'Sales Records'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <!-- Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-cash-register text-emerald-500"></i>
                <span>Sales Ledger & Invoices</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Review historical customer sales receipts, generate invoices, and log transactions</p>
        </div>

        <a href="<?php echo e(route('sales.create')); ?>" class="bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white font-bold px-5 py-3 rounded-2xl text-xs shadow-lg shadow-emerald-500/30 transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-cart-plus"></i>
            <span>Open POS Checkout</span>
        </a>
    </div>

    <!-- Sales Table -->
    <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 text-[11px] font-extrabold uppercase text-slate-400 border-b border-slate-100 dark:border-slate-700/80">
                        <th class="py-4 px-6">Invoice #</th>
                        <th class="py-4 px-6">Medicine</th>
                        <th class="py-4 px-6">Customer</th>
                        <th class="py-4 px-6">Qty</th>
                        <th class="py-4 px-6">Payment</th>
                        <th class="py-4 px-6">Total Amount</th>
                        <th class="py-4 px-6">Sale Date</th>
                        <th class="py-4 px-6 text-right">Invoice</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs font-medium">
                    <?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition">
                            <!-- Invoice # -->
                            <td class="py-4 px-6 font-extrabold text-blue-600 dark:text-blue-400">
                                <?php echo e($sale->invoice_number ?? ('INV-' . $sale->sale_id)); ?>

                            </td>

                            <!-- Medicine -->
                            <td class="py-4 px-6 font-bold text-slate-900 dark:text-white">
                                <?php echo e($sale->medicine->medicine_name ?? 'N/A'); ?>

                            </td>

                            <!-- Customer -->
                            <td class="py-4 px-6 text-slate-600 dark:text-slate-300">
                                <?php echo e($sale->customer->name ?? 'Walk-in Customer'); ?>

                            </td>

                            <!-- Qty -->
                            <td class="py-4 px-6 font-bold text-slate-800 dark:text-slate-200">
                                <?php echo e($sale->quantity); ?>

                            </td>

                            <!-- Payment Method -->
                            <td class="py-4 px-6">
                                <span class="bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-300 px-2.5 py-1 rounded-full text-[11px] font-bold">
                                    <?php echo e($sale->payment_method ?? 'Cash'); ?>

                                </span>
                            </td>

                            <!-- Total Price -->
                            <td class="py-4 px-6 font-black text-emerald-600 dark:text-emerald-400 text-sm">
                                $<?php echo e(number_format($sale->total_price, 2)); ?>

                            </td>

                            <!-- Date -->
                            <td class="py-4 px-6 text-slate-500">
                                <?php echo e($sale->sale_date ? $sale->sale_date->format('M d, Y') : 'N/A'); ?>

                            </td>

                            <!-- Print / Delete -->
                            <td class="py-4 px-6 text-right space-x-2">
                                <a href="<?php echo e(route('sales.invoice', $sale->sale_id)); ?>" class="p-2 bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-100 text-xs inline-block" title="Print Invoice">
                                    <i class="fa-solid fa-print"></i> Receipt
                                </a>
                                <form id="delete-sale-<?php echo e($sale->sale_id); ?>" action="<?php echo e(route('sales.destroy', $sale->sale_id)); ?>" method="POST" class="inline-block">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="button" onclick="confirmDelete('delete-sale-<?php echo e($sale->sale_id); ?>', 'sale record')" class="p-2 bg-rose-50 dark:bg-rose-900/40 text-rose-600 dark:text-rose-400 rounded-lg hover:bg-rose-100 text-xs" title="Delete">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400 font-medium">
                                No sales transactions recorded yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\haroo\Desktop\Laravel Project\pharmacy-erp\resources\views/sales/index.blade.php ENDPATH**/ ?>