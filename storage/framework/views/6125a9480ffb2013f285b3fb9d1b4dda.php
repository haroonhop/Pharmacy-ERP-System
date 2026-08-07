<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?php echo e($sale->invoice_number ?? ('#INV-' . $sale->sale_id)); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; p-0: 0 !important; }
            .print-card { shadow: none !important; border: none !important; }
        }
    </style>
</head>
<body class="bg-slate-100 min-h-screen p-4 sm:p-8 flex flex-col items-center justify-center">

    <!-- Action Bar (Hidden when printing) -->
    <div class="w-full max-w-2xl mb-6 flex items-center justify-between no-print">
        <a href="<?php echo e(route('sales.index')); ?>" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-slate-900 bg-white px-4 py-2.5 rounded-xl shadow-sm border border-slate-200">
            <i class="fa-solid fa-arrow-left"></i> Back to Sales
        </a>

        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="inline-flex items-center gap-2 text-xs font-extrabold text-white bg-blue-600 hover:bg-blue-700 px-5 py-2.5 rounded-xl shadow-md transition">
                <i class="fa-solid fa-print"></i> Print Invoice / Receipt
            </button>
        </div>
    </div>

    <!-- Printable Invoice Container Card -->
    <div class="w-full max-w-2xl bg-white rounded-3xl border border-slate-200 shadow-2xl p-8 sm:p-10 print-card space-y-8">
        
        <!-- Header & Pharmacy Info -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 pb-6 border-b border-slate-200">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center text-base font-bold">
                        <i class="fa-solid fa-capsules"></i>
                    </div>
                    <span class="text-xl font-black text-slate-900 tracking-tight">Pharmacy <span class="text-blue-600">ERP</span></span>
                </div>
                <p class="text-xs text-slate-500 font-medium"><?php echo e($settings['store_name'] ?? 'Pharmacy Management Systems Inc.'); ?></p>
                <p class="text-xs text-slate-400"><?php echo e($settings['store_address'] ?? '123 Medical Boulevard, Health District'); ?></p>
                <p class="text-xs text-slate-400">Phone: <?php echo e($settings['store_phone'] ?? '+1 (800) 555-0199'); ?></p>
            </div>

            <div class="sm:text-right space-y-1">
                <div class="inline-block bg-blue-50 text-blue-700 text-xs font-extrabold px-3 py-1 rounded-full border border-blue-100 uppercase tracking-wider mb-1">
                    Official Tax Invoice
                </div>
                <div class="text-lg font-black text-slate-900"><?php echo e($sale->invoice_number ?? ('INV-' . str_pad($sale->sale_id, 6, '0', STR_PAD_LEFT))); ?></div>
                <div class="text-xs text-slate-500 font-semibold">Date: <?php echo e($sale->sale_date ? $sale->sale_date->format('M d, Y') : date('M d, Y')); ?></div>
                <div class="text-xs text-slate-400">Payment Method: <span class="font-bold text-slate-700"><?php echo e($sale->payment_method ?? 'Cash'); ?></span></div>
            </div>
        </div>

        <!-- Billed To Customer -->
        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
            <div class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1">Billed To</div>
            <div class="font-bold text-slate-900 text-sm"><?php echo e($sale->customer->name ?? 'Walk-in Customer'); ?></div>
            <?php if($sale->customer): ?>
                <div class="text-xs text-slate-500 mt-0.5"><i class="fa-solid fa-phone text-[10px] text-slate-400 mr-1"></i><?php echo e($sale->customer->phone ?? 'N/A'); ?></div>
                <?php if($sale->customer->address): ?><div class="text-xs text-slate-500"><?php echo e($sale->customer->address); ?></div><?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- Line Items Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b-2 border-slate-900 text-[11px] font-extrabold uppercase text-slate-800">
                        <th class="py-3">Item Description</th>
                        <th class="py-3 text-center">Unit Price</th>
                        <th class="py-3 text-center">Qty</th>
                        <th class="py-3 text-right">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium">
                    <tr>
                        <td class="py-4">
                            <div class="font-bold text-slate-900 text-sm"><?php echo e($sale->medicine->medicine_name ?? 'Pharmaceutical Item'); ?></div>
                            <?php if($sale->medicine && $sale->medicine->generic_name): ?>
                                <div class="text-slate-400 text-[11px]"><?php echo e($sale->medicine->generic_name); ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="py-4 text-center text-slate-700 font-semibold">
                            $<?php echo e(number_format($sale->medicine->price ?? 0, 2)); ?>

                        </td>
                        <td class="py-4 text-center font-bold text-slate-900">
                            <?php echo e($sale->quantity); ?>

                        </td>
                        <td class="py-4 text-right font-black text-slate-900">
                            $<?php echo e(number_format(($sale->medicine->price ?? 0) * $sale->quantity, 2)); ?>

                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Calculation Totals -->
        <div class="flex justify-end pt-4 border-t border-slate-200">
            <div class="w-full max-w-xs space-y-2 text-xs">
                <div class="flex items-center justify-between text-slate-600">
                    <span>Subtotal:</span>
                    <span class="font-bold">$<?php echo e(number_format(($sale->medicine->price ?? 0) * $sale->quantity, 2)); ?></span>
                </div>
                
                <?php if($sale->discount > 0): ?>
                    <div class="flex items-center justify-between text-rose-600">
                        <span>Discount:</span>
                        <span class="font-bold">-$<?php echo e(number_format($sale->discount, 2)); ?></span>
                    </div>
                <?php endif; ?>

                <?php if($sale->tax > 0): ?>
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Tax / VAT:</span>
                        <span class="font-bold">+$<?php echo e(number_format($sale->tax, 2)); ?></span>
                    </div>
                <?php endif; ?>

                <div class="flex items-center justify-between pt-3 border-t-2 border-slate-900 text-slate-900 font-black text-base">
                    <span>Grand Total:</span>
                    <span class="text-blue-600">$<?php echo e(number_format($sale->total_price, 2)); ?></span>
                </div>
            </div>
        </div>

        <!-- Invoice Footer Note -->
        <div class="pt-8 border-t border-slate-100 text-center space-y-1">
            <p class="text-xs font-bold text-slate-700">Thank you for choosing our pharmacy!</p>
            <p class="text-[10px] text-slate-400">Computer generated receipt. Valid without signature.</p>
        </div>

    </div>
</body>
</html>
<?php /**PATH C:\Users\haroo\Desktop\Laravel Project\pharmacy-erp\resources\views/sales/invoice.blade.php ENDPATH**/ ?>