@extends('layouts.app')

@section('title', 'Purchase History')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-truck-ramp-box text-blue-500"></i>
                <span>Purchase Orders & Deliveries</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Log supplier restocking deliveries and automatically update inventory balances</p>
        </div>

        <a href="{{ route('purchases.create') }}" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white font-bold px-5 py-3 rounded-2xl text-xs shadow-lg shadow-blue-600/30 transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>Record New Purchase</span>
        </a>
    </div>

    <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 text-[11px] font-extrabold uppercase text-slate-400 border-b border-slate-100 dark:border-slate-700/80">
                        <th class="py-4 px-6">Purchase ID</th>
                        <th class="py-4 px-6">Supplier</th>
                        <th class="py-4 px-6">Medicine Item</th>
                        <th class="py-4 px-6">Quantity Added</th>
                        <th class="py-4 px-6">Delivery Date</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs font-medium">
                    @forelse($purchases as $purchase)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition">
                            <td class="py-4 px-6 font-extrabold text-slate-900 dark:text-white">
                                #PO-{{ $purchase->purchase_id }}
                            </td>
                            <td class="py-4 px-6 font-bold text-blue-600 dark:text-blue-400">
                                {{ $purchase->supplier->supplier_name ?? 'N/A' }}
                            </td>
                            <td class="py-4 px-6 text-slate-800 dark:text-slate-200 font-bold">
                                {{ $purchase->medicine->medicine_name ?? 'N/A' }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-black px-2.5 py-1 rounded-full text-xs">
                                    +{{ $purchase->quantity }} units
                                </span>
                            </td>
                            <td class="py-4 px-6 text-slate-500">
                                {{ $purchase->purchase_date ? $purchase->purchase_date->format('M d, Y') : 'N/A' }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <form id="delete-po-{{ $purchase->purchase_id }}" action="{{ route('purchases.destroy', $purchase->purchase_id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('delete-po-{{ $purchase->purchase_id }}', 'purchase order')" class="p-2 bg-rose-50 dark:bg-rose-900/40 text-rose-600 dark:text-rose-400 rounded-lg hover:bg-rose-100 text-xs" title="Delete">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400 font-medium">
                                No purchase orders logged yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
