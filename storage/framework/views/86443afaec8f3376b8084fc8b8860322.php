<?php $__env->startSection('title', 'Record Purchase Order'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">New Purchase Order</h1>
            <p class="text-xs text-slate-400 mt-1">Receive stock delivery from supplier and update inventory</p>
        </div>
        <a href="<?php echo e(route('purchases.index')); ?>" class="bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
            Back
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800/80 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <form action="<?php echo e(route('purchases.store')); ?>" method="POST" class="space-y-4">
            <?php echo csrf_field(); ?>

            <!-- Supplier (Required) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Select Supplier *</label>
                <select name="supplier_id" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">-- Choose Supplier --</option>
                    <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($sup->supplier_id); ?>" <?php echo e(old('supplier_id') == $sup->supplier_id ? 'selected' : ''); ?>><?php echo e($sup->supplier_name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Medicine Item (Required) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Select Medicine Item *</label>
                <select name="medicine_id" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">-- Choose Medicine to Restock --</option>
                    <?php $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $med): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($med->medicine_id); ?>" <?php echo e(old('medicine_id') == $med->medicine_id ? 'selected' : ''); ?>><?php echo e($med->medicine_name); ?> (Current Stock: <?php echo e($med->stock_quantity); ?>)</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Quantity (Required) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Restock Quantity *</label>
                <input type="number" min="1" name="quantity" required value="<?php echo e(old('quantity', 1)); ?>" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none font-bold">
            </div>

            <!-- Purchase Date (Required) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Purchase / Receipt Date *</label>
                <input type="date" name="purchase_date" required value="<?php echo e(old('purchase_date', date('Y-m-d'))); ?>" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="<?php echo e(route('purchases.index')); ?>" class="px-5 py-2.5 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-xl text-xs font-bold">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl text-xs shadow-md transition">
                    Save Purchase & Add Stock
                </button>
            </div>
        </form>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\haroo\Desktop\Laravel Project\pharmacy-erp\resources\views/purchases/create.blade.php ENDPATH**/ ?>