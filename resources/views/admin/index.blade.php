@extends('layouts.app')

@section('title', ($isRootPanel ? 'Admin Root Panel' : 'Admin Merchant Panel') . ' - POS Market Kita')
@section('header_title', $isRootPanel ? 'Admin Root Panel & Manajemen Admin' : 'Admin Panel & Manajemen Merchant')

@section('content')
<div class="space-y-6">

    <!-- Top Admin Header Banner -->
    <div class="glass-card rounded-2xl p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border {{ $isRootPanel ? 'border-amber-500/30 bg-gradient-to-r from-amber-950/40 via-slate-900 to-slate-950' : 'border-purple-500/30 bg-gradient-to-r from-purple-950/40 via-slate-900 to-slate-950' }} shadow-2xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-48 h-48 {{ $isRootPanel ? 'bg-amber-500/10' : 'bg-purple-500/10' }} rounded-full blur-3xl pointer-events-none"></div>
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider {{ $isRootPanel ? 'bg-amber-500/20 text-amber-300 border border-amber-500/40' : 'bg-purple-500/20 text-purple-300 border border-purple-500/40' }}">
                    {{ $isRootPanel ? 'Admin Root Mode' : 'Admin Merchant Mode' }}
                </span>
                <span class="text-xs text-slate-400">Endpoint: <code class="code-font {{ $isRootPanel ? 'text-amber-300' : 'text-purple-300' }}">{{ $isRootPanel ? '/admin-root' : '/admin' }}</code></span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight flex flex-wrap items-center gap-2">
                <span>{{ $isRootPanel ? 'Pusat Kendali Admin Root' : 'Pusat Kendali Administrator' }}</span>
                <span class="text-xs font-semibold px-2 py-0.5 rounded {{ $isRootPanel ? 'bg-amber-500/20 text-amber-300 border border-amber-500/30' : 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' }}">
                    {{ $isRootPanel ? 'Full Root Access' : 'Merchant Management' }}
                </span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1 max-w-2xl">
                @if ($isRootPanel)
                    Kelola seluruh akun pengguna termasuk akun Admin, buat akun Admin baru, serta pantau seluruh produk, transaksi, dan saldo wallet platform secara menyeluruh.
                @else
                    Kelola pengguna yang terdaftar sebagai merchant/penjual beserta produk, transaksi, dan saldo wallet mereka.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 self-stretch md:self-auto justify-end">
            @if (auth()->user()->isAdminRoot())
                @if ($isRootPanel)
                    <a href="{{ route('admin.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-purple-300 hover:text-white bg-purple-950/60 hover:bg-purple-800/60 border border-purple-500/30 transition">
                        Buka Panel Merchant (/admin)
                    </a>
                @else
                    <a href="{{ route('admin.root.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-amber-300 hover:text-white bg-amber-950/60 hover:bg-amber-800/60 border border-amber-500/30 transition">
                        Buka Admin Root (/admin-root)
                    </a>
                @endif
            @endif
            <a href="{{ route('dashboard') }}" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-300 hover:text-white bg-slate-800/80 hover:bg-slate-800 border border-slate-700/60 transition flex items-center space-x-2">
                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>
    </div>

    <!-- System Global KPI Metrics -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
        <!-- Total Users -->
        <div class="glass-card rounded-xl p-4 border border-slate-800/80">
            <div class="flex items-center justify-between text-slate-400 mb-1">
                <span class="text-[11px] font-semibold uppercase tracking-wider">Total Users</span>
                <svg class="w-4 h-4 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div class="text-xl sm:text-2xl font-extrabold text-white">{{ number_format($stats['total_users']) }}</div>
            <div class="text-[10px] text-slate-400 mt-1">
                <span class="text-purple-300 font-bold">{{ $stats['total_admins'] }} Admin</span> &bull; 
                <span class="text-emerald-300 font-bold">{{ $stats['total_sellers'] }} Seller</span>
            </div>
        </div>

        <!-- Total Products -->
        <div class="glass-card rounded-xl p-4 border border-slate-800/80">
            <div class="flex items-center justify-between text-slate-400 mb-1">
                <span class="text-[11px] font-semibold uppercase tracking-wider">Total Produk</span>
                <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <div class="text-xl sm:text-2xl font-extrabold text-white">{{ number_format($stats['total_products']) }}</div>
            <div class="text-[10px] text-emerald-400 mt-1 font-semibold">
                {{ $stats['total_active_products'] }} Produk Aktif
            </div>
        </div>

        <!-- Total Transactions -->
        <div class="glass-card rounded-xl p-4 border border-slate-800/80">
            <div class="flex items-center justify-between text-slate-400 mb-1">
                <span class="text-[11px] font-semibold uppercase tracking-wider">Transaksi</span>
                <svg class="w-4 h-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <div class="text-xl sm:text-2xl font-extrabold text-white">{{ number_format($stats['total_transactions']) }}</div>
            <div class="text-[10px] text-cyan-400 mt-1 font-semibold">
                {{ $stats['total_paid_transactions'] }} Lunas / Paid
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="glass-card rounded-xl p-4 border border-slate-800/80">
            <div class="flex items-center justify-between text-slate-400 mb-1">
                <span class="text-[11px] font-semibold uppercase tracking-wider">Total GMV</span>
                <svg class="w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="text-base sm:text-lg font-extrabold text-amber-400 truncate">
                Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
            </div>
            <div class="text-[10px] text-slate-400 mt-1">Omzet Platform</div>
        </div>

        <!-- Total Wallet Balance -->
        <div class="glass-card rounded-xl p-4 border border-slate-800/80">
            <div class="flex items-center justify-between text-slate-400 mb-1">
                <span class="text-[11px] font-semibold uppercase tracking-wider">Saldo Wallet</span>
                <svg class="w-4 h-4 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
            <div class="text-base sm:text-lg font-extrabold text-purple-300 truncate">
                Rp {{ number_format($stats['total_wallet_balance'], 0, ',', '.') }}
            </div>
            <div class="text-[10px] text-slate-400 mt-1">Saldo Seluruh Penjual</div>
        </div>

        <!-- Total Store Websites -->
        <div class="glass-card rounded-xl p-4 border border-slate-800/80">
            <div class="flex items-center justify-between text-slate-400 mb-1">
                <span class="text-[11px] font-semibold uppercase tracking-wider">Toko Web</span>
                <svg class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                </svg>
            </div>
            <div class="text-xl sm:text-2xl font-extrabold text-white">{{ number_format($stats['total_stores']) }}</div>
            <div class="text-[10px] text-slate-400 mt-1">Toko Terdaftar</div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="border-b border-slate-800 flex items-center space-x-2 sm:space-x-4 overflow-x-auto pb-1 text-xs font-semibold custom-scrollbar">
        <a href="{{ route($routePrefix . '.index', ['tab' => 'users']) }}" class="py-2.5 px-4 rounded-xl flex items-center space-x-2 transition {{ $activeTab === 'users' ? 'bg-purple-600 text-white shadow-md shadow-purple-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span>{{ $isRootPanel ? 'Manajemen Semua User' : 'Manajemen User Merchant' }} ({{ $stats['total_users'] }})</span>
        </a>

        <a href="{{ route($routePrefix . '.index', ['tab' => 'products']) }}" class="py-2.5 px-4 rounded-xl flex items-center space-x-2 transition {{ $activeTab === 'products' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <span>Semua Produk ({{ $stats['total_products'] }})</span>
        </a>

        <a href="{{ route($routePrefix . '.index', ['tab' => 'transactions']) }}" class="py-2.5 px-4 rounded-xl flex items-center space-x-2 transition {{ $activeTab === 'transactions' ? 'bg-cyan-600 text-white shadow-md shadow-cyan-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            <span>Semua Transaksi ({{ $stats['total_transactions'] }})</span>
        </a>

        <a href="{{ route($routePrefix . '.index', ['tab' => 'wallets']) }}" class="py-2.5 px-4 rounded-xl flex items-center space-x-2 transition {{ $activeTab === 'wallets' ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
            </svg>
            <span>Monitoring Saldo Wallet</span>
        </a>

        <a href="{{ route($routePrefix . '.index', ['tab' => 'stores']) }}" class="py-2.5 px-4 rounded-xl flex items-center space-x-2 transition {{ $activeTab === 'stores' ? 'bg-blue-600 text-white shadow-md shadow-blue-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
            </svg>
            <span>Daftar Toko Website ({{ $stats['total_stores'] }})</span>
        </a>
    </div>

    <!-- ========================================== -->
    <!-- TAB 1: MANAJEMEN USER (USER MANAGEMENT)   -->
    <!-- ========================================== -->
    @if ($activeTab === 'users')
    <div class="space-y-4">
        <!-- Search & Filter Bar -->
        <div class="glass-card rounded-2xl p-4 border border-slate-800 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <form action="{{ route($routePrefix . '.index') }}" method="GET" class="flex-1 flex flex-wrap items-center gap-2">
                <input type="hidden" name="tab" value="users">
                <div class="relative flex-1 min-w-[240px]">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" name="search_user" value="{{ request('search_user') }}" placeholder="Cari nama, email, username, id_users, atau toko..." class="w-full pl-9 pr-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-purple-500 transition">
                </div>

                @if ($isRootPanel)
                <select name="role_filter" class="px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-xs text-slate-300 focus:outline-none focus:border-purple-500">
                    <option value="">-- Semua Role --</option>
                    <option value="admin_root" {{ request('role_filter') === 'admin_root' ? 'selected' : '' }}>Admin Root</option>
                    <option value="admin" {{ request('role_filter') === 'admin' ? 'selected' : '' }}>Admin Saja</option>
                    <option value="user" {{ request('role_filter') === 'user' ? 'selected' : '' }}>User/Merchant Saja</option>
                </select>
                @endif

                <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-500 text-white rounded-xl text-xs font-semibold transition">
                    Filter
                </button>
                @if(request('search_user') || request('role_filter'))
                <a href="{{ route($routePrefix . '.index', ['tab' => 'users']) }}" class="px-3 py-2 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-xs transition">
                    Reset
                </a>
                @endif
            </form>
            <div class="flex items-center justify-end gap-3 text-xs text-slate-400">
                <span>Menampilkan <strong>{{ $users->total() }}</strong> pengguna</span>
                @if ($isRootPanel)
                    <button type="button" onclick="openCreateUserModal()" class="px-3.5 py-2 rounded-xl bg-amber-600 hover:bg-amber-500 text-white font-semibold transition shadow-lg shadow-amber-600/20 flex items-center space-x-1.5">
                        <span>+ Tambah Akun Admin / User</span>
                    </button>
                @endif
            </div>
        </div>

        <!-- Users Table -->
        <div class="glass-card rounded-2xl border border-slate-800 overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-900/80 border-b border-slate-800 text-slate-400 font-semibold uppercase tracking-wider">
                            <th class="py-3 px-4">Pengguna</th>
                            <th class="py-3 px-4">Identifier ID</th>
                            <th class="py-3 px-4">Toko Penjual</th>
                            <th class="py-3 px-4">Role</th>
                            <th class="py-3 px-4 text-center">Produk</th>
                            <th class="py-3 px-4 text-center">Transaksi</th>
                            <th class="py-3 px-4 text-right">Saldo Wallet</th>
                            <th class="py-3 px-4 text-center">Aksi Manajemen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($users as $user)
                        <tr class="hover:bg-slate-800/30 transition">
                            <!-- User Name & Email -->
                            <td class="py-3 px-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-xl {{ $user->role === 'admin' ? 'bg-gradient-to-tr from-purple-600 to-indigo-600' : 'bg-gradient-to-tr from-indigo-600 to-cyan-600' }} flex items-center justify-center font-bold text-white shadow">
                                        {{ strtoupper(substr($user->nama, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-white text-sm">{{ $user->nama }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $user->email }}</div>
                                        <div class="text-[10px] code-font text-slate-500 font-mono">@<span>{{ $user->username }}</span></div>
                                    </div>
                                </div>
                            </td>

                            <!-- Identifier & Security Key -->
                            <td class="py-3 px-4 space-y-1">
                                <span class="px-2 py-0.5 rounded text-[10px] code-font font-bold bg-cyan-500/10 text-cyan-300 border border-cyan-500/30 block w-max">
                                    {{ $user->id_users }}
                                </span>
                                <div class="flex items-center space-x-1 text-[10px] text-slate-400">
                                    <span class="truncate max-w-[140px] code-font text-slate-500" title="{{ $user->key }}">
                                        {{ $user->key ? substr($user->key, 0, 16) . '...' : 'Key belum dibuat' }}
                                    </span>
                                </div>
                            </td>

                            <!-- Info Toko -->
                            <td class="py-3 px-4 space-y-0.5">
                                <div class="font-semibold text-slate-200">{{ $user->nama_toko ?: '—' }}</div>
                                @if($user->id_toko)
                                <div class="code-font text-[10px] text-indigo-300 font-bold">{{ $user->id_toko }}</div>
                                @endif
                                <div class="text-[11px] text-amber-300/90 font-mono">Tpl: <span class="bg-amber-400/10 px-1.5 py-0.5 rounded border border-amber-400/20">{{ $user->template }}</span></div>
                            </td>

                            <!-- Role Badge -->
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $user->role === 'admin_root' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/40' : ($user->role === 'admin' ? 'bg-purple-500/20 text-purple-300 border border-purple-500/40' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40') }}">
                                    {{ $user->role }}
                                </span>
                            </td>

                            <!-- Produk Count -->
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-slate-800 text-slate-300">
                                    {{ $user->products_count }}
                                </span>
                            </td>

                            <!-- Transaksi Count -->
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded text-xs font-bold bg-slate-800 text-slate-300">
                                    {{ $user->seller_transactions_count }}
                                </span>
                            </td>

                            <!-- Saldo Wallet -->
                            <td class="py-3 px-4 text-right">
                                <div class="font-bold text-emerald-400">
                                    Rp {{ number_format($user->wallet?->balance ?? 0, 0, ',', '.') }}
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="py-3 px-4">
                                @php
                                    $isTargetOtherAdminRoot = $user->role === 'admin_root' && $user->id !== auth()->id();
                                    $canManageTarget = !($user->role === 'admin_root' && !auth()->user()->isAdminRoot()) && !$isTargetOtherAdminRoot;
                                @endphp
                                @if ($canManageTarget)
                                <div class="flex items-center justify-center space-x-1.5">
                                    <!-- Edit Button -->
                                    <button type="button" onclick="openEditUserModal({{ json_encode($user) }})" class="p-1.5 rounded-lg bg-indigo-500/10 hover:bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 transition" title="Edit Data User">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>

                                    <!-- Regenerate Key Form -->
                                    <form action="{{ route($routePrefix . '.users.regenerate-key', $user) }}" method="POST" onsubmit="return confirm('Generate ulang security key untuk user {{ $user->username }}?')">
                                        @csrf
                                        <button type="submit" class="p-1.5 rounded-lg bg-cyan-500/10 hover:bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 transition" title="Regenerate Security Key">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                            </svg>
                                        </button>
                                    </form>

                                    <!-- Delete Button -->
                                    @if($user->id !== auth()->id())
                                    <form action="{{ route($routePrefix . '.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user {{ $user->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 border border-rose-500/30 transition" title="Hapus User">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                                @else
                                <div class="text-center">
                                    <span class="px-2 py-1 rounded text-[10px] font-semibold bg-slate-800/80 text-slate-400 border border-slate-700/60">
                                        Protected
                                    </span>
                                </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-slate-500">
                                Tidak ada data pengguna yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($users->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $users->links() }}
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- ========================================== -->
    <!-- TAB 2: SEMUA PRODUK (ALL PRODUCTS)        -->
    <!-- ========================================== -->
    @if ($activeTab === 'products')
    <div class="space-y-4">
        <!-- Search & Filter Bar -->
        <div class="glass-card rounded-2xl p-4 border border-slate-800 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <form action="{{ route($routePrefix . '.index') }}" method="GET" class="flex-1 flex flex-wrap items-center gap-2">
                <input type="hidden" name="tab" value="products">
                <div class="relative flex-1 min-w-[240px]">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" name="search_product" value="{{ request('search_product') }}" placeholder="Cari nama produk atau slug..." class="w-full pl-9 pr-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 transition">
                </div>

                <select name="product_status" class="px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-xs text-slate-300 focus:outline-none focus:border-indigo-500">
                    <option value="">-- Semua Status --</option>
                    <option value="1" {{ request('product_status') === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ request('product_status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>

                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-semibold transition">
                    Filter
                </button>
            </form>
            <div class="text-xs text-slate-400 text-right">
                Menampilkan <strong>{{ $products->total() }}</strong> produk
            </div>
        </div>

        <!-- Products Table -->
        <div class="glass-card rounded-2xl border border-slate-800 overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-900/80 border-b border-slate-800 text-slate-400 font-semibold uppercase tracking-wider">
                            <th class="py-3 px-4">Cover & Produk</th>
                            <th class="py-3 px-4">Penjual (Owner)</th>
                            <th class="py-3 px-4">Harga</th>
                            <th class="py-3 px-4">Stok</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-center">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($products as $prod)
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="py-3 px-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 rounded-xl bg-slate-800 border border-slate-700/60 flex items-center justify-center overflow-hidden flex-shrink-0">
                                        @if($prod->image)
                                        <img src="{{ $prod->image }}" alt="{{ $prod->name }}" class="w-full h-full object-cover">
                                        @else
                                        <svg class="w-6 h-6 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-bold text-white text-sm line-clamp-1">{{ $prod->name }}</div>
                                        <div class="text-[11px] code-font text-cyan-300 font-mono">{{ $prod->slug }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-3 px-4">
                                <div class="font-semibold text-slate-200">{{ $prod->user?->nama ?? '—' }}</div>
                                <div class="text-[10px] code-font text-slate-400">{{ $prod->user?->id_users ?? '—' }}</div>
                            </td>

                            <td class="py-3 px-4">
                                <div class="font-bold text-emerald-400">Rp {{ number_format($prod->price, 0, ',', '.') }}</div>
                            </td>

                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded text-[11px] {{ is_null($prod->stock) ? 'bg-cyan-500/10 text-cyan-300' : ($prod->stock > 0 ? 'bg-slate-800 text-slate-300' : 'bg-rose-500/10 text-rose-400') }}">
                                    {{ is_null($prod->stock) ? 'Unlimited' : $prod->stock . ' pcs' }}
                                </span>
                            </td>

                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $prod->is_active ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : 'bg-rose-500/20 text-rose-400 border border-rose-500/40' }}">
                                    {{ $prod->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>

                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center space-x-1.5">
                                    <!-- Toggle Status Form -->
                                    <form action="{{ route($routePrefix . '.products.toggle', $prod) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded-lg text-[10px] font-semibold {{ $prod->is_active ? 'bg-amber-500/10 text-amber-300 hover:bg-amber-500/20 border border-amber-500/30' : 'bg-emerald-500/10 text-emerald-300 hover:bg-emerald-500/20 border border-emerald-500/30' }} transition">
                                            {{ $prod->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <!-- Delete Product Form -->
                                    <form action="{{ route($routePrefix . '.products.destroy', $prod) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $prod->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 border border-rose-500/30 transition" title="Hapus Produk">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-500">
                                Tidak ada data produk yang ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($products->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $products->links() }}
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- ========================================== -->
    <!-- TAB 3: SEMUA TRANSAKSI (ALL TRANSACTIONS) -->
    <!-- ========================================== -->
    @if ($activeTab === 'transactions')
    <div class="space-y-4">
        <!-- Search & Filter Bar -->
        <div class="glass-card rounded-2xl p-4 border border-slate-800 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <form action="{{ route($routePrefix . '.index') }}" method="GET" class="flex-1 flex flex-wrap items-center gap-2">
                <input type="hidden" name="tab" value="transactions">
                <div class="relative flex-1 min-w-[240px]">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" name="search_trx" value="{{ request('search_trx') }}" placeholder="Cari invoice atau email pembeli..." class="w-full pl-9 pr-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-xs text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 transition">
                </div>

                <select name="trx_status" class="px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-xs text-slate-300 focus:outline-none focus:border-cyan-500">
                    <option value="">-- Semua Status --</option>
                    <option value="paid" {{ request('trx_status') === 'paid' ? 'selected' : '' }}>Lunas / Paid</option>
                    <option value="pending" {{ request('trx_status') === 'pending' ? 'selected' : '' }}>Pending / Menunggu</option>
                    <option value="failed" {{ request('trx_status') === 'failed' ? 'selected' : '' }}>Gagal / Expired</option>
                </select>

                <button type="submit" class="px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white rounded-xl text-xs font-semibold transition">
                    Filter
                </button>
            </form>
            <div class="text-xs text-slate-400 text-right">
                Menampilkan <strong>{{ $transactions->total() }}</strong> transaksi
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="glass-card rounded-2xl border border-slate-800 overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-900/80 border-b border-slate-800 text-slate-400 font-semibold uppercase tracking-wider">
                            <th class="py-3 px-4">Invoice</th>
                            <th class="py-3 px-4">Produk Digital</th>
                            <th class="py-3 px-4">Pembeli</th>
                            <th class="py-3 px-4">Penjual (Seller)</th>
                            <th class="py-3 px-4">Total Bayar</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-center">Magic Link Gateway</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($transactions as $trx)
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="py-3 px-4 font-mono">
                                <span class="font-bold text-cyan-300">{{ $trx->invoice_number }}</span>
                                <div class="text-[10px] text-slate-500">{{ $trx->created_at->format('d M Y, H:i') }}</div>
                            </td>

                            <td class="py-3 px-4">
                                <div class="font-semibold text-white line-clamp-1">
                                    {{ $trx->items->first()?->product?->name ?? 'Produk Digital' }}
                                </div>
                            </td>

                            <td class="py-3 px-4">
                                <div class="font-semibold text-slate-200">{{ $trx->buyer_email }}</div>
                                <div class="text-[10px] text-slate-400">{{ $trx->value['customer_name'] ?? 'Guest' }}</div>
                            </td>

                            <td class="py-3 px-4">
                                <div class="font-semibold text-slate-200">{{ $trx->seller?->nama ?? '—' }}</div>
                                <div class="text-[10px] code-font text-slate-400">{{ $trx->seller?->id_users ?? '—' }}</div>
                            </td>

                            <td class="py-3 px-4 font-bold text-emerald-400">
                                Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                            </td>

                            <td class="py-3 px-4 text-center">
                                @if($trx->status === 'paid')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">
                                    Lunas (Paid)
                                </span>
                                @elseif($trx->status === 'pending')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-500/40">
                                    Menunggu Bayar
                                </span>
                                @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-500/20 text-rose-400 border border-rose-500/40">
                                    {{ $trx->status }}
                                </span>
                                @endif
                            </td>

                            <td class="py-3 px-4 text-center">
                                <a href="{{ $trx->getMagicLinkUrl() }}" target="_blank" class="px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-purple-500/10 text-purple-300 hover:bg-purple-500/20 border border-purple-500/30 transition inline-flex items-center space-x-1">
                                    <span>Buka Magic Link</span>
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-slate-500">
                                Tidak ada data transaksi yang ditemukan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $transactions->links() }}
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- ========================================== -->
    <!-- TAB 4: SEMUA WALLET (ALL WALLETS)         -->
    <!-- ========================================== -->
    @if ($activeTab === 'wallets')
    <div class="glass-card rounded-2xl border border-slate-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-900/80 border-b border-slate-800 text-slate-400 font-semibold uppercase tracking-wider">
                        <th class="py-3 px-4">Pengguna / Penjual</th>
                        <th class="py-3 px-4">Identifier ID</th>
                        <th class="py-3 px-4">Rekening Penarikan</th>
                        <th class="py-3 px-4 text-right">Saldo Tersedia</th>
                        <th class="py-3 px-4 text-right">Saldo Pending</th>
                        <th class="py-3 px-4 text-center">Terakhir Update</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($wallets as $wallet)
                    <tr class="hover:bg-slate-800/30 transition">
                        <td class="py-3 px-4 font-semibold text-white">
                            {{ $wallet->user?->nama ?? '—' }}
                            <div class="text-[11px] text-slate-400">{{ $wallet->user?->email }}</div>
                        </td>
                        <td class="py-3 px-4 font-mono text-cyan-300">
                            {{ $wallet->user?->id_users ?? '—' }}
                        </td>
                        <td class="py-3 px-4">
                            @if(!empty($wallet->value['bank_account']))
                                @php $bank = $wallet->value['bank_account']; @endphp
                                <div class="font-semibold text-slate-200">{{ $bank['bank_name'] ?? 'BANK' }} - {{ $bank['account_number'] ?? '' }}</div>
                                <div class="text-[10px] text-slate-400">a.n. {{ $bank['account_name'] ?? '' }}</div>
                            @else
                                <span class="text-slate-500 italic">Belum setting rekening</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right font-bold text-emerald-400 text-sm">
                            Rp {{ number_format($wallet->balance, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-4 text-right font-medium text-amber-300">
                            Rp {{ number_format($wallet->pending_balance, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-4 text-center text-slate-400 text-[11px]">
                            {{ $wallet->updated_at?->diffForHumans() }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-slate-500">
                            Belum ada wallet aktif.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- ========================================== -->
    <!-- TAB 5: SEMUA STORE WEBSITES (ALL STORES)  -->
    <!-- ========================================== -->
    @if ($activeTab === 'stores')
    <div class="glass-card rounded-2xl border border-slate-800 overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-900/80 border-b border-slate-800 text-slate-400 font-semibold uppercase tracking-wider">
                        <th class="py-3 px-4">Nama Toko & Slug</th>
                        <th class="py-3 px-4">Pemilik Toko</th>
                        <th class="py-3 px-4">Domain / Subdomain</th>
                        <th class="py-3 px-4 text-center">Tanggal Dibuat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($stores as $st)
                    <tr class="hover:bg-slate-800/30 transition">
                        <td class="py-3 px-4">
                            <div class="font-bold text-white text-sm">{{ $st->store_name }}</div>
                            <div class="text-[11px] code-font text-cyan-300 font-mono">{{ $st->slug }}</div>
                        </td>
                        <td class="py-3 px-4">
                            <div class="font-semibold text-slate-200">{{ $st->user?->nama ?? '—' }}</div>
                            <div class="text-[10px] code-font text-slate-400">{{ $st->user?->id_users ?? '—' }}</div>
                        </td>
                        <td class="py-3 px-4">
                            <span class="text-slate-300 code-font">{{ $st->domain ?: ($st->subdomain ? $st->subdomain . '.posmarket.id' : '—') }}</span>
                        </td>
                        <td class="py-3 px-4 text-center text-slate-400 text-[11px]">
                            {{ $st->created_at->format('d M Y') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-8 text-slate-500">
                            Belum ada website toko penjual yang terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>

<!-- Modal Edit User Form (Pop-up) -->
<div id="editUserModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm hidden">
    <div class="glass-card rounded-2xl w-full max-w-lg p-6 border border-slate-700/80 shadow-2xl space-y-4">
        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <h3 class="text-base font-bold text-white flex items-center space-x-2">
                <svg class="w-5 h-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>Edit Data Pengguna</span>
            </h3>
            <button type="button" onclick="closeEditUserModal()" class="text-slate-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="editUserForm" method="POST" action="" class="space-y-3.5 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-300 font-semibold mb-1">Nama Lengkap</label>
                    <input type="text" id="edit_nama" name="nama" required class="w-full px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-slate-300 font-semibold mb-1">Email</label>
                    <input type="email" id="edit_email" name="email" required class="w-full px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-white focus:outline-none focus:border-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-300 font-semibold mb-1">Username</label>
                    <input type="text" id="edit_username" name="username" required class="w-full px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-slate-300 font-semibold mb-1">Role Akun</label>
                    <select id="edit_role" name="role" required class="w-full px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-white focus:outline-none focus:border-indigo-500">
                        <option value="user">User (Penjual / Merchant)</option>
                        <option value="admin">Admin (Administrator)</option>
                        <option value="admin_root" id="edit_role_admin_root" class="hidden">Admin Root</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-300 font-semibold mb-1">Nama Toko</label>
                    <input type="text" id="edit_nama_toko" name="nama_toko" class="w-full px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-white focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-slate-300 font-semibold mb-1">ID Toko (POSM-XXXXX)</label>
                    <input type="text" id="edit_id_toko" name="id_toko" class="w-full px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-white focus:outline-none focus:border-indigo-500">
                </div>
            </div>

            <div>
                <label class="block text-slate-300 font-semibold mb-1">Kode Template Website <span class="text-amber-400 text-xs font-normal">(Disimpan di kolom JSON value['template'])</span></label>
                <input type="text" id="edit_template" name="template" placeholder="Contoh: TPL-01, modern, minimalist" class="w-full px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-white font-mono text-sm focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-slate-300 font-semibold mb-1">Password Baru <span class="text-slate-500 font-normal">(Kosongkan jika tidak ingin diubah)</span></label>
                <input type="password" name="password" placeholder="Minimal 6 karakter" class="w-full px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-white focus:outline-none focus:border-indigo-500">
            </div>

            <div class="pt-2 flex items-center justify-end space-x-2 border-t border-slate-800">
                <button type="button" onclick="closeEditUserModal()" class="px-4 py-2 rounded-xl text-slate-300 hover:text-white bg-slate-800 transition">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl text-white font-semibold bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 transition shadow-lg shadow-indigo-600/30">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@if ($isRootPanel)
<!-- Modal Tambah Akun Admin / User (Khusus Admin Root) -->
<div id="createUserModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm hidden">
    <div class="glass-card rounded-2xl w-full max-w-lg p-6 border border-amber-500/40 shadow-2xl space-y-4">
        <div class="flex items-center justify-between border-b border-slate-800 pb-3">
            <h3 class="text-base font-bold text-white flex items-center space-x-2">
                <span class="text-amber-400">+</span>
                <span>Tambah Akun Admin / User Baru</span>
            </h3>
            <button type="button" onclick="closeCreateUserModal()" class="text-slate-400 hover:text-white">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.root.users.store') }}" class="space-y-3.5 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-300 font-semibold mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" required class="w-full px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-white focus:outline-none focus:border-amber-500">
                </div>
                <div>
                    <label class="block text-slate-300 font-semibold mb-1">Email</label>
                    <input type="email" name="email" required class="w-full px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-white focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-300 font-semibold mb-1">Username</label>
                    <input type="text" name="username" required class="w-full px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-white focus:outline-none focus:border-amber-500">
                </div>
                <div>
                    <label class="block text-slate-300 font-semibold mb-1">Role Akun</label>
                    <select name="role" required class="w-full px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-white focus:outline-none focus:border-amber-500">
                        <option value="admin">Admin (Administrator)</option>
                        <option value="user">User (Merchant)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-slate-300 font-semibold mb-1">Nama Toko (Opsional)</label>
                    <input type="text" name="nama_toko" class="w-full px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-white focus:outline-none focus:border-amber-500">
                </div>
                <div>
                    <label class="block text-slate-300 font-semibold mb-1">Password</label>
                    <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full px-3 py-2 bg-slate-900 border border-slate-700/80 rounded-xl text-white focus:outline-none focus:border-amber-500">
                </div>
            </div>

            <div class="pt-2 flex items-center justify-end space-x-2 border-t border-slate-800">
                <button type="button" onclick="closeCreateUserModal()" class="px-4 py-2 rounded-xl text-slate-300 hover:text-white bg-slate-800 transition">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl text-white font-semibold bg-amber-600 hover:bg-amber-500 transition shadow-lg shadow-amber-600/30">Buat Akun</button>
            </div>
        </form>
    </div>
</div>
@endif

<script>
    const userActionBaseUrl = "{{ $isRootPanel ? url('/admin-root/users') : url('/admin/users') }}";

    function openCreateUserModal() {
        const modal = document.getElementById('createUserModal');
        if (modal) modal.classList.remove('hidden');
    }

    function closeCreateUserModal() {
        const modal = document.getElementById('createUserModal');
        if (modal) modal.classList.add('hidden');
    }

    function openEditUserModal(user) {
        document.getElementById('edit_nama').value = user.nama || '';
        document.getElementById('edit_email').value = user.email || '';
        document.getElementById('edit_username').value = user.username || '';

        const rootOpt = document.getElementById('edit_role_admin_root');
        if (rootOpt) {
            rootOpt.classList.toggle('hidden', user.role !== 'admin_root');
        }
        document.getElementById('edit_role').value = user.role || 'user';
        document.getElementById('edit_nama_toko').value = user.nama_toko || '';
        document.getElementById('edit_id_toko').value = user.id_toko || '';
        document.getElementById('edit_template').value = (user.value && (user.value.template || user.value.template_code)) ? (user.value.template || user.value.template_code) : (user.template || 'default');
        
        document.getElementById('editUserForm').action = userActionBaseUrl + '/' + user.id;
        document.getElementById('editUserModal').classList.remove('hidden');
    }

    function closeEditUserModal() {
        document.getElementById('editUserModal').classList.add('hidden');
    }
</script>
@endsection
