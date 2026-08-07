@extends('layouts.app')

@section('title', 'System Settings')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Header Card -->
    <div class="flex items-center justify-between bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-sliders text-blue-500"></i>
                <span>Pharmacy ERP Configuration</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Configure pharmacy metadata, invoice receipt details, tax rates, and thresholds</p>
        </div>
    </div>

    <!-- Form Container -->
    <div class="bg-white dark:bg-slate-800/80 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <form action="{{ route('settings.update') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Section 1: Pharmacy Identity -->
            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-blue-600 dark:text-blue-400 mb-4 border-b border-slate-100 dark:border-slate-700 pb-2">Pharmacy Store Info</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Pharmacy / Store Name *</label>
                        <input type="text" name="store_name" required value="{{ old('store_name', $settings['store_name']) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Contact Phone</label>
                            <input type="text" name="store_phone" value="{{ old('store_phone', $settings['store_phone']) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Contact Email</label>
                            <input type="email" name="store_email" value="{{ old('store_email', $settings['store_email']) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Physical Address</label>
                        <textarea name="store_address" rows="2" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">{{ old('store_address', $settings['store_address']) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Section 2: Financial & Tax Defaults -->
            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-blue-600 dark:text-blue-400 mb-4 border-b border-slate-100 dark:border-slate-700 pb-2">Financial Defaults</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Currency Symbol *</label>
                        <input type="text" name="currency" required value="{{ old('currency', $settings['currency']) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Default Tax Rate (%) *</label>
                        <input type="number" step="0.1" name="tax_rate" required value="{{ old('tax_rate', $settings['tax_rate']) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Low Stock Threshold *</label>
                        <input type="number" name="low_stock_threshold" required value="{{ old('low_stock_threshold', $settings['low_stock_threshold']) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end">
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white font-bold rounded-2xl text-xs shadow-lg shadow-blue-600/30 transition flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Save Configuration</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
