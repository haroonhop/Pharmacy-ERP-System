@extends('layouts.app')

@section('title', 'Expired Medicine Report')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-calendar-xmark text-rose-500"></i>
                <span>Expiry Risk & Drug Safety Report</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Audit expired drugs and near-expiry items within the next 30 days</p>
        </div>

        <button onclick="window.print()" class="bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-slate-200 transition flex items-center gap-2">
            <i class="fa-solid fa-print"></i>
            <span>Print Expiry Audit</span>
        </button>
    </div>

    <!-- Section 1: Expired Medicines (Danger) -->
    <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-rose-200 dark:border-rose-900/50 shadow-sm overflow-hidden space-y-4 p-6">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-extrabold text-rose-600 dark:text-rose-400 flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>Expired Drugs (Requires Removal) - {{ count($expiredMedicines) }} Items</span>
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-rose-50/50 dark:bg-rose-950/20 text-[11px] font-extrabold uppercase text-rose-600 dark:text-rose-400 border-b border-rose-100 dark:border-rose-900/50">
                        <th class="py-3 px-4">Medicine Name</th>
                        <th class="py-3 px-4">Supplier</th>
                        <th class="py-3 px-4">Stock Qty</th>
                        <th class="py-3 px-4">Expiry Date</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-100 dark:divide-rose-900/30 text-xs font-medium">
                    @forelse($expiredMedicines as $med)
                        <tr class="hover:bg-rose-50/30 transition">
                            <td class="py-3 px-4 font-bold text-slate-900 dark:text-white">
                                {{ $med->medicine_name }}
                            </td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">
                                {{ $med->supplier->supplier_name ?? 'N/A' }}
                            </td>
                            <td class="py-3 px-4 font-bold text-rose-600">
                                {{ $med->stock_quantity }} units
                            </td>
                            <td class="py-3 px-4 font-extrabold text-rose-600">
                                {{ $med->expiry_date->format('M d, Y') }} ({{ $med->expiry_date->diffForHumans() }})
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('medicines.edit', $med->medicine_id) }}" class="text-xs font-bold text-rose-600 hover:underline">Dispose / Update</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-slate-400">Great news! No expired medicines detected.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section 2: Expiring Soon (Warning) -->
    <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-amber-200 dark:border-amber-900/50 shadow-sm overflow-hidden space-y-4 p-6">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-extrabold text-amber-600 dark:text-amber-400 flex items-center gap-2">
                <i class="fa-solid fa-clock"></i>
                <span>Expiring Within 30 Days - {{ count($expiringSoon) }} Items</span>
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-amber-50/50 dark:bg-amber-950/20 text-[11px] font-extrabold uppercase text-amber-600 dark:text-amber-400 border-b border-amber-100 dark:border-amber-900/50">
                        <th class="py-3 px-4">Medicine Name</th>
                        <th class="py-3 px-4">Supplier</th>
                        <th class="py-3 px-4">Stock Qty</th>
                        <th class="py-3 px-4">Expiry Date</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-amber-100 dark:divide-amber-900/30 text-xs font-medium">
                    @forelse($expiringSoon as $med)
                        <tr class="hover:bg-amber-50/30 transition">
                            <td class="py-3 px-4 font-bold text-slate-900 dark:text-white">
                                {{ $med->medicine_name }}
                            </td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">
                                {{ $med->supplier->supplier_name ?? 'N/A' }}
                            </td>
                            <td class="py-3 px-4 font-bold text-amber-600">
                                {{ $med->stock_quantity }} units
                            </td>
                            <td class="py-3 px-4 font-bold text-amber-600">
                                {{ $med->expiry_date->format('M d, Y') }} ({{ $med->expiry_date->diffForHumans() }})
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('medicines.edit', $med->medicine_id) }}" class="text-xs font-bold text-amber-600 hover:underline">Manage Stock</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 text-center text-slate-400">No items expiring within the next 30 days.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
