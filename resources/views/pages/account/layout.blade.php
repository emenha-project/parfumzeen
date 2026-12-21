@extends('layouts.app')

@section('content')
<section class="bg-black text-white py-10 px-6">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="text-[10px] uppercase tracking-[0.3em] text-luxury-gold font-semibold block mb-1">
                <i class="fa-regular fa-gem mr-1"></i> ZEEN PRIVÉ MEMBER
            </span>
            <h1 class="font-serif-luxury text-2xl md:text-3xl font-bold">{{ auth()->user()->name }}</h1>
            <p class="text-xs text-neutral-400 mt-1">{{ auth()->user()->email }}</p>
        </div>
        <a href="{{ route('products.index') }}"
           class="inline-flex items-center justify-center border border-white/30 hover:border-white text-white text-[11px] font-bold uppercase tracking-widest px-5 py-2.5 transition">
            <i class="fa-solid fa-bag-shopping mr-2 text-xs"></i> Belanja Lagi
        </a>
    </div>
</section>

<div class="max-w-7xl mx-auto px-6 py-10">
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-xs flex items-center justify-between">
            <span><i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-xs flex items-center justify-between">
            <span><i class="fa-solid fa-circle-exclamation mr-2 text-rose-600"></i>{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900">&times;</button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Sidebar Navigation -->
        <aside class="lg:col-span-3 border border-neutral-200 bg-white">
            <nav class="divide-y divide-neutral-100 text-xs font-semibold uppercase tracking-wider">
                <a href="{{ route('account.dashboard') }}"
                   class="flex items-center space-x-3 px-5 py-4 transition {{ request()->routeIs('account.dashboard') ? 'bg-black text-white' : 'text-neutral-700 hover:bg-neutral-50 hover:text-black' }}">
                    <i class="fa-solid fa-house w-4 text-center"></i>
                    <span>Ringkasan Akun</span>
                </a>
                <a href="{{ route('account.orders.index') }}"
                   class="flex items-center space-x-3 px-5 py-4 transition {{ request()->routeIs('account.orders.*') ? 'bg-black text-white' : 'text-neutral-700 hover:bg-neutral-50 hover:text-black' }}">
                    <i class="fa-solid fa-box w-4 text-center"></i>
                    <span>Pesanan & Tracking</span>
                </a>
                <a href="{{ route('account.profile') }}"
                   class="flex items-center space-x-3 px-5 py-4 transition {{ request()->routeIs('account.profile') ? 'bg-black text-white' : 'text-neutral-700 hover:bg-neutral-50 hover:text-black' }}">
                    <i class="fa-regular fa-user w-4 text-center"></i>
                    <span>Profil & Alamat</span>
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center space-x-3 px-5 py-4 text-amber-700 hover:bg-amber-50 transition">
                        <i class="fa-solid fa-gauge-high w-4 text-center"></i>
                        <span>Panel Admin</span>
                    </a>
                @endif
                <form action="{{ route('customer.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 px-5 py-4 text-rose-600 hover:bg-rose-50 transition text-left uppercase tracking-wider font-semibold text-xs">
                        <i class="fa-solid fa-right-from-bracket w-4 text-center"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Account Content -->
        <div class="lg:col-span-9 space-y-6">
            @yield('account_content')
        </div>
    </div>
</div>
@endsection
