@extends('pages.account.layout')

@section('title', 'Pesanan & Tracking | ZEEN PARFUM')

@section('account_content')
<div class="border border-neutral-200 bg-white">
    <div class="px-6 py-4 border-b border-neutral-100">
        <h2 class="font-serif-luxury text-xl font-bold text-black">Riwayat Pesanan & Pelacakan</h2>
        <p class="text-xs text-neutral-500 mt-0.5">Klik detail pesanan untuk melihat timeline pengiriman, invoice, dan menulis ulasan.</p>
    </div>

    <!-- Status Filter Tabs -->
    <div class="px-6 py-3 border-b border-neutral-100 flex items-center gap-2 overflow-x-auto text-[11px] font-semibold">
        @php
            $tabs = [
                null => 'Semua',
                'pending' => 'Belum Bayar',
                'confirmed' => 'Dikonfirmasi',
                'packed' => 'Dikemas',
                'shipped' => 'Dikirim',
                'in_transit' => 'Dalam Perjalanan',
                'delivered' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];
        @endphp
        @foreach($tabs as $key => $label)
            <a href="{{ $key ? route('account.orders.index', ['status' => $key]) : route('account.orders.index') }}"
               class="px-3 py-1.5 whitespace-nowrap border transition {{ $status === $key ? 'bg-black text-white border-black' : 'bg-white text-neutral-600 border-neutral-200 hover:border-black hover:text-black' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Orders List -->
    <div class="divide-y divide-neutral-200">
        @forelse($orders as $order)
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
            <div class="p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-neutral-100">
                    <div class="flex items-center flex-wrap gap-2 text-xs">
                        <span class="font-mono font-bold text-black">{{ $order->order_number }}</span>
                        <span class="text-neutral-300">•</span>
                        <span class="text-neutral-500">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                        @if($order->resi_number)
                            <span class="text-neutral-300">•</span>
                            <span class="font-mono text-[11px] text-neutral-600">Resi: {{ $order->resi_number }} ({{ $order->courier }})</span>
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        @if($order->payment_status === 'paid')
                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">Lunas</span>
                        @elseif($order->payment_status === 'reviewing')
                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 font-semibold">Cek Bukti</span>
                        @else
                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-yellow-50 text-yellow-800 border border-yellow-200 font-semibold">Menunggu Bayar</span>
                        @endif
                        <span class="text-[10px] px-2.5 py-0.5 rounded-full border font-semibold {{ $statusClasses[$order->order_status] ?? 'bg-neutral-100 text-neutral-700 border-neutral-200' }}">
                            {{ $order->order_status_label }}
                        </span>
                    </div>
                </div>

                <!-- First 2 items preview -->
                <div class="space-y-3">
                    @foreach($order->items->take(2) as $item)
                        <div class="flex items-center gap-4">
                            @if($item->image)
                                <img src="{{ $item->image }}" alt="{{ $item->product_name }}" class="w-12 h-14 object-cover border border-neutral-200 bg-neutral-50 shrink-0">
                            @else
                                <div class="w-12 h-14 bg-neutral-100 border border-neutral-200 flex items-center justify-center text-neutral-400 shrink-0">
                                    <i class="fa-solid fa-spray-can-sparkles"></i>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="font-serif-luxury font-bold text-xs text-black truncate">{{ $item->product_name }}</p>
                                <p class="text-[11px] text-neutral-500">{{ $item->size }} × {{ $item->quantity }}</p>
                            </div>
                            <span class="text-xs font-bold text-black whitespace-nowrap">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    @if($order->items->count() > 2)
                        <p class="text-[11px] text-neutral-400">+ {{ $order->items->count() - 2 }} produk lainnya</p>
                    @endif
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-neutral-100">
                    <div class="text-xs">
                        <span class="text-neutral-500">Total Pesanan:</span>
                        <span class="font-bold text-base text-black ml-1">{{ $order->formatted_total }}</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if($order->payment_status === 'pending')
                            <a href="{{ route('payment.show', $order->order_number) }}"
                               class="bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-bold uppercase tracking-wider px-4 py-2 transition">
                                Bayar Sekarang
                            </a>
                        @endif
                        <a href="{{ route('order.invoice', $order->order_number) }}" target="_blank"
                           class="border border-neutral-300 hover:border-black text-black text-[10px] font-bold uppercase tracking-wider px-4 py-2 transition">
                            Invoice
                        </a>
                        <a href="{{ route('account.orders.show', $order->order_number) }}"
                           class="bg-black hover:bg-neutral-800 text-white text-[10px] font-bold uppercase tracking-wider px-4 py-2 transition">
                            {{ $order->order_status === 'delivered' ? 'Detail & Ulasan' : 'Lacak Pesanan' }}
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="p-12 text-center space-y-3">
                <p class="text-xs text-neutral-500">Tidak ada pesanan pada status ini.</p>
                <a href="{{ route('products.index') }}" class="inline-block bg-black text-white text-[10px] font-bold uppercase tracking-widest px-5 py-2.5">
                    Mulai Belanja
                </a>
            </div>
        @endforelse
    </div>

    @if($orders->hasPages())
        <div class="px-6 py-4 border-t border-neutral-100">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
