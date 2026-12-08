@extends('layouts.app')

@section('title', 'Detail ' . $order->formatted_id . ' - BetafishIT')

@section('hide_footer', true)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <div class="flex items-center justify-between gap-4 mb-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('orders.index') }}" class="w-10 h-10 flex items-center justify-center bg-white rounded-full border border-gray-100 text-gray-400 hover:text-ocean-600 transition shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-ocean-900">{{ $order->formatted_id }}</h1>
                    <div class="mt-1">{!! $order->status_badge !!}</div>
                </div>
            </div>

            @if($order->status === 'shipped' && $order->resi_number)
                <form action="{{ route('tracking.track') }}" method="POST">
                    @csrf
                    <input type="hidden" name="courier" value="{{ $order->courier_code }}">
                    <input type="hidden" name="resi" value="{{ $order->resi_number }}">
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition shadow-lg shadow-blue-600/20">
                        Lacak Paket
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Items --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h2 class="font-bold text-ocean-900">Item Pesanan</h2>
                </div>
                @foreach($order->items as $item)
                    <div class="flex items-center gap-4 p-4 {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
                        <div class="w-16 h-16 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">
                            @if($item->product && $item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name ?? '' }}" class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full bg-gradient-to-br from-ocean-100 to-cyan-50">
                                    <svg class="w-6 h-6 text-ocean-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">{{ $item->product->name ?? 'Produk tidak tersedia' }}</p>
                            <p class="text-xs text-gray-500">{{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-bold text-ocean-900 text-sm">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Info --}}
        <div class="space-y-6">
            {{-- Payment --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-ocean-900 mb-3">Pembayaran</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status</span>
                        <span class="font-medium {{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-orange-600' }}">
                            {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Bayar' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Subtotal</span>
                        <span>Rp {{ number_format(($order->total_price + $order->discount_amount), 0, ',', '.') }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between text-red-500">
                            <span>Diskon Voucher</span>
                            <span>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-gray-500">Ongkir {{ $order->shipping_payment_type === 'cod' ? '(Bayar ditempat)' : '' }}</span>
                        <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between font-bold text-ocean-900 pt-2 border-t border-gray-100 mb-4">
                        <span>Total Pembayaran</span>
                        <span>
                            Rp {{ number_format($order->shipping_payment_type === 'cod' ? $order->total_price : ($order->total_price + $order->shipping_cost), 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- Timestamps --}}
                    <div class="space-y-1 text-xs border-t border-gray-50 pt-3">
                        <div class="flex justify-between text-gray-400">
                            <span>Waktu Order:</span>
                            <span>{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                        @if($order->paid_at)
                            <div class="flex justify-between text-green-500">
                                <span>Waktu Pembayaran:</span>
                                <span>{{ $order->paid_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                        @endif
                        @if($order->completed_at)
                            <div class="flex justify-between text-blue-500 font-bold">
                                <span>Waktu Selesai:</span>
                                <span>{{ $order->completed_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                        @endif
                    </div>
                </div>

                @if($order->payment_status === 'unpaid' && $order->payment_url)
                    <a href="{{ $order->payment_url }}" target="_blank"
                        class="block w-full mt-4 py-3 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-bold text-center transition mb-3">
                        Bayar Sekarang
                    </a>
                    <form action="{{ route('orders.checkPaymentStatus', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-3 bg-white border border-ocean-200 text-ocean-600 hover:bg-ocean-50 rounded-xl font-bold transition flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            Cek Status Pembayaran
                        </button>
                    </form>
                    <p class="text-xs text-gray-400 text-center mt-2">Klik tombol "Cek Status" jika Anda sudah membayar tapi status belum berubah.</p>
                @endif
            </div>

            {{-- Shipping & Tracking --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-ocean-900">Pengiriman</h3>
                    <span class="px-3 py-1 bg-ocean-50 text-ocean-600 text-[10px] font-bold uppercase rounded-full">
                        {{ $order->shipping_method === 'delivery' ? 'Kirim' : 'Pickup' }}
                    </span>
                </div>

                <div class="space-y-3">
                    @if($order->recipient_name)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Penerima</span>
                            <span class="font-semibold text-gray-800">{{ $order->recipient_name }}</span>
                        </div>
                    @endif
                    @if($order->courier_code)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Kurir</span>
                            <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[10px] font-bold uppercase">
                                {{ $order->courier_name }}
                            </span>
                        </div>
                    @endif
                    @if($order->shipping_address)
                        <div class="text-sm pt-2 border-t border-gray-50">
                            <span class="text-gray-500 block mb-1">Alamat Pengiriman:</span>
                            <p class="text-gray-700 leading-relaxed bg-gray-50 p-3 rounded-xl border border-gray-100 text-xs">
                                {{ $order->shipping_address }}
                            </p>
                        </div>
                    @endif
                </div>

                @if($order->status === 'shipped' && $order->resi_number)
                    <div class="mt-6">
                        <form action="{{ route('orders.complete', $order->id) }}" method="POST" onsubmit="return confirm('Apakah pesanan sudah Anda terima dengan baik?')">
                            @csrf
                            <button type="submit" class="w-full py-3.5 bg-green-600 hover:bg-green-700 text-white text-xs font-bold rounded-xl transition shadow-lg shadow-green-600/20 flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Konfirmasi Pesanan Selesai
                            </button>
                        </form>
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection

