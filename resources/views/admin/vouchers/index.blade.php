@extends('admin.layouts.admin')
@section('page-title', 'Kelola Voucher')
@section('content')
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-ocean-900">Daftar Voucher</h2>
        <a href="{{ route('admin.vouchers.create') }}" class="px-4 py-2 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl text-sm font-semibold transition">+ Buat Voucher</a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Kode</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Label</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Min. Belanja</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Penggunaan</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($vouchers as $voucher)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <span class="font-mono font-bold text-ocean-600 bg-ocean-50 px-2 py-1 rounded">{{ $voucher->code }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm">
                                    <p class="font-bold text-gray-800">{{ $voucher->title }}</p>
                                    <p class="text-gray-500 text-xs">{{ $voucher->subtitle }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $voucher->formatted_min_purchase }}</td>
                            <td class="px-6 py-4 text-xs text-gray-500">
                                <div class="flex flex-col">
                                    <span>Dipakai: <strong>{{ $voucher->used_count }}</strong></span>
                                    <span>Kuota: <strong>{{ $voucher->quantity ?? '∞' }}</strong></span>
                                    <span>Limit/User: <strong>{{ $voucher->limit_per_user }}</strong></span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs rounded-full {{ $voucher->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $voucher->is_active ? 'Aktif' : 'Non-Aktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.vouchers.edit', $voucher) }}" class="p-2 text-ocean-500 hover:bg-ocean-50 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST" onsubmit="return confirm('Yakin hapus voucher ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 text-red-400 hover:bg-red-50 rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada voucher.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $vouchers->links() }}</div>
@endsection
