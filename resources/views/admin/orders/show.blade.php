@extends('admin.layouts.admin')
@section('page-title', 'Detail Pesanan #' . str_pad($order->id, 4, '0', STR_PAD_LEFT))
@section('content')
    <div class="mb-8">
        <div class="flex items-center justify-between gap-4 mb-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.orders.index') }}" class="w-10 h-10 flex items-center justify-center bg-white rounded-xl border border-gray-200 text-gray-400 hover:text-ocean-600 transition shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h1 class="text-xl sm:text-3xl font-bold text-ocean-900 tracking-tight">Order #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h1>
                </div>
            </div>

            @if($order->resi_number)
                <form action="{{ route('tracking.track') }}" method="POST">
                    @csrf
                    <input type="hidden" name="courier" value="{{ $order->courier_code }}">
                    <input type="hidden" name="resi" value="{{ $order->resi_number }}">
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-sm transition shadow-lg shadow-blue-600/20">
                        Lacak Paket
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Items --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center gap-3">
                    <h2 class="font-bold text-ocean-900">Order #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h2>
                    {!! $order->status_badge !!}
                </div>
                @foreach($order->items as $item)
                    <div class="flex items-center gap-4 p-4 {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
                        <div class="w-14 h-14 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                            @if($item->product && $item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full text-gray-300">📷</div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">{{ $item->product->name ?? 'Produk dihapus' }}</p>
                            <p class="text-xs text-gray-500">{{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-bold text-gray-800 text-sm">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                @endforeach
                <div class="px-4 py-3 bg-gray-50 space-y-2 border-t border-gray-100">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-medium">Rp {{ number_format(($order->total_price + $order->discount_amount), 0, ',', '.') }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between text-sm text-red-500">
                            <span>Diskon Voucher</span>
                            <span class="font-medium">-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Ongkir {{ $order->shipping_payment_type === 'cod' ? '(Bayar ditempat)' : '' }}</span>
                        <span class="font-medium">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="px-4 py-4 bg-gray-50 flex justify-between items-center font-bold border-t border-gray-100">
                    <span class="text-gray-700">Total Pembayaran</span>
                    <span class="text-xl text-ocean-600">
                        Rp {{ number_format($order->shipping_payment_type === 'cod' ? $order->total_price : ($order->total_price + $order->shipping_cost), 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- Customer Info --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-ocean-900 mb-3">Informasi Customer</h3>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <p class="text-gray-500">Nama</p>
                        <p class="font-medium text-gray-800">{{ $order->user->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Email</p>
                        <p class="font-medium text-gray-800">{{ $order->user->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Telepon</p>
                        <p class="font-medium text-gray-800">{{ $order->user->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Metode</p>
                        <p class="font-medium text-gray-800">{{ $order->shipping_method === 'delivery' ? 'Kirim ke Rumah' : 'Ambil di Toko' }}</p>
                    </div>
                </div>
                @if($order->shipping_method === 'delivery' && $order->courier_code)
                    <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Kurir Pilihan</p>
                            <p class="text-sm font-bold text-ocean-700">{{ $order->courier_name }}</p>
                        </div>
                    </div>
                @endif
                @if($order->shipping_address)
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <p class="text-gray-500 text-sm">Alamat Pengiriman</p>
                        <p class="text-gray-800 text-sm font-medium mt-1">{{ $order->shipping_address }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Actions --}}
        <div class="space-y-6">
            {{-- Status Update --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-ocean-900 mb-3">Update Status</h3>
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="space-y-3">
                    @csrf @method('PUT')
                    <select name="status" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none bg-white">
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Diproses</option>
                        @if($order->shipping_method !== 'pickup')
                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Dikirim</option>
                        @endif
                        <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                    <button type="submit" class="w-full py-3 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-bold text-sm transition">
                        Update Status
                    </button>
                </form>
            </div>

            @if($order->shipping_method === 'delivery')
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                        <h3 class="font-bold text-ocean-900 text-sm italic">Status Pengiriman (Real-time)</h3>
                    </div>

                    <div class="pt-4 border-t border-gray-50">
                        <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Update No. Resi</h4>
                        <form action="{{ route('admin.orders.updateResi', $order->id) }}" method="POST" class="space-y-3">
                            @csrf @method('PUT')
                            <p class="text-xs text-gray-400 italic mb-2">*Masukkan nomor resi khusus untuk pesanan dengan metode pengiriman.</p>
                            <select name="courier_code" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm bg-white focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none">
                                <option value="jne" {{ $order->courier_code === 'jne' ? 'selected' : '' }}>JNE</option>
                                <option value="jnt" {{ $order->courier_code === 'jnt' ? 'selected' : '' }}>J&T Express</option>
                                <option value="sicepat" {{ $order->courier_code === 'sicepat' ? 'selected' : '' }}>SiCepat</option>
                                <option value="pos" {{ $order->courier_code === 'pos' ? 'selected' : '' }}>POS Indonesia</option>
                                <option value="anteraja" {{ $order->courier_code === 'anteraja' ? 'selected' : '' }}>AnterAja</option>
                            </select>
                            <input type="text" name="resi_number" value="{{ $order->resi_number }}" placeholder="Nomor Resi"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none">
                            <button type="submit" class="w-full py-3 bg-ocean-100 text-ocean-700 hover:bg-ocean-500 hover:text-white rounded-xl font-bold text-sm transition">
                                Simpan Resi
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Payment Info --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <h3 class="font-bold text-ocean-900 mb-3">Pembayaran</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status</span>
                        <span class="font-semibold {{ $order->payment_status === 'paid' ? 'text-green-600' : 'text-orange-600' }}">
                            {{ $order->payment_status === 'paid' ? 'Lunas' : '⏳ Belum Bayar' }}
                        </span>
                    </div>
                    @if($order->external_id)
                        <div class="flex justify-between">
                            <span class="text-gray-500">Invoice ID</span>
                            <span class="font-mono text-xs text-gray-600">{{ $order->external_id }}</span>
                        </div>
                    @endif
                    @if($order->payment_url)
                        <a href="{{ $order->payment_url }}" target="_blank" class="block text-ocean-500 hover:text-ocean-600 text-xs mt-2">
                            Lihat Invoice Xendit →
                        </a>
                    @endif

                    <div class="mt-4 pt-3 border-t border-gray-100 space-y-1 text-xs">
                        <div class="flex justify-between">
                            <span class="text-gray-400">Item Total</span>
                            <span class="text-gray-600">Rp {{ number_format($order->total_price + $order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                        @if($order->discount_amount > 0)
                        <div class="flex justify-between text-red-400">
                            <span>Voucher</span>
                            <span>-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-gray-400">Ongkir {{ $order->shipping_payment_type === 'cod' ? '(Bayar ditempat)' : '' }}</span>
                            <span class="text-gray-600">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between font-bold text-ocean-600 pt-1 border-t border-gray-50 text-sm">
                            <span>Total</span>
                            <span>
                                Rp {{ number_format($order->shipping_payment_type === 'cod' ? $order->total_price : ($order->total_price + $order->shipping_cost), 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-3 border-t border-gray-100 space-y-2 text-[10px]">
                        <div class="flex justify-between text-gray-400">
                            <span>Waktu Order</span>
                            <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        @if($order->paid_at)
                        <div class="flex justify-between text-green-500 font-bold">
                            <span>Waktu Bayar</span>
                            <span>{{ $order->paid_at->format('d/m/Y H:i') }}</span>
                        </div>
                        @endif
                        @if($order->completed_at)
                        <div class="flex justify-between text-blue-500 font-bold">
                            <span>Waktu Selesai</span>
                            <span>{{ $order->completed_at->format('d/m/Y H:i') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
