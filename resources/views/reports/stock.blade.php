@extends('layouts.app')

@section('title', 'Stock Inventory Audit')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-boxes-stacked text-blue-500"></i>
                <span>Stock Inventory Audit</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Real-time telemetry of warehouse and pharmacy shelf stock levels</p>
        </div>

        <button onclick="window.print()" class="bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-slate-200 transition flex items-center gap-2">
            <i class="fa-solid fa-print"></i>
            <span>Print Report</span>
        </button>
    </div>

    <!-- Stock KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white dark:bg-slate-800/80 p-5 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="text-xs font-bold text-slate-400 uppercase">Total Inventory Items</div>
            <div class="text-3xl font-black text-slate-900 dark:text-white mt-1">{{ $totalItems }} <span class="text-sm font-normal text-slate-400">units</span></div>
        </div>

        <div class="bg-amber-500/10 border border-amber-500/20 p-5 rounded-3xl">
            <div class="text-xs font-bold text-amber-600 dark:text-amber-400 uppercase">Low Stock Alerts</div>
            <div class="text-3xl font-black text-amber-600 dark:text-amber-400 mt-1">{{ count($lowStock) }} <span class="text-sm font-normal text-amber-500">items</span></div>
        </div>

        <div class="bg-rose-500/10 border border-rose-500/20 p-5 rounded-3xl">
            <div class="text-xs font-bold text-rose-600 dark:text-rose-400 uppercase">Expired Items</div>
            <div class="text-3xl font-black text-rose-600 dark:text-rose-400 mt-1">{{ count($expired) }} <span class="text-sm font-normal text-rose-500">items</span></div>
        </div>
    </div>

    <!-- Stock Inventory Table -->
    <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 text-[11px] font-extrabold uppercase text-slate-400 border-b border-slate-100 dark:border-slate-700/80">
                        <th class="py-4 px-6">ID & Barcode</th>
                        <th class="py-4 px-6">Medicine Name</th>
                        <th class="py-4 px-6">Supplier</th>
                        <th class="py-4 px-6">Stock Level</th>
                        <th class="py-4 px-6">Expiry Date</th>
                        <th class="py-4 px-6">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs font-medium">
                    @forelse($medicines as $med)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition">
                            <td class="py-4 px-6 font-extrabold text-slate-900 dark:text-white">
                                #MED-{{ $med->medicine_id }}
                                @if($med->barcode)<div class="text-[10px] text-slate-400 font-mono">{{ $med->barcode }}</div>@endif
                            </td>
                            <td class="py-4 px-6 font-bold text-slate-900 dark:text-white">
                                {{ $med->medicine_name }}
                            </td>
                            <td class="py-4 px-6 text-slate-600 dark:text-slate-300">
                                {{ $med->supplier->supplier_name ?? 'N/A' }}
                            </td>
                            <td class="py-4 px-6 font-black text-slate-900 dark:text-white">
                                {{ $med->stock_quantity }} units
                            </td>
                            <td class="py-4 px-6 text-slate-500">
                                {{ $med->expiry_date ? $med->expiry_date->format('M d, Y') : 'N/A' }}
                            </td>
                            <td class="py-4 px-6">
                                @if($med->isExpired())
                                    <span class="bg-rose-500/10 text-rose-600 font-bold px-2 py-0.5 rounded-full text-[10px]">Expired</span>
                                @elseif($med->isLowStock())
                                    <span class="bg-amber-500/10 text-amber-600 font-bold px-2 py-0.5 rounded-full text-[10px]">Low Stock</span>
                                @else
                                    <span class="bg-emerald-500/10 text-emerald-600 font-bold px-2 py-0.5 rounded-full text-[10px]">Optimal</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-slate-400">No stock records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
