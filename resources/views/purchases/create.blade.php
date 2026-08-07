@extends('layouts.app')

@section('title', 'Record Purchase Order')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="flex items-center justify-between bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">New Purchase Order</h1>
            <p class="text-xs text-slate-400 mt-1">Receive stock delivery from supplier and update inventory</p>
        </div>
        <a href="{{ route('purchases.index') }}" class="bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
            Back
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800/80 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <form action="{{ route('purchases.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Supplier (Required) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Select Supplier *</label>
                <select name="supplier_id" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">-- Choose Supplier --</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->supplier_id }}" {{ old('supplier_id') == $sup->supplier_id ? 'selected' : '' }}>{{ $sup->supplier_name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Medicine Item (Required) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Select Medicine Item *</label>
                <select name="medicine_id" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="">-- Choose Medicine to Restock --</option>
                    @foreach($medicines as $med)
                        <option value="{{ $med->medicine_id }}" {{ old('medicine_id') == $med->medicine_id ? 'selected' : '' }}>{{ $med->medicine_name }} (Current Stock: {{ $med->stock_quantity }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Quantity (Required) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Restock Quantity *</label>
                <input type="number" min="1" name="quantity" required value="{{ old('quantity', 1) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none font-bold">
            </div>

            <!-- Purchase Date (Required) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Purchase / Receipt Date *</label>
                <input type="date" name="purchase_date" required value="{{ old('purchase_date', date('Y-m-d')) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('purchases.index') }}" class="px-5 py-2.5 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-xl text-xs font-bold">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl text-xs shadow-md transition">
                    Save Purchase & Add Stock
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
