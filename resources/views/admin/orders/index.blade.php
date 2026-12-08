@extends('admin.layouts.admin')
@section('page-title', 'Kelola Pesanan')
@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h2 class="text-lg font-bold text-ocean-900">Semua Pesanan</h2>
            
            <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-col md:flex-row items-center gap-3">
                {{-- Search --}}
                <div class="relative w-full md:w-64" x-data>
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="Cari Invoice, Nama, HP..." 
                        x-on:input.debounce.300ms="$el.closest('form').submit()"
                        class="w-full pl-10 pr-4 py-2 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none transition-all">
                    <div class="absolute left-3 top-2.5 text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    @if(request('search'))
                        <a href="{{ route('admin.orders.index', request()->except('search')) }}" class="absolute right-3 top-2.5 text-gray-400 hover:text-red-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                </div>

                {{-- Status Filter --}}
                <select name="status" onchange="this.form.submit()" 
                    class="w-full md:w-40 px-4 py-2 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none bg-white">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Diproses</option>
                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>

                {{-- Submit Button (Icon only visually hidden but accessible) --}}
                <button type="submit" class="hidden md:flex p-2 bg-ocean-500 text-white rounded-xl hover:bg-ocean-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase w-10">No</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Invoice</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Customer</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Total</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Pembayaran</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($orders as $key => $order)
                        <tr class="hover:bg-gray-50 transition border-b border-gray-50 last:border-0">
                            <td class="px-4 py-4 text-xs font-bold text-black text-center">
                                {{ $orders->firstItem() + $key }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-xs font-bold text-black">
                                    #{{ $order->external_id ? $order->external_id : 'INV-' . str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-gray-800">{{ $order->user->name ?? '-' }}</span>
                                    <div class="border-t border-gray-100 my-1 w-full"></div>
                                    <span class="text-[10px] text-gray-500">{{ $order->user->phone ?? '-' }}</span>
                                    <span class="text-[9px] font-bold uppercase tracking-tight mt-0.5 {{ $order->shipping_method === 'delivery' ? 'text-purple-600' : 'text-blue-600' }}">
                                        {{ $order->shipping_method === 'delivery' ? '• DIKIRIM' : '• PICKUP' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-[11px] md:text-sm font-bold text-gray-800 whitespace-nowrap">{{ $order->formatted_total }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($order->payment_status === 'paid')
                                    <span class="px-2 py-0.5 text-[10px] rounded-full bg-green-100 text-green-800 font-bold uppercase tracking-wider">Lunas</span>
                                @else
                                    <span class="px-2 py-0.5 text-[10px] rounded-full bg-orange-100 text-orange-800 font-bold uppercase tracking-wider">Belum</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">{!! $order->status_badge !!}</td>
                            <td class="px-6 py-4 text-[11px] text-gray-400 whitespace-nowrap">
                                <span class="block text-gray-700 font-medium">{{ $order->created_at->format('d/m/Y') }}</span>
                                <span class="text-[9px]">{{ $order->created_at->format('H:i') }}</span>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                @if($order->status === 'pending')
                                    <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Stok akan dikembalikan.')">
                                        @csrf
                                        <button type="submit" class="p-2 text-red-400 hover:bg-red-50 rounded-lg transition inline-flex" title="Batalkan Pesanan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.orders.print', $order->id) }}" target="_blank" class="p-2 text-gray-500 hover:bg-gray-100 rounded-lg transition inline-flex" title="Cetak Invoice">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                </a>
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="p-2 text-ocean-500 hover:bg-ocean-50 rounded-lg transition inline-flex" title="Lihat Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="px-6 py-8 text-center text-gray-400">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
@endsection
