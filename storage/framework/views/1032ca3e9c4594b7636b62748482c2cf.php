<?php $__env->startSection('title', 'Medicines Inventory'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <!-- Header & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-pills text-blue-500"></i>
                <span>Medicines Inventory</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Manage pharmaceutical stock, barcode tags, pricing, and reorder levels</p>
        </div>

        <a href="<?php echo e(route('medicines.create')); ?>" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white font-bold px-5 py-3 rounded-2xl text-xs shadow-lg shadow-blue-600/30 transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>Add New Medicine</span>
        </a>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white dark:bg-slate-800/80 p-5 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <form action="<?php echo e(route('medicines.index')); ?>" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <!-- Search Keyword -->
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input 
                    type="text" 
                    name="search" 
                    value="<?php echo e(request('search')); ?>" 
                    placeholder="Search name, barcode, generic..." 
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 outline-none"
                >
            </div>

            <!-- Category Filter -->
            <div>
                <select name="category_id" class="w-full py-2.5 px-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">All Categories</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->category_id); ?>" <?php echo e(request('category_id') == $cat->category_id ? 'selected' : ''); ?>>
                            <?php echo e($cat->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <select name="status" class="w-full py-2.5 px-3 bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">All Inventory Status</option>
                    <option value="low_stock" <?php echo e(request('status') == 'low_stock' ? 'selected' : ''); ?>>Low Stock Alerts</option>
                    <option value="expired" <?php echo e(request('status') == 'expired' ? 'selected' : ''); ?>>Expired Medicines</option>
                </select>
            </div>

            <!-- Submit Filter Button -->
            <div class="flex items-center gap-2">
                <button type="submit" class="w-full bg-slate-900 dark:bg-slate-700 text-white font-bold py-2.5 rounded-xl text-xs hover:bg-slate-800 transition">
                    Apply Filter
                </button>
                <a href="<?php echo e(route('medicines.index')); ?>" class="px-3 py-2.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Medicines Data Table -->
    <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="medicinesTable">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 text-[11px] font-extrabold uppercase text-slate-400 border-b border-slate-100 dark:border-slate-700/80">
                        <th class="py-4 px-6">ID & Barcode</th>
                        <th class="py-4 px-6">Medicine Name</th>
                        <th class="py-4 px-6">Category</th>
                        <th class="py-4 px-6">Supplier</th>
                        <th class="py-4 px-6">Price</th>
                        <th class="py-4 px-6">Stock Qty</th>
                        <th class="py-4 px-6">Expiry Date</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs font-medium">
                    <?php $__empty_1 = true; $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $med): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition">
                            <!-- ID & Barcode -->
                            <td class="py-4 px-6">
                                <div class="font-extrabold text-slate-900 dark:text-white">#MED-<?php echo e($med->medicine_id); ?></div>
                                <?php if($med->barcode): ?>
                                    <div class="inline-flex items-center gap-1 bg-slate-100 dark:bg-slate-900 text-slate-500 text-[10px] px-2 py-0.5 rounded font-mono mt-1">
                                        <i class="fa-solid fa-barcode text-xs"></i>
                                        <span><?php echo e($med->barcode); ?></span>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <!-- Medicine Name -->
                            <td class="py-4 px-6">
                                <a href="<?php echo e(route('medicines.show', $med->medicine_id)); ?>" class="font-bold text-blue-600 dark:text-blue-400 hover:underline">
                                    <?php echo e($med->medicine_name); ?>

                                </a>
                                <?php if($med->generic_name): ?>
                                    <div class="text-[11px] text-slate-400 italic"><?php echo e($med->generic_name); ?></div>
                                <?php endif; ?>
                            </td>

                            <!-- Category -->
                            <td class="py-4 px-6">
                                <?php if($med->category): ?>
                                    <span class="bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 px-2.5 py-1 rounded-full text-[11px] font-bold">
                                        <?php echo e($med->category->name); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="text-slate-400">Uncategorized</span>
                                <?php endif; ?>
                            </td>

                            <!-- Supplier -->
                            <td class="py-4 px-6 text-slate-600 dark:text-slate-300 font-semibold">
                                <?php echo e($med->supplier->supplier_name ?? 'N/A'); ?>

                            </td>

                            <!-- Price -->
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-900 dark:text-white">$<?php echo e(number_format($med->price, 2)); ?></div>
                                <?php if($med->purchase_price): ?>
                                    <div class="text-[10px] text-slate-400">Buy: $<?php echo e(number_format($med->purchase_price, 2)); ?></div>
                                <?php endif; ?>
                            </td>

                            <!-- Stock Quantity -->
                            <td class="py-4 px-6">
                                <?php if($med->isLowStock()): ?>
                                    <span class="inline-flex items-center gap-1 bg-amber-500/10 text-amber-600 dark:text-amber-400 font-bold px-2.5 py-1 rounded-full text-[11px]">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                        <span><?php echo e($med->stock_quantity); ?> (Low Stock)</span>
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-bold px-2.5 py-1 rounded-full text-[11px]">
                                        <span><?php echo e($med->stock_quantity); ?> in stock</span>
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- Expiry Date -->
                            <td class="py-4 px-6">
                                <?php if($med->isExpired()): ?>
                                    <span class="inline-flex items-center gap-1 bg-rose-500/10 text-rose-600 dark:text-rose-400 font-bold px-2.5 py-1 rounded-full text-[11px]">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                        <span>Expired (<?php echo e($med->expiry_date->format('Y-m-d')); ?>)</span>
                                    </span>
                                <?php elseif($med->isNearExpiry(30)): ?>
                                    <span class="inline-flex items-center gap-1 bg-amber-500/10 text-amber-600 font-bold px-2.5 py-1 rounded-full text-[11px]">
                                        <i class="fa-solid fa-clock"></i>
                                        <span>Expiring Soon (<?php echo e($med->expiry_date->format('Y-m-d')); ?>)</span>
                                    </span>
                                <?php else: ?>
                                    <span class="text-slate-600 dark:text-slate-300 font-semibold">
                                        <?php echo e($med->expiry_date->format('Y-m-d')); ?>

                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-6 text-right space-x-2">
                                <a href="<?php echo e(route('medicines.show', $med->medicine_id)); ?>" class="p-2 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-200 rounded-lg hover:bg-blue-50 text-xs inline-block" title="View details">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="<?php echo e(route('medicines.edit', $med->medicine_id)); ?>" class="p-2 bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-100 text-xs inline-block" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form id="delete-med-<?php echo e($med->medicine_id); ?>" action="<?php echo e(route('medicines.destroy', $med->medicine_id)); ?>" method="POST" class="inline-block">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="button" onclick="confirmDelete('delete-med-<?php echo e($med->medicine_id); ?>', 'medicine')" class="p-2 bg-rose-50 dark:bg-rose-900/40 text-rose-600 dark:text-rose-400 rounded-lg hover:bg-rose-100 text-xs" title="Delete">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-400 font-medium">
                                No medicines found matching your criteria.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\haroo\Desktop\Laravel Project\pharmacy-erp\resources\views/medicines/index.blade.php ENDPATH**/ ?>