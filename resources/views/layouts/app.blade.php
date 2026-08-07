<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: true, darkMode: false }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pharmacy ERP System - @yield('title', 'Dashboard')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#2563eb',
                            600: '#1d4ed8',
                            700: '#1e40af',
                        },
                        slateDark: '#0f172a',
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome 6 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        .glass-header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
        }
        .dark .glass-header {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(12px);
        }
        .gradient-card {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(0,0,0,0.05);
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(100,116,139,0.3);
            border-radius: 4px;
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 font-sans antialiased min-h-screen transition-colors duration-300">

    <div class="flex h-screen overflow-hidden">
        
        <!-- SIDEBAR -->
        <aside 
            :class="sidebarOpen ? 'w-64' : 'w-20'" 
            class="bg-slate-900 text-slate-300 flex flex-col transition-all duration-300 z-30 shadow-2xl relative"
        >
            <!-- Logo & Brand -->
            <div class="h-16 flex items-center justify-between px-4 border-b border-slate-800">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-cyan-400 flex items-center justify-center text-white shadow-lg shadow-blue-500/30 shrink-0">
                        <i class="fa-solid fa-capsules text-xl"></i>
                    </div>
                    <span x-show="sidebarOpen" x-transition class="font-extrabold text-lg text-white tracking-wide whitespace-nowrap">
                        Pharm<span class="text-blue-500">ERP</span>
                    </span>
                </a>
                <button @click="sidebarOpen = !sidebarOpen" class="text-slate-400 hover:text-white transition p-1.5 rounded-lg hover:bg-slate-800">
                    <i class="fa-solid" :class="sidebarOpen ? 'fa-angle-left' : 'fa-angle-right'"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <div class="flex-1 overflow-y-auto custom-scrollbar px-3 py-4 space-y-1.5">
                <div x-show="sidebarOpen" class="text-xs font-bold text-slate-500 uppercase tracking-wider px-3 mb-2">Main Menu</div>

                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 hover:text-white text-slate-400' }}">
                    <i class="fa-solid fa-chart-line text-lg w-5 text-center"></i>
                    <span x-show="sidebarOpen" class="whitespace-nowrap">Dashboard</span>
                </a>

                <!-- Medicines -->
                <a href="{{ route('medicines.index') }}" class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('medicines.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 hover:text-white text-slate-400' }}">
                    <i class="fa-solid fa-pills text-lg w-5 text-center"></i>
                    <span x-show="sidebarOpen" class="whitespace-nowrap">Medicines</span>
                </a>

                <!-- Categories -->
                <a href="{{ route('categories.index') }}" class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('categories.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 hover:text-white text-slate-400' }}">
                    <i class="fa-solid fa-tags text-lg w-5 text-center"></i>
                    <span x-show="sidebarOpen" class="whitespace-nowrap">Categories</span>
                </a>

                <!-- Sales -->
                <a href="{{ route('sales.index') }}" class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('sales.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 hover:text-white text-slate-400' }}">
                    <i class="fa-solid fa-cash-register text-lg w-5 text-center"></i>
                    <span x-show="sidebarOpen" class="whitespace-nowrap flex items-center justify-between w-full">
                        <span>Sales POS</span>
                        <span class="text-xs bg-emerald-500/20 text-emerald-400 px-2 py-0.5 rounded-full font-bold">POS</span>
                    </span>
                </a>

                <!-- Purchases -->
                <a href="{{ route('purchases.index') }}" class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('purchases.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 hover:text-white text-slate-400' }}">
                    <i class="fa-solid fa-truck-ramp-box text-lg w-5 text-center"></i>
                    <span x-show="sidebarOpen" class="whitespace-nowrap">Purchases</span>
                </a>

                <!-- Suppliers -->
                <a href="{{ route('suppliers.index') }}" class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('suppliers.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 hover:text-white text-slate-400' }}">
                    <i class="fa-solid fa-building-user text-lg w-5 text-center"></i>
                    <span x-show="sidebarOpen" class="whitespace-nowrap">Suppliers</span>
                </a>

                <!-- Customers -->
                <a href="{{ route('customers.index') }}" class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('customers.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 hover:text-white text-slate-400' }}">
                    <i class="fa-solid fa-users text-lg w-5 text-center"></i>
                    <span x-show="sidebarOpen" class="whitespace-nowrap">Customers</span>
                </a>

                <div x-show="sidebarOpen" class="text-xs font-bold text-slate-500 uppercase tracking-wider px-3 pt-4 mb-2">Analytics & System</div>

                <!-- Reports Dropdown / Links -->
                <a href="{{ route('reports.index') }}" class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('reports.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 hover:text-white text-slate-400' }}">
                    <i class="fa-solid fa-file-invoice-dollar text-lg w-5 text-center"></i>
                    <span x-show="sidebarOpen" class="whitespace-nowrap">Reports</span>
                </a>

                <!-- Settings -->
                <a href="{{ route('settings.index') }}" class="flex items-center gap-3.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('settings.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'hover:bg-slate-800 hover:text-white text-slate-400' }}">
                    <i class="fa-solid fa-sliders text-lg w-5 text-center"></i>
                    <span x-show="sidebarOpen" class="whitespace-nowrap">Settings</span>
                </a>
            </div>

            <!-- User Profile Quick Bar -->
            <div class="p-3 border-t border-slate-800 bg-slate-950/40">
                <a href="{{ route('profile.show') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-slate-800 transition">
                    <div class="w-9 h-9 rounded-lg bg-blue-500/20 text-blue-400 flex items-center justify-center font-bold text-sm shrink-0 border border-blue-500/30">
                        {{ strtoupper(substr(session('username', 'U'), 0, 2)) }}
                    </div>
                    <div x-show="sidebarOpen" class="overflow-hidden">
                        <div class="text-sm font-bold text-white truncate">{{ session('username', 'User') }}</div>
                        <div class="text-xs text-blue-400 capitalize font-medium">{{ session('role', 'Staff') }}</div>
                    </div>
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            
            <!-- STICKY NAVBAR -->
            <header class="glass-header border-b border-slate-200 dark:border-slate-800 sticky top-0 z-20 h-16 flex items-center justify-between px-6">
                <!-- Search bar -->
                <div class="flex items-center gap-4 flex-1 max-w-md">
                    <form action="{{ route('medicines.index') }}" method="GET" class="relative w-full">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Quick search medicines, barcode, batch..." 
                            class="w-full pl-10 pr-4 py-2 text-sm bg-slate-100 dark:bg-slate-800 border-none rounded-xl focus:ring-2 focus:ring-blue-500 outline-none text-slate-700 dark:text-slate-200 placeholder-slate-400 transition"
                        >
                    </form>
                </div>

                <!-- Right Action Icons -->
                <div class="flex items-center gap-4">
                    <!-- POS Quick Button -->
                    <a href="{{ route('sales.create') }}" class="hidden sm:flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white px-3.5 py-2 rounded-xl font-bold text-xs shadow-md shadow-emerald-500/20 transition">
                        <i class="fa-solid fa-plus-circle"></i>
                        <span>New Sale (POS)</span>
                    </a>

                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode" class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center transition">
                        <i class="fa-solid" :class="darkMode ? 'fa-sun text-amber-400' : 'fa-moon text-indigo-500'"></i>
                    </button>

                    <!-- Notifications -->
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center relative transition">
                            <i class="fa-solid fa-bell text-slate-500 dark:text-slate-400"></i>
                            <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-rose-500 rounded-full animate-ping"></span>
                            <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-rose-500 rounded-full"></span>
                        </button>
                        
                        <div x-show="open" @click.outside="open = false" x-cloak x-transition class="absolute right-0 mt-3 w-80 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700 p-4 z-50">
                            <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-700 mb-3">
                                <span class="font-bold text-sm text-slate-800 dark:text-white">Notifications</span>
                                <span class="text-xs bg-blue-100 text-blue-600 dark:bg-blue-900/40 dark:text-blue-400 font-bold px-2 py-0.5 rounded-full">System Live</span>
                            </div>
                            <div class="space-y-3 text-xs">
                                <a href="{{ route('reports.expired') }}" class="flex items-start gap-3 p-2 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700/50 transition">
                                    <div class="w-8 h-8 rounded-lg bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-800 dark:text-slate-200">Stock & Expiry Check</div>
                                        <div class="text-slate-400 mt-0.5">Automated inventory alerts active.</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- User Menu Dropdown -->
                    <div x-data="{ userMenu: false }" class="relative">
                        <button @click="userMenu = !userMenu" class="flex items-center gap-3 p-1 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold flex items-center justify-center text-sm shadow-md">
                                {{ strtoupper(substr(session('username', 'A'), 0, 1)) }}
                            </div>
                            <span class="hidden md:block font-bold text-sm text-slate-700 dark:text-slate-200">
                                {{ session('username', 'Account') }}
                            </span>
                            <i class="fa-solid fa-chevron-down text-xs text-slate-400 hidden md:block"></i>
                        </button>

                        <div x-show="userMenu" @click.outside="userMenu = false" x-cloak x-transition class="absolute right-0 mt-3 w-56 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-700 py-2 z-50">
                            <div class="px-4 py-2.5 border-b border-slate-100 dark:border-slate-700">
                                <p class="text-xs text-slate-400">Signed in as</p>
                                <p class="text-sm font-bold text-slate-800 dark:text-white truncate">{{ session('username') }}</p>
                            </div>
                            <a href="{{ route('profile.show') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50">
                                <i class="fa-solid fa-user-gear text-slate-400"></i> Account Profile
                            </a>
                            <a href="{{ route('settings.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50">
                                <i class="fa-solid fa-sliders text-slate-400"></i> ERP Settings
                            </a>
                            <div class="border-t border-slate-100 dark:border-slate-700 my-1"></div>
                            <a href="{{ route('logout') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/30">
                                <i class="fa-solid fa-right-from-bracket"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- DYNAMIC VIEW BODY -->
            <main class="flex-1 overflow-y-auto p-6 custom-scrollbar">
                @yield('content')
            </main>

            <!-- FOOTER -->
            <footer class="px-6 py-3 border-t border-slate-200 dark:border-slate-800 text-xs text-slate-400 flex flex-col sm:flex-row items-center justify-between gap-2 bg-white/50 dark:bg-slate-900/50">
                <div>&copy; {{ date('Y') }} Pharmacy ERP System. Enterprise Edition.</div>
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-500"></span> System Operational</span>
                    <span>v2.5.0</span>
                </div>
            </footer>
        </div>
    </div>

    <!-- FLASH SWEETALERT NOTIFICATIONS -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: "{{ session('success') }}",
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true,
                    background: '#0f172a',
                    color: '#fff'
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Attention',
                    text: "{{ session('error') }}",
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true,
                    background: '#0f172a',
                    color: '#fff'
                });
            @endif
        });

        function confirmDelete(formId, itemName = 'item') {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you really want to delete this " + itemName + "? This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                background: '#0f172a',
                color: '#fff'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>