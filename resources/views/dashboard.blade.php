@extends('layouts.app')

@section('title', 'Executive Dashboard')

@section('content')
<div class="space-y-6">

    <!-- WELCOME BANNER CARD -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-blue-950 to-slate-900 border border-slate-800 p-6 sm:p-8 text-white shadow-2xl">
        <div class="absolute right-0 top-0 bottom-0 w-1/3 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 text-blue-400 border border-blue-500/30 text-xs font-extrabold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-blue-400 animate-ping"></span>
                    <span>Live ERP Session</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight">
                    Welcome back, <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">{{ session('username', 'Pharmacist') }}</span> 👋
                </h1>
                <p class="text-slate-400 text-xs sm:text-sm max-w-xl">
                    Here is your real-time pharmacy operational overview, inventory alerts, and financial performance telemetry for today, <span class="text-white font-semibold">{{ date('F j, Y') }}</span>.
                </p>
            </div>

            <!-- Quick Stats Pills -->
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('sales.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-3 rounded-2xl font-bold text-sm shadow-xl shadow-blue-600/40 transition flex items-center gap-2">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span>Open POS Checkout</span>
                </a>
            </div>
        </div>
    </div>

    <!-- KPI STATS CARDS GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Today Sales -->
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl p-5 border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Today's Sales</span>
                <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-500 flex items-center justify-center text-xl group-hover:scale-110 transition">
                    <i class="fa-solid fa-cash-register"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                ${{ number_format($todaySales ?? 0, 2) }}
            </div>
            <div class="mt-2 flex items-center gap-1.5 text-xs text-emerald-600 font-bold">
                <i class="fa-solid fa-arrow-trend-up"></i>
                <span>Daily Sales Revenue</span>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl p-5 border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Total Revenue</span>
                <div class="w-12 h-12 rounded-2xl bg-blue-500/10 text-blue-500 flex items-center justify-center text-xl group-hover:scale-110 transition">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                ${{ number_format($totalRevenue ?? 0, 2) }}
            </div>
            <div class="mt-2 flex items-center gap-1.5 text-xs text-blue-600 font-bold">
                <i class="fa-solid fa-vault"></i>
                <span>Cumulative Revenue</span>
            </div>
        </div>

        <!-- Low Stock Alert -->
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl p-5 border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Low Stock Alert</span>
                <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-500 flex items-center justify-center text-xl group-hover:scale-110 transition">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                {{ count($lowStockMedicines ?? []) }} <span class="text-xs text-slate-400 font-normal">items</span>
            </div>
            <a href="{{ route('reports.stock') }}" class="mt-2 inline-flex items-center gap-1.5 text-xs text-amber-600 font-bold hover:underline">
                <span>View Low Stock List</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        <!-- Expiring Medicines -->
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl p-5 border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl transition duration-300 group">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Expiring / Expired</span>
                <div class="w-12 h-12 rounded-2xl bg-rose-500/10 text-rose-500 flex items-center justify-center text-xl group-hover:scale-110 transition">
                    <i class="fa-solid fa-calendar-xmark"></i>
                </div>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                {{ count($expiringMedicines ?? []) }} <span class="text-xs text-rose-500 font-bold">({{ $expiredMedicinesCount ?? 0 }} Expired)</span>
            </div>
            <a href="{{ route('reports.expired') }}" class="mt-2 inline-flex items-center gap-1.5 text-xs text-rose-600 font-bold hover:underline">
                <span>View Expiry Details</span>
                <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </a>
        </div>
    </div>

    <!-- CHARTS SECTION -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Chart 1: 7-Day Sales Trend -->
        <div class="lg:col-span-2 bg-white dark:bg-slate-800/80 rounded-3xl p-6 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Sales Performance Trend</h3>
                    <p class="text-xs text-slate-400">Revenue trajectory over the past 7 days</p>
                </div>
                <span class="text-xs font-bold bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 px-3 py-1 rounded-full">Last 7 Days</span>
            </div>
            <div class="h-64">
                <canvas id="salesTrendChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Category Breakdown -->
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl p-6 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Medicine Categories</h3>
                    <p class="text-xs text-slate-400">Inventory share by group</p>
                </div>
                <i class="fa-solid fa-chart-pie text-slate-400"></i>
            </div>
            <div class="h-64 flex items-center justify-center">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- INVENTORY ALERTS & RECENT ACTIVITY TABLES -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Recent Sales Table -->
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl p-6 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Recent Sales Transactions</h3>
                    <p class="text-xs text-slate-400">Latest completed customer checkout receipts</p>
                </div>
                <a href="{{ route('sales.index') }}" class="text-xs font-bold text-blue-600 hover:underline">View All</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[11px] font-bold uppercase text-slate-400 border-b border-slate-100 dark:border-slate-700">
                            <th class="pb-3">Invoice</th>
                            <th class="pb-3">Medicine</th>
                            <th class="pb-3">Qty</th>
                            <th class="pb-3">Total</th>
                            <th class="pb-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs font-medium">
                        @forelse($recentSales as $sale)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                                <td class="py-3 font-bold text-slate-800 dark:text-slate-200">
                                    {{ $sale->invoice_number ?? ('#SALE-' . $sale->sale_id) }}
                                </td>
                                <td class="py-3 text-slate-600 dark:text-slate-300">
                                    {{ $sale->medicine->medicine_name ?? 'N/A' }}
                                </td>
                                <td class="py-3 text-slate-600 dark:text-slate-300">
                                    {{ $sale->quantity }}
                                </td>
                                <td class="py-3 font-bold text-emerald-600 dark:text-emerald-400">
                                    ${{ number_format($sale->total_price, 2) }}
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('sales.invoice', $sale->sale_id) }}" class="text-blue-500 hover:text-blue-600 p-1">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-slate-400">No sales recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Purchases Table -->
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl p-6 border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Recent Purchase Orders</h3>
                    <p class="text-xs text-slate-400">Supplier restock deliveries received</p>
                </div>
                <a href="{{ route('purchases.index') }}" class="text-xs font-bold text-blue-600 hover:underline">View All</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[11px] font-bold uppercase text-slate-400 border-b border-slate-100 dark:border-slate-700">
                            <th class="pb-3">Supplier</th>
                            <th class="pb-3">Medicine</th>
                            <th class="pb-3">Qty Added</th>
                            <th class="pb-3 text-right">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs font-medium">
                        @forelse($recentPurchases as $purchase)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                                <td class="py-3 font-bold text-slate-800 dark:text-slate-200">
                                    {{ $purchase->supplier->supplier_name ?? 'N/A' }}
                                </td>
                                <td class="py-3 text-slate-600 dark:text-slate-300">
                                    {{ $purchase->medicine->medicine_name ?? 'N/A' }}
                                </td>
                                <td class="py-3 font-bold text-blue-600 dark:text-blue-400">
                                    +{{ $purchase->quantity }}
                                </td>
                                <td class="py-3 text-right text-slate-400">
                                    {{ $purchase->purchase_date->format('M d, Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center text-slate-400">No purchases recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Chart 1: Sales Trend
        const salesCtx = document.getElementById('salesTrendChart').getContext('2d');
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartDates) !!},
                datasets: [{
                    label: 'Revenue ($)',
                    data: {!! json_encode($chartSales) !!},
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#2563eb',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: { grid: { color: 'rgba(156, 163, 175, 0.1)' } }
                }
            }
        });

        // Chart 2: Category Share
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($categoryLabels) !!},
                datasets: [{
                    data: {!! json_encode($categoryCounts) !!},
                    backgroundColor: ['#2563eb', '#3b82f6', '#06b6d4', '#10b981', '#f59e0b', '#8b5cf6'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12 } }
                }
            }
        });
    });
</script>
@endpush