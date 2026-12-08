@extends('admin.layouts.admin')

@section('page-title', 'Detail User')

@section('content')
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.users.index') }}" class="p-2 bg-white rounded-xl shadow-sm border border-gray-100 text-gray-400 hover:text-ocean-500 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h2 class="text-2xl font-black text-ocean-900">Profil & Riwayat Belanja</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Profile Info --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                <div class="flex items-center justify-center mb-6">
                    <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-ocean-50 shadow-md">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    </div>
                </div>
                <div class="text-center mb-8">
                    <h3 class="text-xl font-bold text-ocean-900">{{ $user->name }}</h3>
                    <p class="text-gray-500 text-sm italic">User Terdaftar sejak {{ $user->created_at->format('M Y') }}</p>
                </div>

                <div class="space-y-4">
                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                        <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider mb-1">Email</p>
                        <p class="text-sm font-bold text-gray-800">{{ $user->email }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                        <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider mb-1">WhatsApp</p>
                        <p class="text-sm font-bold text-gray-800">{{ $user->phone ?? '-' }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                        <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider mb-1">Alamat</p>
                        <div class="text-sm font-bold text-gray-800 leading-relaxed">
                            <p>{{ $user->address ?? 'Belum melengkapi profil' }}</p>
                            @if($user->village || $user->district || $user->city || $user->province)
                                <p class="text-[11px] text-gray-500 font-medium mt-1">
                                    {{ $user->village ? $user->village . ', ' : '' }}
                                    {{ $user->district ? $user->district . ', ' : '' }}
                                    {{ $user->city ? $user->city . ', ' : '' }}
                                    {{ $user->province }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- User Stats --}}
            <div class="bg-ocean-900 rounded-3xl p-6 text-white shadow-lg shadow-ocean-900/20">
                <h4 class="text-sm font-bold text-ocean-300 uppercase tracking-widest mb-4">Statistik Belanja</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-2xl font-black">{{ $user->orders->count() }}</p>
                        <p class="text-[10px] text-ocean-300 font-medium whitespace-nowrap">Total Pesanan</p>
                    </div>
                    <div>
                        <p class="text-lg lg:text-xl font-black">Rp {{ number_format($user->orders->where('payment_status', 'paid')->sum('total_price'), 0, ',', '.') }}</p>
                        <p class="text-[10px] text-ocean-300 font-medium whitespace-nowrap">Nominal Belanja</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Order History --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="font-bold text-ocean-900">Riwayat Pesanan</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Invoice</th>
                                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Total</th>
                                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Status</th>
                                <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                                <th class="text-center px-6 py-4 text-xs font-semibold text-gray-500 uppercase">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 text-sm">
                            @forelse($user->orders as $order)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-bold text-black">
                                        #{{ $order->external_id ? $order->external_id : str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="px-6 py-4 font-bold text-gray-800">{{ $order->formatted_total }}</td>
                                    <td class="px-6 py-4">{!! $order->status_badge !!}</td>
                                    <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="p-2 text-ocean-500 hover:bg-ocean-50 rounded-lg transition inline-flex">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400 italic">User ini belum pernah melakukan pemesanan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
