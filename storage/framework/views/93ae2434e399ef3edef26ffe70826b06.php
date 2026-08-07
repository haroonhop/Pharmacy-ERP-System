<?php $__env->startSection('title', 'Reports & Intelligence'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">

    <!-- Header Card -->
    <div class="bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
            <i class="fa-solid fa-file-invoice-dollar text-blue-500"></i>
            <span>Reports & Executive Intelligence</span>
        </h1>
        <p class="text-xs text-slate-400 mt-1">Audit sales performance, inventory turnover, stock valuation, and expiry risks</p>
    </div>

    <!-- Quick Report Navigation Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Sales Report Card -->
        <a href="<?php echo e(route('reports.sales')); ?>" class="bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition group">
            <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-500 flex items-center justify-center text-xl group-hover:scale-110 transition mb-4">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <h3 class="text-base font-extrabold text-slate-900 dark:text-white group-hover:text-blue-500 transition">Sales & Revenue Report</h3>
            <p class="text-xs text-slate-400 mt-1">Analyze revenue metrics, date range filters, and item sales breakdown.</p>
            <div class="mt-4 flex items-center gap-2 text-xs text-blue-600 font-bold">
                <span>Generate Sales Audit</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </div>
        </a>

        <!-- Stock Inventory Report Card -->
        <a href="<?php echo e(route('reports.stock')); ?>" class="bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition group">
            <div class="w-12 h-12 rounded-2xl bg-blue-500/10 text-blue-500 flex items-center justify-center text-xl group-hover:scale-110 transition mb-4">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <h3 class="text-base font-extrabold text-slate-900 dark:text-white group-hover:text-blue-500 transition">Inventory & Stock Audit</h3>
            <p class="text-xs text-slate-400 mt-1">Track medicine stock quantities, reorder thresholds, and low stock warnings.</p>
            <div class="mt-4 flex items-center gap-2 text-xs text-blue-600 font-bold">
                <span>View Inventory Status</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </div>
        </a>

        <!-- Expired Medicines Report Card -->
        <a href="<?php echo e(route('reports.expired')); ?>" class="bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition group">
            <div class="w-12 h-12 rounded-2xl bg-rose-500/10 text-rose-500 flex items-center justify-center text-xl group-hover:scale-110 transition mb-4">
                <i class="fa-solid fa-calendar-xmark"></i>
            </div>
            <h3 class="text-base font-extrabold text-slate-900 dark:text-white group-hover:text-blue-500 transition">Expiry Risk Report</h3>
            <p class="text-xs text-slate-400 mt-1">Audit expired drugs and near-expiry items within the next 30 days.</p>
            <div class="mt-4 flex items-center gap-2 text-xs text-rose-600 font-bold">
                <span>Audit Expiry Risks</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </div>
        </a>

    </div>

    <!-- Summary Telemetry Grid -->
    <div class="bg-white dark:bg-slate-800/80 rounded-3xl p-6 border border-slate-100 dark:border-slate-800 shadow-sm space-y-4">
        <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Quick Metrics Summary</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 text-center">
            <div class="p-4 bg-slate-50 dark:bg-slate-900 rounded-2xl">
                <div class="text-[10px] font-bold text-slate-400 uppercase">Total Items</div>
                <div class="text-xl font-black text-slate-900 dark:text-white mt-1"><?php echo e($stats['total_medicines'] ?? 0); ?></div>
            </div>
            <div class="p-4 bg-amber-500/10 rounded-2xl">
                <div class="text-[10px] font-bold text-amber-600 dark:text-amber-400 uppercase">Low Stock</div>
                <div class="text-xl font-black text-amber-600 dark:text-amber-400 mt-1"><?php echo e($stats['low_stock'] ?? 0); ?></div>
            </div>
            <div class="p-4 bg-rose-500/10 rounded-2xl">
                <div class="text-[10px] font-bold text-rose-600 dark:text-rose-400 uppercase">Expired</div>
                <div class="text-xl font-black text-rose-600 dark:text-rose-400 mt-1"><?php echo e($stats['expired'] ?? 0); ?></div>
            </div>
            <div class="p-4 bg-emerald-500/10 rounded-2xl">
                <div class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400 uppercase">Today Sales</div>
                <div class="text-xl font-black text-emerald-600 dark:text-emerald-400 mt-1">$<?php echo e(number_format($stats['today_sales'] ?? 0, 2)); ?></div>
            </div>
            <div class="p-4 bg-blue-500/10 rounded-2xl">
                <div class="text-[10px] font-bold text-blue-600 dark:text-blue-400 uppercase">Month Sales</div>
                <div class="text-xl font-black text-blue-600 dark:text-blue-400 mt-1">$<?php echo e(number_format($stats['month_sales'] ?? 0, 2)); ?></div>
            </div>
            <div class="p-4 bg-indigo-500/10 rounded-2xl">
                <div class="text-[10px] font-bold text-indigo-600 dark:text-indigo-400 uppercase">Month Purchases</div>
                <div class="text-xl font-black text-indigo-600 dark:text-indigo-400 mt-1"><?php echo e($stats['month_purchases'] ?? 0); ?></div>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\haroo\Desktop\Laravel Project\pharmacy-erp\resources\views/reports/index.blade.php ENDPATH**/ ?>