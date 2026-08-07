@extends('layouts.app')

@section('title', 'Customers Directory')

@section('content')
<div class="space-y-6" x-data="{ openModal: false, editMode: false, formAction: '{{ route('customers.store') }}', cName: '', cPhone: '', cEmail: '', cAddress: '' }">

    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-users text-blue-500"></i>
                <span>Customer Accounts</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Manage pharmacy patient & customer directory for POS checkout</p>
        </div>

        <button @click="openModal = true; editMode = false; cName = ''; cPhone = ''; cEmail = ''; cAddress = ''; formAction = '{{ route('customers.store') }}'" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold px-5 py-3 rounded-2xl text-xs shadow-lg shadow-blue-600/30 transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-user-plus"></i>
            <span>Add New Customer</span>
        </button>
    </div>

    <!-- Customers Table -->
    <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 text-[11px] font-extrabold uppercase text-slate-400 border-b border-slate-100 dark:border-slate-700/80">
                        <th class="py-4 px-6">Customer ID</th>
                        <th class="py-4 px-6">Full Name</th>
                        <th class="py-4 px-6">Phone Number</th>
                        <th class="py-4 px-6">Email</th>
                        <th class="py-4 px-6">Total Orders</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs font-medium">
                    @forelse($customers as $cust)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition">
                            <td class="py-4 px-6 font-extrabold text-slate-900 dark:text-white">
                                #CUST-{{ $cust->customer_id }}
                            </td>
                            <td class="py-4 px-6 font-bold text-slate-900 dark:text-white">
                                {{ $cust->name }}
                            </td>
                            <td class="py-4 px-6 text-slate-600 dark:text-slate-300 font-semibold">
                                <i class="fa-solid fa-phone text-slate-400 mr-1"></i> {{ $cust->phone ?? 'N/A' }}
                            </td>
                            <td class="py-4 px-6 text-slate-500">
                                {{ $cust->email ?? 'N/A' }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 px-2.5 py-1 rounded-full text-[11px] font-bold">
                                    {{ $cust->sales_count }} Purchases
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <button @click="openModal = true; editMode = true; cName = '{{ addslashes($cust->name) }}'; cPhone = '{{ addslashes($cust->phone ?? '') }}'; cEmail = '{{ addslashes($cust->email ?? '') }}'; cAddress = '{{ addslashes($cust->address ?? '') }}'; formAction = '{{ route('customers.update', $cust->customer_id) }}'" class="p-2 bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-100 text-xs" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form id="delete-cust-{{ $cust->customer_id }}" action="{{ route('customers.destroy', $cust->customer_id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('delete-cust-{{ $cust->customer_id }}', 'customer')" class="p-2 bg-rose-50 dark:bg-rose-900/40 text-rose-600 dark:text-rose-400 rounded-lg hover:bg-rose-100 text-xs" title="Delete">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400 font-medium">
                                No registered customer accounts yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal for Add/Edit Customer -->
    <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm" x-cloak>
        <div class="bg-white dark:bg-slate-800 w-full max-w-md rounded-3xl p-6 shadow-2xl border border-slate-200 dark:border-slate-700" @click.outside="openModal = false">
            <h3 class="text-lg font-black text-slate-900 dark:text-white mb-4" x-text="editMode ? 'Edit Customer' : 'Add New Customer'"></h3>
            
            <form :action="formAction" method="POST" class="space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Customer Full Name *</label>
                    <input type="text" name="name" x-model="cName" required placeholder="e.g. John Doe" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Phone Number</label>
                    <input type="text" name="phone" x-model="cPhone" placeholder="+1-800-555-0123" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Email Address</label>
                    <input type="email" name="email" x-model="cEmail" placeholder="john@example.com" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Address</label>
                    <textarea name="address" x-model="cAddress" rows="2" placeholder="Street address..." class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="openModal = false" class="px-4 py-2 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-xl text-xs font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold shadow-md">Save Customer</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
