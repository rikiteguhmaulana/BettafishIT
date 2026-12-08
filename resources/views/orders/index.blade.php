@extends('layouts.app')

@section('title', 'Pesanan Saya - BetafishIT')

@section('hide_footer', true)

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-ocean-900">Pesanan Saya</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola dan pantau status pesanan Anda di sini.</p>
    </div>

    @if($orders->count() > 0)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto selection-none">
                <table class="w-full text-left border-collapse min-w-[700px]">
                    <thead>
                        <tr class="bg-ocean-50 text-ocean-900 border-b border-ocean-100 text-sm uppercase tracking-wider">
                            <th class="px-6 py-4 font-bold">ID Pesanan</th>
                            <th class="px-6 py-4 font-bold">Tanggal</th>
                            <th class="px-6 py-4 font-bold">Total</th>
                            <th class="px-6 py-4 font-bold text-center">Status</th>
                            <th class="px-6 py-4 font-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($orders as $order)
                            <tr class="hover:bg-gray-50 transition-colors group">
                                <td class="px-6 py-4 font-medium text-gray-900 leading-tight">
                                    <div class="font-bold text-ocean-900 mb-0.5">{{ $order->formatted_id }}</div>
                                    <div class="text-[11px] text-gray-500 line-clamp-1">
                                        {{ $order->items->first()->product->name ?? 'Produk' }}
                                        @if($order->items->count() > 1)
                                            <span class="text-ocean-500 font-medium">+{{ $order->items->count() - 1 }} lainnya</span>
                                        @endif
                                    </div>
                                    <div class="md:hidden text-[10px] text-gray-400 mt-1">
                                        {{ $order->items->count() }} Item
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600" 
                                    @if($order->status === 'pending')
                                        x-data="{ 
                                            expiry: new Date('{{ $order->created_at->addHours(24)->toIso8601String() }}').getTime(),
                                            remaining: '',
                                            update() {
                                                let now = new Date().getTime();
                                                let distance = this.expiry - now;
                                                if (distance < 0) { this.remaining = 'EXPIRED'; return; }
                                                let h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                                let m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                                                let s = Math.floor((distance % (1000 * 60)) / 1000);
                                                this.remaining = String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                                            }
                                        }"
                                        x-init="update(); setInterval(() => update(), 1000)"
                                    @endif
                                >
                                    {{ $order->created_at->format('d M Y') }}
                                    <span class="text-xs text-gray-400 block">{{ $order->created_at->format('H:i') }}</span>
                                    
                                    @if($order->status === 'pending')
                                        <div class="mt-2 flex items-center gap-1 text-orange-600 font-bold bg-orange-50 px-2 py-0.5 rounded-md w-fit border border-orange-100">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span class="text-[10px] font-mono" x-text="remaining"></span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-bold text-ocean-600">
                                    {{ $order->formatted_total }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex flex-col items-center gap-1">
                                        {!! $order->status_badge !!}
                                        @if($order->payment_status === 'paid')
                                            <span class="px-2 py-0.5 text-[10px] rounded-full bg-green-100 text-green-800 font-bold uppercase tracking-wide">Lunas</span>
                                        @elseif($order->status !== 'cancelled')
                                            <span class="px-2 py-0.5 text-[10px] rounded-full bg-orange-100 text-orange-800 font-bold uppercase tracking-wide">Belum Bayar</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        @if($order->status === 'pending')
                                            <a href="{{ route('orders.pay', $order->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-orange-50 text-orange-600 hover:bg-orange-600 hover:text-white transition-all transform hover:scale-110 shadow-sm hover:shadow-md" title="Bayar Sekarang">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                            </a>
                                        @endif

                                        <a href="{{ route('orders.print', $order->id) }}" target="_blank" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-50 text-gray-600 hover:bg-gray-600 hover:text-white transition-all transform hover:scale-110 shadow-sm hover:shadow-md" title="Cetak Invoice">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                        </a>

                                        <a href="{{ route('orders.show', $order->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-ocean-50 text-ocean-600 hover:bg-ocean-600 hover:text-white transition-all transform hover:scale-110 shadow-sm hover:shadow-md" title="Lihat Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>

                                        @if($order->status === 'shipped')
                                            <form action="{{ route('orders.complete', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah pesanan sudah Anda terima dengan baik? Status akan diubah menjadi Selesai.')">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-50 text-green-600 hover:bg-green-600 hover:text-white transition-all transform hover:scale-110 shadow-sm hover:shadow-md" title="Pesanan Selesai">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                </button>
                                            </form>
                                        @endif

                                        @if($order->status === 'pending')
                                            <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Stok akan dikembalikan ke toko.')">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-all transform hover:scale-110 shadow-sm hover:shadow-md" title="Batalkan Pesanan">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($orders->hasPages())
                <div class="border-t border-gray-100 px-6 py-4">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    @else
        <div class="text-center py-20 bg-white rounded-2xl border border-gray-100 shadow-sm">
            <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <h2 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Pesanan</h2>
            <p class="text-gray-500 mb-8 max-w-sm mx-auto">Kami siap melayani kebutuhan ikan hias Anda. Yuk mulai belanja sekarang!</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-bold transition shadow-lg shadow-ocean-500/30">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                Mulai Belanja
            </a>
        </div>
    @endif
</div>
@endsection
