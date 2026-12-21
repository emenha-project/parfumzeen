@extends('pages.account.layout')

@section('title', 'Ringkasan Akun | ZEEN PARFUM')

@section('account_content')
<!-- Stats Row -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div class="border border-neutral-200 bg-white p-5">
        <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-bold block">Total Pesanan</span>
        <span class="font-serif-luxury text-3xl font-bold text-black mt-1 block">{{ $stats['total_orders'] }}</span>
    </div>
    <div class="border border-neutral-200 bg-white p-5">
        <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-bold block">Sedang Diproses</span>
        <span class="font-serif-luxury text-3xl font-bold text-amber-600 mt-1 block">{{ $stats['active_orders'] }}</span>
    </div>
    <div class="border border-neutral-200 bg-white p-5">
        <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-bold block">Selesai Diterima</span>
        <span class="font-serif-luxury text-3xl font-bold text-emerald-700 mt-1 block">{{ $stats['delivered_orders'] }}</span>
    </div>
    <div class="border border-neutral-200 bg-white p-5">
        <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-bold block">Total Belanja</span>
        <span class="font-sans text-lg font-bold text-black mt-2 block">Rp {{ number_format($stats['total_spent'], 0, ',', '.') }}</span>
    </div>
</div>

<!-- Saved Address Quick Card -->
<div class="border border-neutral-200 bg-neutral-50 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="text-xs space-y-1">
        <span class="text-[10px] uppercase tracking-widest text-neutral-500 font-bold block">Alamat Pengiriman Utama</span>
        @if($user->address)
            <p class="font-semibold text-black">{{ $user->name }} @if($user->phone)<span class="text-neutral-500 font-normal">• {{ $user->phone }}</span>@endif</p>
            <p class="text-neutral-600">{{ $user->address }}, {{ $user->city }}@if($user->province), {{ $user->province }}@endif @if($user->postal_code){{ $user->postal_code }}@endif</p>
        @else
            <p class="text-neutral-500">Belum ada alamat tersimpan. Lengkapi profil agar checkout selanjutnya otomatis terisi.</p>
        @endif
    </div>
    <a href="{{ route('account.profile') }}"
       class="border border-black text-black hover:bg-black hover:text-white text-[10px] font-bold uppercase tracking-widest px-4 py-2 transition shrink-0 text-center">
        {{ $user->address ? 'Ubah Alamat' : 'Lengkapi Alamat' }}
    </a>
</div>

<!-- Recent Orders -->
<div class="border border-neutral-200 bg-white">
    <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between">
        <h2 class="font-serif-luxury text-lg font-bold text-black">Transaksi Terbaru</h2>
        <a href="{{ route('account.orders.index') }}" class="text-[11px] font-bold uppercase tracking-wider text-black hover:underline underline-offset-4">
            Lihat Semua &rarr;
        </a>
    </div>

    @if($recentOrders->isEmpty())
        <div class="p-10 text-center space-y-4">
            <div class="w-12 h-12 rounded-full bg-neutral-100 text-neutral-400 flex items-center justify-center mx-auto">
                <i class="fa-solid fa-bag-shopping text-lg"></i>
            </div>
            <p class="text-xs text-neutral-500">Anda belum memiliki transaksi. Mulai jelajahi koleksi wewangian ZEEN.</p>
            <a href="{{ route('products.index') }}"
               class="inline-block bg-black text-white text-[11px] font-bold uppercase tracking-widest px-6 py-3 hover:bg-neutral-800 transition">
                Lihat Koleksi Parfum
            </a>
        </div>
    @else
        <div class="divide-y divide-neutral-100">
            @foreach($recentOrders as $order)
                @php
                    $statusClasses = [
                        'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'confirmed' => 'bg-blue-50 text-blue-800 border-blue-200',
                        'packed' => 'bg-purple-50 text-purple-800 border-purple-200',
                        'shipped' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                        'in_transit' => 'bg-orange-50 text-orange-800 border-orange-200',
                        'delivered' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                        'cancelled' => 'bg-neutral-100 text-neutral-600 border-neutral-200',
                    ];
                @endphp
                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-neutral-50/70 transition">
                    <div class="space-y-1">
                        <div class="flex items-center flex-wrap gap-2">
                            <span class="font-mono font-bold text-xs text-black">{{ $order->order_number }}</span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full border font-semibold {{ $statusClasses[$order->order_status] ?? 'bg-neutral-100 text-neutral-700 border-neutral-200' }}">
                                {{ $order->order_status_label }}
                            </span>
                        </div>
                        <p class="text-[11px] text-neutral-500">
                            {{ $order->created_at->format('d M Y, H:i') }} WIB • {{ $order->items->count() }} item
                        </p>
                    </div>
                    <div class="flex items-center justify-between sm:justify-end gap-4">
                        <span class="font-bold text-sm text-black">{{ $order->formatted_total }}</span>
                        <a href="{{ route('account.orders.show', $order->order_number) }}"
                           class="bg-black text-white text-[10px] font-bold uppercase tracking-wider px-4 py-2 hover:bg-neutral-800 transition whitespace-nowrap">
                            Detail & Lacak
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
