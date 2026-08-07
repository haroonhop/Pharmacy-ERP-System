@extends('layouts.app')

@section('title', 'Medicine Categories')

@section('content')
<div class="space-y-6" x-data="{ openModal: false, editMode: false, formAction: '{{ route('categories.store') }}', catName: '', catDesc: '', catId: null }">

    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-tags text-blue-500"></i>
                <span>Medicine Categories</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Organize pharmaceutical products by therapeutic category</p>
        </div>

        <button @click="openModal = true; editMode = false; catName = ''; catDesc = ''; formAction = '{{ route('categories.store') }}'" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white font-bold px-5 py-3 rounded-2xl text-xs shadow-lg shadow-blue-600/30 transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>Add New Category</span>
        </button>
    </div>

    <!-- Categories Grid / Table -->
    <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 text-[11px] font-extrabold uppercase text-slate-400 border-b border-slate-100 dark:border-slate-700/80">
                        <th class="py-4 px-6">Category ID</th>
                        <th class="py-4 px-6">Category Name</th>
                        <th class="py-4 px-6">Description</th>
                        <th class="py-4 px-6">Assigned Medicines</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs font-medium">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition">
                            <td class="py-4 px-6 font-extrabold text-slate-900 dark:text-white">
                                #CAT-{{ $category->category_id }}
                            </td>
                            <td class="py-4 px-6 font-bold text-blue-600 dark:text-blue-400">
                                {{ $category->name }}
                            </td>
                            <td class="py-4 px-6 text-slate-500">
                                {{ $category->description ?? 'No description' }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 px-2.5 py-1 rounded-full text-[11px] font-bold">
                                    {{ $category->medicines_count }} Items
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <button @click="openModal = true; editMode = true; catId = {{ $category->category_id }}; catName = '{{ addslashes($category->name) }}'; catDesc = '{{ addslashes($category->description ?? '') }}'; formAction = '{{ route('categories.update', $category->category_id) }}'" class="p-2 bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-100 text-xs" title="Edit">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form id="delete-cat-{{ $category->category_id }}" action="{{ route('categories.destroy', $category->category_id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('delete-cat-{{ $category->category_id }}', 'category')" class="p-2 bg-rose-50 dark:bg-rose-900/40 text-rose-600 dark:text-rose-400 rounded-lg hover:bg-rose-100 text-xs" title="Delete">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 font-medium">
                                No medicine categories created yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal for Add/Edit Category -->
    <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm" x-cloak>
        <div class="bg-white dark:bg-slate-800 w-full max-w-md rounded-3xl p-6 shadow-2xl border border-slate-200 dark:border-slate-700" @click.outside="openModal = false">
            <h3 class="text-lg font-black text-slate-900 dark:text-white mb-4" x-text="editMode ? 'Edit Category' : 'Add New Category'"></h3>
            
            <form :action="formAction" method="POST" class="space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Category Name *</label>
                    <input type="text" name="name" x-model="catName" required placeholder="e.g. Antibiotics" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Description</label>
                    <textarea name="description" x-model="catDesc" rows="3" placeholder="Category notes..." class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="openModal = false" class="px-4 py-2 bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 rounded-xl text-xs font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-bold shadow-md">Save Category</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
