@extends('layouts.app')

@section('title', 'Sales Audit Report')

@section('content')
<div class="space-y-6">

    <!-- Header & Date Filter Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-chart-line text-emerald-500"></i>
                <span>Sales Audit Report</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Filtered telemetry from <span class="font-bold text-slate-700 dark:text-slate-200">{{ $startDate }}</span> to <span class="font-bold text-slate-700 dark:text-slate-200">{{ $endDate }}</span></p>
        </div>

        <button onclick="window.print()" class="bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-slate-200 transition flex items-center gap-2">
            <i class="fa-solid fa-print"></i>
            <span>Print Report</span>
        </button>
    </div>

    <!-- Date Range Picker Form -->
    <div class="bg-white dark:bg-slate-800/80 p-5 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <form action="{{ route('reports.sales') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Start Date</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2 text-xs outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">End Date</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2 text-xs outline-none">
            </div>
            <div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-2.5 rounded-xl text-xs shadow-md transition">
                    Generate Sales Report
                </button>
            </div>
        </form>
    </div>

    <!-- Summary KPI Pills -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="bg-emerald-500/10 border border-emerald-500/20 p-5 rounded-3xl flex items-center justify-between">
            <div>
                <div class="text-xs font-bold text-emerald-600 dark:text-emerald-400 uppercase">Total Sales Value</div>
                <div class="text-3xl font-black text-emerald-600 dark:text-emerald-400 mt-1">${{ number_format($totalSales, 2) }}</div>
            </div>
            <i class="fa-solid fa-dollar-sign text-3xl text-emerald-500/40"></i>
        </div>

        <div class="bg-blue-500/10 border border-blue-500/20 p-5 rounded-3xl flex items-center justify-between">
            <div>
                <div class="text-xs font-bold text-blue-600 dark:text-blue-400 uppercase">Total Quantity Sold</div>
                <div class="text-3xl font-black text-blue-600 dark:text-blue-400 mt-1">{{ $totalItems }} <span class="text-sm font-normal">units</span></div>
            </div>
            <i class="fa-solid fa-cubes text-3xl text-blue-500/40"></i>
        </div>
    </div>

    <!-- Sales Report Table -->
    <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 text-[11px] font-extrabold uppercase text-slate-400 border-b border-slate-100 dark:border-slate-700/80">
                        <th class="py-4 px-6">Invoice #</th>
                        <th class="py-4 px-6">Medicine Item</th>
                        <th class="py-4 px-6">Customer</th>
                        <th class="py-4 px-6">Qty</th>
                        <th class="py-4 px-6">Total Price</th>
                        <th class="py-4 px-6">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs font-medium">
                    @forelse($sales as $sale)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition">
                            <td class="py-4 px-6 font-extrabold text-blue-600 dark:text-blue-400">
                                {{ $sale->invoice_number ?? ('#INV-' . $sale->sale_id) }}
                            </td>
                            <td class="py-4 px-6 font-bold text-slate-900 dark:text-white">
                                {{ $sale->medicine->medicine_name ?? 'N/A' }}
                            </td>
                            <td class="py-4 px-6 text-slate-600 dark:text-slate-300">
                                {{ $sale->customer->name ?? 'Walk-in' }}
                            </td>
                            <td class="py-4 px-6 font-bold text-slate-800 dark:text-slate-200">
                                {{ $sale->quantity }}
                            </td>
                            <td class="py-4 px-6 font-black text-emerald-600 dark:text-emerald-400">
                                ${{ number_format($sale->total_price, 2) }}
                            </td>
                            <td class="py-4 px-6 text-slate-500">
                                {{ $sale->sale_date ? $sale->sale_date->format('M d, Y') : 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400 font-medium">
                                No sales transactions found within selected date range.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
