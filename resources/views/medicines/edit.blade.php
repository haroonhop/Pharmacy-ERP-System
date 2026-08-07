@extends('layouts.app')

@section('title', 'Edit Medicine')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Card -->
    <div class="flex items-center justify-between bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-pen-to-square text-blue-500"></i>
                <span>Edit Medicine Details</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Update details for {{ $medicine->medicine_name }} (#MED-{{ $medicine->medicine_id }})</p>
        </div>
        <a href="{{ route('medicines.index') }}" class="bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-slate-200 transition flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Inventory</span>
        </a>
    </div>

    <!-- Form Container -->
    <div class="bg-white dark:bg-slate-800/80 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        @if($errors->any())
            <div class="mb-6 bg-rose-500/10 border border-rose-500/20 text-rose-600 dark:text-rose-400 p-4 rounded-xl text-xs space-y-1">
                @foreach($errors->all() as $err)
                    <div class="flex items-center gap-2"><i class="fa-solid fa-circle-exclamation"></i><span>{{ $err }}</span></div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('medicines.update', $medicine->medicine_id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Section 1: Basic Information -->
            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-blue-600 dark:text-blue-400 mb-4 border-b border-slate-100 dark:border-slate-700 pb-2">Basic Medicine Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Medicine Name (Required) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Medicine Name *</label>
                        <input type="text" name="medicine_name" required value="{{ old('medicine_name', $medicine->medicine_name) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <!-- Generic Name -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Generic Name</label>
                        <input type="text" name="generic_name" value="{{ old('generic_name', $medicine->generic_name) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Category</label>
                        <select name="category_id" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->category_id }}" {{ old('category_id', $medicine->category_id) == $cat->category_id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Supplier (Required) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Supplier *</label>
                        <select name="supplier_id" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="">-- Select Supplier --</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->supplier_id }}" {{ old('supplier_id', $medicine->supplier_id) == $supplier->supplier_id ? 'selected' : '' }}>{{ $supplier->supplier_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Section 2: Barcode & Batch Details -->
            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-blue-600 dark:text-blue-400 mb-4 border-b border-slate-100 dark:border-slate-700 pb-2">Batch & Tracking</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Barcode -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Barcode / SKU</label>
                        <input type="text" name="barcode" value="{{ old('barcode', $medicine->barcode) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none font-mono">
                    </div>

                    <!-- Batch Number -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Batch Number</label>
                        <input type="text" name="batch_number" value="{{ old('batch_number', $medicine->batch_number) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <!-- Shelf Location -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Shelf Location</label>
                        <input type="text" name="location" value="{{ old('location', $medicine->location) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>
            </div>

            <!-- Section 3: Pricing & Inventory Quantity -->
            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-blue-600 dark:text-blue-400 mb-4 border-b border-slate-100 dark:border-slate-700 pb-2">Pricing & Inventory</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    <!-- Selling Price (Required) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Selling Price ($) *</label>
                        <input type="number" step="0.01" min="0" name="price" required value="{{ old('price', $medicine->price) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none font-bold">
                    </div>

                    <!-- Purchase Price -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Purchase Cost ($)</label>
                        <input type="number" step="0.01" min="0" name="purchase_price" value="{{ old('purchase_price', $medicine->purchase_price) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <!-- Stock Quantity (Required) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Stock Quantity *</label>
                        <input type="number" min="0" name="stock_quantity" required value="{{ old('stock_quantity', $medicine->stock_quantity) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none font-bold">
                    </div>

                    <!-- Reorder Level -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Reorder Level Alert</label>
                        <input type="number" min="0" name="reorder_level" value="{{ old('reorder_level', $medicine->reorder_level ?? 10) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>
            </div>

            <!-- Section 4: Expiry Date -->
            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-blue-600 dark:text-blue-400 mb-4 border-b border-slate-100 dark:border-slate-700 pb-2">Expiry Tracking</h3>
                <div class="max-w-xs">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Expiry Date *</label>
                    <input type="date" name="expiry_date" required value="{{ old('expiry_date', $medicine->expiry_date ? $medicine->expiry_date->format('Y-m-d') : '') }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('medicines.index') }}" class="px-5 py-3 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-2xl text-xs font-bold hover:bg-slate-200 transition">Cancel</a>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white font-bold rounded-2xl text-xs shadow-lg shadow-blue-600/30 transition flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Update Medicine Changes</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection