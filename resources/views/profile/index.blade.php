@extends('layouts.app')

@section('title', 'User Profile')

@section('content')
<div class="max-w-2xl mx-auto space-y-6" x-data="{ changePass: false }">

    <div class="flex items-center justify-between bg-white dark:bg-slate-800/80 p-6 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <div>
            <h1 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight flex items-center gap-3">
                <i class="fa-solid fa-user-gear text-blue-500"></i>
                <span>Account Profile</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Manage user account credentials and security password</p>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800/80 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-sm">
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Username -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Username *</label>
                <input type="text" name="username" required value="{{ old('username', $user->username ?? session('username')) }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <!-- Role Badge -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Assigned Role</label>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 font-extrabold text-xs capitalize">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>{{ $user->role ?? session('role', 'Staff') }}</span>
                </div>
            </div>

            <!-- Password Toggle Section -->
            <div class="pt-4 border-t border-slate-100 dark:border-slate-700">
                <button type="button" @click="changePass = !changePass" class="text-xs font-bold text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-2">
                    <i class="fa-solid fa-key"></i>
                    <span x-text="changePass ? 'Cancel Password Change' : 'Change Password'"></span>
                </button>
            </div>

            <div x-show="changePass" x-cloak class="space-y-4 pt-2" x-transition>
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Current Password</label>
                    <input type="password" name="current_password" placeholder="Enter current password" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">New Password</label>
                        <input type="password" name="new_password" placeholder="Minimum 6 characters" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" placeholder="Repeat new password" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-bold rounded-xl text-xs shadow-md transition">
                    Update Profile
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
