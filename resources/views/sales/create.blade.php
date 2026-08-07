@extends('layouts.app')

@section('title', 'POS Checkout')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="posSystem()">

    <!-- Header Card -->
    <div class="flex items-center justify-between bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-cart-shopping text-emerald-500"></i>
                <span>Point of Sale (POS)</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Scan barcode or select medicine to process customer checkout</p>
        </div>
        <a href="{{ route('sales.index') }}" class="bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-slate-200 transition">
            View Sales Ledger
        </a>
    </div>

    <!-- POS Form Container -->
    <div class="bg-white dark:bg-slate-800/80 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        @if(session('error'))
            <div class="mb-6 bg-rose-500/10 border border-rose-500/20 text-rose-600 dark:text-rose-400 p-4 rounded-xl text-xs font-bold flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-base"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('sales.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Section 1: Customer & Date -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Customer Selection -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Customer Account</label>
                    <select name="customer_id" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="">-- Walk-in Customer --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->customer_id }}">{{ $c->name }} ({{ $c->phone ?? 'No phone' }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Sale Date (Required) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Transaction Date *</label>
                    <input type="date" name="sale_date" required value="{{ old('sale_date', date('Y-m-d')) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>
            </div>

            <!-- Section 2: Medicine Selection & Barcode Scan -->
            <div class="p-6 bg-slate-50/70 dark:bg-slate-900/50 rounded-2xl border border-slate-200/80 dark:border-slate-700 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Medicine Item Selection</h3>
                    <span class="text-[10px] bg-emerald-500/20 text-emerald-600 font-mono px-2 py-0.5 rounded font-bold">Barcode Scanner Ready</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Medicine Dropdown (Required) -->
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Select Medicine *</label>
                        <select 
                            name="medicine_id" 
                            id="medicine_select"
                            required 
                            x-model="selectedMedicineId" 
                            @change="updateMedicineDetails()"
                            class="w-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs focus:ring-2 focus:ring-emerald-500 outline-none font-bold"
                        >
                            <option value="">-- Choose Medicine from Stock --</option>
                            @foreach($medicines as $med)
                                <option value="{{ $med->medicine_id }}" data-price="{{ $med->price }}" data-stock="{{ $med->stock_quantity }}" data-barcode="{{ $med->barcode }}">
                                    {{ $med->medicine_name }} (Stock: {{ $med->stock_quantity }} | ${{ number_format($med->price, 2) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Quantity Input (Required) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Quantity *</label>
                        <input 
                            type="number" 
                            name="quantity" 
                            min="1" 
                            :max="availableStock" 
                            required 
                            x-model.number="quantity" 
                            class="w-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs focus:ring-2 focus:ring-emerald-500 outline-none font-bold text-base text-emerald-600"
                        >
                        <div x-show="availableStock > 0" class="text-[10px] text-slate-400 mt-1">
                            Available in stock: <span class="font-bold text-slate-700 dark:text-slate-200" x-text="availableStock"></span> units
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 3: Billing & Discount -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Payment Method -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Payment Method</label>
                    <select name="payment_method" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="Cash">Cash Payment</option>
                        <option value="Card">Credit / Debit Card</option>
                        <option value="Mobile">Mobile Banking</option>
                        <option value="Insurance">Insurance Claim</option>
                    </select>
                </div>

                <!-- Discount Amount -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Discount Amount ($)</label>
                    <input type="number" step="0.01" min="0" name="discount" x-model.number="discount" placeholder="0.00" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>

                <!-- Tax Amount -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Tax Amount ($)</label>
                    <input type="number" step="0.01" min="0" name="tax" x-model.number="tax" placeholder="0.00" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>
            </div>

            <!-- Total Calculation Summary Banner -->
            <div class="bg-gradient-to-r from-emerald-600 to-teal-700 rounded-2xl p-6 text-white flex flex-col sm:flex-row items-center justify-between gap-4 shadow-xl shadow-emerald-600/20">
                <div>
                    <div class="text-xs uppercase tracking-wider text-emerald-100 font-bold">Total Bill Payable</div>
                    <div class="text-3xl font-black tracking-tight mt-1">
                        $<span x-text="calculateTotal().toFixed(2)">0.00</span>
                    </div>
                    <div class="text-[11px] text-emerald-100 mt-1">
                        Subtotal: $<span x-text="calculateSubtotal().toFixed(2)">0.00</span>
                    </div>
                </div>

                <button type="submit" class="bg-white hover:bg-slate-100 text-emerald-800 font-extrabold px-8 py-3.5 rounded-xl shadow-lg transition transform active:scale-95 flex items-center gap-2 text-sm w-full sm:w-auto justify-center">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Complete Sale & Print Receipt</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function posSystem() {
        return {
            selectedMedicineId: '',
            unitPrice: 0,
            availableStock: 0,
            quantity: 1,
            discount: 0,
            tax: 0,

            updateMedicineDetails() {
                const select = document.getElementById('medicine_select');
                const selectedOption = select.options[select.selectedIndex];
                if (selectedOption && selectedOption.value) {
                    this.unitPrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;
                    this.availableStock = parseInt(selectedOption.getAttribute('data-stock')) || 0;
                    if (this.quantity > this.availableStock) {
                        this.quantity = Math.max(1, this.availableStock);
                    }
                } else {
                    this.unitPrice = 0;
                    this.availableStock = 0;
                }
            },

            calculateSubtotal() {
                return (this.unitPrice * (this.quantity || 0));
            },

            calculateTotal() {
                const sub = this.calculateSubtotal();
                const disc = parseFloat(this.discount) || 0;
                const tx = parseFloat(this.tax) || 0;
                return Math.max(0, sub - disc + tx);
            }
        }
    }
</script>
@endpush