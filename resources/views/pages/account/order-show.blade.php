@extends('pages.account.layout')

@section('title', 'Pesanan #' . $order->order_number . ' | ZEEN PARFUM')

@section('account_content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <a href="{{ route('account.orders.index') }}" class="text-xs font-semibold text-neutral-600 hover:text-black">
        &larr; Kembali ke Daftar Pesanan
    </a>
    <div class="flex items-center gap-2">
        @if($order->payment_status === 'pending')
            <a href="{{ route('payment.show', $order->order_number) }}"
               class="bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-bold uppercase tracking-wider px-4 py-2 transition">
                Selesaikan Pembayaran
            </a>
        @endif
        <a href="{{ route('order.invoice', $order->order_number) }}" target="_blank"
           class="border border-black text-black hover:bg-black hover:text-white text-[10px] font-bold uppercase tracking-wider px-4 py-2 transition">
            <i class="fa-solid fa-receipt mr-1"></i> Cetak Invoice
        </a>
    </div>
</div>

<!-- Order Header Summary -->
<div class="border border-neutral-200 bg-white p-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="text-[10px] uppercase tracking-widest text-neutral-400 font-bold block">Nomor Pesanan</span>
            <h2 class="font-mono font-bold text-xl text-black">{{ $order->order_number }}</h2>
            <p class="text-xs text-neutral-500 mt-1">
                Dipesan {{ $order->created_at->format('d M Y, H:i') }} WIB • {{ $order->payment_method_label }}
            </p>
        </div>

        <div class="flex flex-col md:items-end gap-2">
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
            <span class="inline-flex px-3.5 py-1.5 rounded-full border text-xs font-bold {{ $statusClasses[$order->order_status] ?? 'bg-neutral-100 text-neutral-700 border-neutral-200' }}">
                {{ $order->order_status_label }}
            </span>
            @if($order->resi_number)
                <div class="text-xs text-neutral-600 font-mono">
                    {{ $order->courier ?? 'Ekspedisi' }}: <strong class="text-black">{{ $order->resi_number }}</strong>
                </div>
            @endif
        </div>
    </div>

    @if($order->estimated_delivery)
        <div class="mt-4 pt-4 border-t border-neutral-100 flex items-center gap-2 text-xs text-neutral-600">
            <i class="fa-regular fa-calendar text-black"></i>
            <span>Estimasi Tiba: <strong class="text-black">{{ $order->estimated_delivery->format('d M Y') }}</strong></span>
        </div>
    @endif
</div>

<!-- Shopee-style Tracking Timeline -->
<div class="border border-neutral-200 bg-white p-6">
    <h3 class="font-serif-luxury text-lg font-bold text-black mb-6">Status & Riwayat Pengiriman</h3>
    <div class="relative">
        @foreach($order->tracking_timeline as $step)
            <div class="flex gap-4 {{ !$loop->last ? 'pb-7' : '' }} relative">
                @if(!$loop->last)
                    <div class="absolute left-4 top-9 bottom-0 w-0.5 {{ $step['done'] || $step['active'] ? 'bg-black' : 'bg-neutral-200' }}"></div>
                @endif
                <div class="relative z-10 w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs shrink-0
                    {{ $step['active'] ? 'border-black bg-black text-white shadow' : ($step['done'] ? 'border-black bg-black text-white' : 'border-neutral-200 bg-neutral-50 text-neutral-400') }}">
                    {{ $step['done'] ? '✓' : $step['icon'] }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1">
                        <div>
                            <p class="text-xs font-bold {{ $step['active'] ? 'text-black' : ($step['done'] ? 'text-neutral-800' : 'text-neutral-400') }}">
                                {{ $step['label'] }}
                                @if($step['active'])
                                    <span class="ml-2 text-[9px] bg-black text-white px-2 py-0.5 rounded-full uppercase tracking-wider">Sekarang</span>
                                @endif
                            </p>
                            <p class="text-xs {{ $step['active'] || $step['done'] ? 'text-neutral-600' : 'text-neutral-400' }} mt-0.5">
                                {{ $step['desc'] }}
                            </p>
                        </div>
                        @if($step['timestamp'])
                            <span class="text-[11px] text-neutral-400 whitespace-nowrap">{{ $step['timestamp'] }}</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Order Items & Review Form (Available when delivered) -->
<div class="border border-neutral-200 bg-white">
    <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between">
        <h3 class="font-serif-luxury text-lg font-bold text-black">Produk Dipesan ({{ $order->items->count() }})</h3>
        @if($order->order_status === 'delivered')
            <span class="text-[10px] uppercase tracking-wider font-bold text-emerald-700">
                <i class="fa-solid fa-star mr-1"></i> Tulis Ulasan Produk
            </span>
        @endif
    </div>

    <div class="divide-y divide-neutral-200">
        @foreach($order->items as $item)
            <div class="p-6 space-y-4">
                <div class="flex items-center gap-4">
                    @php
                        $imgUrl = $item->image ?? ($item->product->image ?? null);
                    @endphp
                    @if($imgUrl)
                        <img src="{{ $imgUrl }}" alt="{{ $item->product_name }}" class="w-16 h-20 object-cover border border-neutral-200 bg-neutral-50 shrink-0">
                    @else
                        <div class="w-16 h-20 bg-neutral-100 border border-neutral-200 flex items-center justify-center text-neutral-400 shrink-0">
                            <i class="fa-solid fa-spray-can-sparkles text-lg"></i>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        @if($item->product)
                            <a href="{{ route('products.show', $item->product->slug) }}" class="font-serif-luxury font-bold text-sm text-black hover:underline">
                                {{ $item->product_name }}
                            </a>
                        @else
                            <p class="font-serif-luxury font-bold text-sm text-black">{{ $item->product_name }}</p>
                        @endif
                        <p class="text-xs text-neutral-500 mt-0.5">{{ $item->size }} × {{ $item->quantity }}</p>
                        <p class="text-[11px] text-neutral-400">Rp {{ number_format($item->price, 0, ',', '.') }} / unit</p>
                    </div>
                    <div class="text-sm font-bold text-black whitespace-nowrap">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </div>
                </div>

                @if($order->order_status === 'delivered' && $item->product_id)
                    @if($item->review)
                        <div class="bg-neutral-50 border border-neutral-200 p-4 space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-emerald-700 font-bold uppercase tracking-wider text-[10px]">
                                    <i class="fa-solid fa-circle-check mr-1"></i> Ulasan Anda Terbit
                                </span>
                                <span class="text-luxury-gold">
                                    @for($i = 0; $i < $item->review->rating; $i++)
                                        <i class="fa-solid fa-star text-[11px]"></i>
                                    @endfor
                                </span>
                            </div>
                            <p class="text-xs text-neutral-700 italic">"{{ $item->review->comment }}"</p>
                        </div>
                    @else
                        <form action="{{ route('account.orders.review', $order->order_number) }}" method="POST"
                              class="bg-neutral-50 border border-neutral-200 p-4 space-y-3">
                            @csrf
                            <input type="hidden" name="order_item_id" value="{{ $item->id }}">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-black">Beri Rating & Ulasan</span>
                                <select name="rating" required
                                        class="bg-white border border-neutral-300 text-xs px-3 py-1.5 focus:outline-none focus:border-black">
                                    <option value="5">★★★★★ — 5 (Sangat Puas)</option>
                                    <option value="4">★★★★☆ — 4 (Puas)</option>
                                    <option value="3">★★★☆☆ — 3 (Cukup)</option>
                                    <option value="2">★★☆☆☆ — 2 (Kurang)</option>
                                    <option value="1">★☆☆☆☆ — 1 (Sangat Kurang)</option>
                                </select>
                            </div>
                            <textarea name="comment" rows="2" required minlength="5"
                                      placeholder="Ceritakan pengalaman Anda tentang aroma, ketahanan, dan kemasan parfum ini..."
                                      class="w-full bg-white border border-neutral-300 text-xs p-3 focus:outline-none focus:border-black"></textarea>
                            <div class="text-right">
                                <button type="submit"
                                        class="bg-black hover:bg-neutral-800 text-white text-[10px] font-bold uppercase tracking-widest px-5 py-2 transition">
                                    Kirim Ulasan
                                </button>
                            </div>
                        </form>
                    @endif
                @endif
            </div>
        @endforeach
    </div>

    <!-- Price Breakdown -->
    <div class="bg-neutral-50 border-t border-neutral-200 p-6 space-y-2 text-xs">
        <div class="flex justify-between text-neutral-600">
            <span>Subtotal Produk</span>
            <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between text-neutral-600">
            <span>Ongkos Kirim</span>
            <span>{{ $order->shipping_fee == 0 ? 'GRATIS' : 'Rp ' . number_format($order->shipping_fee, 0, ',', '.') }}</span>
        </div>
        @if($order->discount_amount > 0)
            <div class="flex justify-between text-emerald-700">
                <span>Diskon</span>
                <span>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
            </div>
        @endif
        <div class="flex justify-between font-bold text-base text-black border-t border-neutral-300 pt-3 mt-2">
            <span>Total Bayar</span>
            <span>{{ $order->formatted_total }}</span>
        </div>
    </div>
</div>

<!-- Shipping Address -->
<div class="border border-neutral-200 bg-white p-6">
    <h3 class="font-serif-luxury text-base font-bold text-black mb-3">Alamat Pengiriman</h3>
    <div class="text-xs text-neutral-600 space-y-1">
        <p class="font-bold text-black">{{ $order->customer_name }} <span class="font-normal text-neutral-500">({{ $order->customer_phone }})</span></p>
        <p>{{ $order->customer_address }}</p>
        <p>{{ $order->customer_city }}@if($order->customer_province), {{ $order->customer_province }}@endif @if($order->customer_postal_code){{ $order->customer_postal_code }}@endif</p>
        @if($order->customer_notes)
            <p class="pt-2 text-neutral-500 italic">Catatan: {{ $order->customer_notes }}</p>
        @endif
    </div>
</div>
@endsection
