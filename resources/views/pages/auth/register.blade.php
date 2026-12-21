@extends('layouts.app')

@section('title', 'Daftar Akun ZEEN PRIVÉ | ZEEN PARFUM')

@section('content')
<div class="max-w-md mx-auto px-6 py-14">
    <div class="text-center mb-8">
        <span class="text-[10px] uppercase tracking-[0.3em] text-luxury-bronze font-semibold block mb-2">
            <i class="fa-regular fa-gem mr-1"></i> KEANGGOTAAN GRATIS
        </span>
        <h1 class="font-serif-luxury text-3xl font-bold text-black">Buat Akun Pelanggan</h1>
        <p class="text-xs text-neutral-500 mt-2">
            Simpan alamat pengiriman, pantau semua pesanan, dan bagikan ulasan koleksi favorit Anda.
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

        <form action="{{ route('customer.register.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                       placeholder="Contoh: Amanda Putri"
                       class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white transition">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Alamat Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       placeholder="nama@email.com"
                       class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white transition">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Nomor WhatsApp / HP *</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" required
                       placeholder="081234567890"
                       class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Password *</label>
                    <input type="password" name="password" required
                           placeholder="Minimal 6 karakter"
                           class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Ulangi Password *</label>
                    <input type="password" name="password_confirmation" required
                           placeholder="Konfirmasi password"
                           class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white transition">
                </div>
            </div>

            <p class="text-[10px] text-neutral-400 leading-relaxed">
                Jika Anda pernah berbelanja sebagai tamu dengan email yang sama, pesanan tersebut akan otomatis terhubung ke akun ini.
            </p>

            <button type="submit"
                    class="w-full bg-black hover:bg-neutral-800 text-white text-xs font-bold uppercase tracking-[0.2em] py-3.5 transition mt-2">
                DAFTAR AKUN
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-neutral-100 text-center text-xs text-neutral-500">
            Sudah punya akun?
            <a href="{{ route('customer.login') }}" class="font-bold text-black underline underline-offset-4 ml-1 hover:opacity-70">
                Masuk di sini
            </a>
        </div>
    </div>
</div>
@endsection
