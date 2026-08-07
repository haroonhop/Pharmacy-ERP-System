<?php $__env->startSection('title', 'Suppliers Directory'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <!-- Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-building-user text-blue-500"></i>
                <span>Suppliers Directory</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Manage pharmaceutical distributors, contact details, and procurement history</p>
        </div>

        <a href="<?php echo e(route('suppliers.create')); ?>" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white font-bold px-5 py-3 rounded-2xl text-xs shadow-lg shadow-blue-600/30 transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>Add New Supplier</span>
        </a>
    </div>

    <!-- Suppliers Table -->
    <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 text-[11px] font-extrabold uppercase text-slate-400 border-b border-slate-100 dark:border-slate-700/80">
                        <th class="py-4 px-6">Supplier ID</th>
                        <th class="py-4 px-6">Supplier Name</th>
                        <th class="py-4 px-6">Contact Number</th>
                        <th class="py-4 px-6">Email</th>
                        <th class="py-4 px-6">Medicines Supplied</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs font-medium">
                    <?php $__empty_1 = true; $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supplier): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition">
                            <td class="py-4 px-6 font-extrabold text-slate-900 dark:text-white">
                                #SUP-<?php echo e($supplier->supplier_id); ?>

                            </td>
                            <td class="py-4 px-6 font-bold text-blue-600 dark:text-blue-400">
                                <?php echo e($supplier->supplier_name); ?>

                            </td>
                            <td class="py-4 px-6 text-slate-600 dark:text-slate-300 font-semibold">
                                <i class="fa-solid fa-phone text-slate-400 mr-1"></i> <?php echo e($supplier->contact_number); ?>

                            </td>
                            <td class="py-4 px-6 text-slate-500">
                                <?php echo e($supplier->email ?? 'N/A'); ?>

                            </td>
                            <td class="py-4 px-6">
                                <span class="bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 px-2.5 py-1 rounded-full text-[11px] font-bold">
                                    <?php echo e($supplier->medicines_count); ?> Items
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <a href="<?php echo e(route('suppliers.edit', $supplier->supplier_id)); ?>" class="p-2 bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-100 text-xs inline-block" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form id="delete-sup-<?php echo e($supplier->supplier_id); ?>" action="<?php echo e(route('suppliers.destroy', $supplier->supplier_id)); ?>" method="POST" class="inline-block">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="button" onclick="confirmDelete('delete-sup-<?php echo e($supplier->supplier_id); ?>', 'supplier')" class="p-2 bg-rose-50 dark:bg-rose-900/40 text-rose-600 dark:text-rose-400 rounded-lg hover:bg-rose-100 text-xs" title="Delete">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400 font-medium">
                                No suppliers registered yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\haroo\Desktop\Laravel Project\pharmacy-erp\resources\views/suppliers/index.blade.php ENDPATH**/ ?>