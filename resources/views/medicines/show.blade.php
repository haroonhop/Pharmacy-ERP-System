@extends('layouts.app')

@section('title', 'Medicine Details')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ $medicine->medicine_name }}</h1>
                <span class="bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300 font-extrabold text-xs px-3 py-1 rounded-full">
                    #MED-{{ $medicine->medicine_id }}
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-1">Generic: {{ $medicine->generic_name ?? 'N/A' }} | Category: {{ $medicine->category->name ?? 'Uncategorized' }}</p>
        </div>
        
        <div class="flex items-center gap-3">
            <a href="{{ route('medicines.edit', $medicine->medicine_id) }}" class="bg-blue-600 hover:bg-blue-500 text-white font-bold px-4 py-2.5 rounded-xl text-xs shadow-md transition flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square"></i> Edit Medicine
            </a>
            <a href="{{ route('medicines.index') }}" class="bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
                Back
            </a>
        </div>
    </div>

    <!-- Overview Grid Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Stock Quantity -->
        <div class="bg-white dark:bg-slate-800/80 p-5 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="text-xs font-bold text-slate-400 uppercase">Stock On Hand</div>
            <div class="text-3xl font-black text-slate-900 dark:text-white mt-1">{{ $medicine->stock_quantity }}</div>
            <div class="mt-2">
                @if($medicine->isLowStock())
                    <span class="text-xs font-bold text-amber-500"><i class="fa-solid fa-triangle-exclamation"></i> Low Stock Alert</span>
                @else
                    <span class="text-xs font-bold text-emerald-500"><i class="fa-solid fa-check-circle"></i> Optimal Level</span>
                @endif
            </div>
        </div>

        <!-- Price -->
        <div class="bg-white dark:bg-slate-800/80 p-5 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="text-xs font-bold text-slate-400 uppercase">Unit Selling Price</div>
            <div class="text-3xl font-black text-blue-600 dark:text-blue-400 mt-1">${{ number_format($medicine->price, 2) }}</div>
            <div class="text-xs text-slate-400 mt-2">Cost: ${{ number_format($medicine->purchase_price ?? 0, 2) }}</div>
        </div>

        <!-- Expiry Date -->
        <div class="bg-white dark:bg-slate-800/80 p-5 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="text-xs font-bold text-slate-400 uppercase">Expiry Date</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1">
                {{ $medicine->expiry_date ? $medicine->expiry_date->format('M d, Y') : 'N/A' }}
            </div>
            <div class="mt-2">
                @if($medicine->isExpired())
                    <span class="text-xs font-bold text-rose-500"><i class="fa-solid fa-circle-xmark"></i> Expired Item</span>
                @else
                    <span class="text-xs font-bold text-slate-400">{{ $medicine->expiry_date ? $medicine->expiry_date->diffForHumans() : '' }}</span>
                @endif
            </div>
        </div>

        <!-- Barcode / Batch -->
        <div class="bg-white dark:bg-slate-800/80 p-5 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
            <div class="text-xs font-bold text-slate-400 uppercase">Barcode & Batch</div>
            <div class="font-mono text-sm font-bold text-slate-800 dark:text-slate-200 mt-2 flex items-center gap-2">
                <i class="fa-solid fa-barcode text-lg text-slate-400"></i>
                <span>{{ $medicine->barcode ?? 'No Barcode' }}</span>
            </div>
            <div class="text-xs text-slate-400 mt-2">Batch: {{ $medicine->batch_number ?? 'N/A' }}</div>
        </div>

    </div>

    <!-- Details Breakdown & History Tabs -->
    <div class="bg-white dark:bg-slate-800/80 rounded-3xl p-6 border border-slate-100 dark:border-slate-800 shadow-sm">
        <h3 class="text-sm font-extrabold text-slate-900 dark:text-white mb-4">Supplier & Procurement Meta</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="p-4 bg-slate-50 dark:bg-slate-900 rounded-2xl">
                <div class="text-slate-400 font-bold mb-1">Supplier Name</div>
                <div class="font-bold text-slate-800 dark:text-white text-sm">{{ $medicine->supplier->supplier_name ?? 'N/A' }}</div>
                <div class="text-slate-400 mt-1"><i class="fa-solid fa-phone"></i> {{ $medicine->supplier->contact_number ?? 'N/A' }}</div>
            </div>
            <div class="p-4 bg-slate-50 dark:bg-slate-900 rounded-2xl">
                <div class="text-slate-400 font-bold mb-1">Shelf / Rack Location</div>
                <div class="font-bold text-slate-800 dark:text-white text-sm">{{ $medicine->location ?? 'Not assigned' }}</div>
            </div>
            <div class="p-4 bg-slate-50 dark:bg-slate-900 rounded-2xl">
                <div class="text-slate-400 font-bold mb-1">Reorder Alert Threshold</div>
                <div class="font-bold text-slate-800 dark:text-white text-sm">{{ $medicine->reorder_level ?? 10 }} units</div>
            </div>
        </div>
    </div>

</div>
@endsection