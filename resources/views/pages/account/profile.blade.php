@extends('pages.account.layout')

@section('title', 'Profil & Alamat | ZEEN PARFUM')

@section('account_content')
@if($errors->any())
    <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-xs space-y-1">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<!-- Profile & Default Shipping Address -->
<div class="border border-neutral-200 bg-white p-6 md:p-8">
    <div class="pb-4 mb-6 border-b border-neutral-100">
        <h2 class="font-serif-luxury text-xl font-bold text-black">Profil & Alamat Pengiriman Utama</h2>
        <p class="text-xs text-neutral-500 mt-0.5">Data ini akan otomatis terisi saat Anda melakukan checkout.</p>
    </div>

    <form action="{{ route('account.profile.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Email Akun</label>
                <input type="email" value="{{ $user->email }}" disabled
                       class="w-full bg-neutral-100 border border-neutral-200 text-xs px-4 py-3 text-neutral-500 cursor-not-allowed">
            </div>
        </div>

        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Nomor WhatsApp / HP</label>
            <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="081234567890"
                   class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white">
        </div>

        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Alamat Lengkap & Patokan</label>
            <textarea name="address" rows="3" placeholder="Jl. Senopati No. 88, RT 01 / RW 02, Kebayoran Baru"
                      class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white">{{ old('address', $user->address) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Kota / Kabupaten</label>
                <input type="text" name="city" value="{{ old('city', $user->city) }}" placeholder="Jakarta Selatan"
                       class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Provinsi</label>
                <input type="text" name="province" value="{{ old('province', $user->province) }}" placeholder="DKI Jakarta"
                       class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Kode Pos</label>
                <input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" placeholder="12190"
                       class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white">
            </div>
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="bg-black hover:bg-neutral-800 text-white text-xs font-bold uppercase tracking-[0.18em] px-7 py-3 transition">
                Simpan Profil & Alamat
            </button>
        </div>
    </form>
</div>

<!-- Change Password -->
<div class="border border-neutral-200 bg-white p-6 md:p-8">
    <div class="pb-4 mb-6 border-b border-neutral-100">
        <h2 class="font-serif-luxury text-xl font-bold text-black">Ubah Password</h2>
        <p class="text-xs text-neutral-500 mt-0.5">Gunakan password minimal 6 karakter untuk menjaga keamanan akun.</p>
    </div>

    <form action="{{ route('account.password.update') }}" method="POST" class="space-y-4 max-w-lg">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Password Saat Ini *</label>
            <input type="password" name="current_password" required
                   class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Password Baru *</label>
                <input type="password" name="password" required
                       class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-black mb-1.5">Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" required
                       class="w-full bg-neutral-50 border border-neutral-300 text-xs px-4 py-3 focus:outline-none focus:border-black focus:bg-white">
            </div>
        </div>
        <div class="pt-2">
            <button type="submit"
                    class="border border-black text-black hover:bg-black hover:text-white text-xs font-bold uppercase tracking-[0.18em] px-7 py-3 transition">
                Perbarui Password
            </button>
        </div>
    </form>
</div>
@endsection
