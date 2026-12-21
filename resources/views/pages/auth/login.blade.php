@extends('layouts.app')

@section('title', 'Masuk Akun ZEEN PRIVÉ | ZEEN PARFUM')

@section('content')
<div class="max-w-md mx-auto px-6 py-16">
    <div class="text-center mb-8">
        <span class="text-[10px] uppercase tracking-[0.3em] text-luxury-bronze font-semibold block mb-2">
            <i class="fa-regular fa-gem mr-1"></i> ZEEN PRIVÉ
        </span>
        <h1 class="font-serif-luxury text-3xl font-bold text-black">Masuk ke Akun Anda</h1>
        <p class="text-xs text-neutral-500 mt-2">
            Pantau riwayat transaksi, lacak pesanan secara langsung, dan nikmati checkout lebih cepat.
        </p>
    </div>

    <div class="border border-neutral-200 bg-white p-8 shadow-sm">
        @if($errors->any())
            <div class="mb-5 bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('customer.login.submit') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="nama@email.com"
                       class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white transition">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Password</label>
                <input type="password" name="password" required
                       placeholder="Masukkan password Anda"
                       class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white transition">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center space-x-2 text-neutral-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-neutral-300 text-black focus:ring-black">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('tracking.index') }}" class="text-neutral-500 hover:text-black underline underline-offset-4">
                    Lacak tanpa login
                </a>
            </div>

            <button type="submit"
                    class="w-full bg-black hover:bg-neutral-800 text-white text-xs font-bold uppercase tracking-[0.2em] py-3.5 transition">
                MASUK SEKARANG
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-neutral-100 text-center text-xs text-neutral-500">
            Belum memiliki akun ZEEN PRIVÉ?
            <a href="{{ route('customer.register') }}" class="font-bold text-black underline underline-offset-4 ml-1 hover:opacity-70">
                Daftar Gratis
            </a>
        </div>
    </div>
</div>
@endsection
