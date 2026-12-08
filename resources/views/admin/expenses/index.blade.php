@extends('admin.layouts.admin')

@section('page-title', 'Manajemen Pengeluaran')

@section('content')
<div class="flex flex-col gap-6 md:gap-8">
    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 md:gap-6">
        {{-- Today --}}
        <div class="bg-white p-4 md:p-6 rounded-2xl md:rounded-3xl border border-gray-100 shadow-sm">
            <div class="flex items-center gap-3 md:gap-4 mb-2 md:mb-3">
                <div class="w-8 h-8 md:w-10 md:h-10 bg-orange-50 rounded-lg md:rounded-xl flex items-center justify-center text-orange-500">
                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="text-[10px] md:text-xs font-bold text-gray-400 uppercase tracking-widest">Hari Ini</p>
            </div>
            <p class="text-xl md:text-2xl font-black text-ocean-900 leading-none">Rp {{ number_format($todayExpenses, 0, ',', '.') }}</p>
        </div>

        {{-- Month --}}
        <div class="bg-white p-4 md:p-6 rounded-2xl md:rounded-3xl border border-gray-100 shadow-sm">
            <div class="flex items-center gap-3 md:gap-4 mb-2 md:mb-3">
                <div class="w-8 h-8 md:w-10 md:h-10 bg-blue-50 rounded-lg md:rounded-xl flex items-center justify-center text-blue-500">
                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <p class="text-[10px] md:text-xs font-bold text-gray-400 uppercase tracking-widest">Bulan Ini</p>
            </div>
            <p class="text-xl md:text-2xl font-black text-ocean-900 leading-none">Rp {{ number_format($monthExpenses, 0, ',', '.') }}</p>
        </div>

        {{-- Total / Filtered --}}
        <div class="bg-ocean-900 p-4 md:p-6 rounded-2xl md:rounded-3xl shadow-lg shadow-ocean-900/20 text-white">
            <div class="flex items-center gap-3 md:gap-4 mb-2 md:mb-3">
                <div class="w-8 h-8 md:w-10 md:h-10 bg-ocean-800 rounded-lg md:rounded-xl flex items-center justify-center text-ocean-300">
                    <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="text-[10px] md:text-xs font-bold text-ocean-300 uppercase tracking-widest">
                    {{ request('month') || request('year') ? 'Total Terfilter' : 'Total Keseluruhan' }}
                </p>
            </div>
            <p class="text-xl md:text-2xl font-black leading-none">Rp {{ number_format($filteredTotal, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Filter Form --}}
    <div class="bg-white p-3 md:p-4 rounded-2xl border border-gray-100 shadow-sm">
        <form action="{{ route('admin.expenses.index') }}" method="GET" class="grid grid-cols-2 md:flex md:flex-wrap items-end gap-3 md:gap-4">
            <div class="col-span-1 md:w-64">
                <label class="block text-[8px] md:text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 md:mb-1.5 ml-1">Bulan</label>
                <select name="month" class="w-full bg-gray-50 border-none rounded-lg md:rounded-xl px-3 md:px-4 py-2 md:py-2.5 text-xs md:text-sm font-semibold text-ocean-900 focus:ring-2 focus:ring-ocean-500 transition-all">
                    <option value="">Semua Bulan</option>
                    @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $idx => $m)
                        <option value="{{ $idx + 1 }}" {{ request('month') == $idx + 1 ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-1 md:w-48">
                <label class="block text-[8px] md:text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1 md:mb-1.5 ml-1">Tahun</label>
                <select name="year" class="w-full bg-gray-50 border-none rounded-lg md:rounded-xl px-3 md:px-4 py-2 md:py-2.5 text-xs md:text-sm font-semibold text-ocean-900 focus:ring-2 focus:ring-ocean-500 transition-all">
                    <option value="">Semua Tahun</option>
                    @foreach($years as $y)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-2 md:col-auto flex items-center gap-2">
                <button type="submit" class="flex-1 md:flex-none p-2 md:p-2.5 bg-ocean-500 text-white rounded-lg md:rounded-xl hover:bg-ocean-600 transition shadow-lg shadow-ocean-500/20 flex items-center justify-center">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
                @if(request('month') || request('year'))
                    <a href="{{ route('admin.expenses.index') }}" class="p-2.5 bg-gray-100 text-gray-500 rounded-xl hover:bg-gray-200 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Header & Add Button --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-ocean-900 tracking-tight">Daftar Pengeluaran</h2>
            <p class="text-gray-500 text-sm mt-1">Riwayat pencatatan keluar operasional.</p>
        </div>
        <a href="{{ route('admin.expenses.create') }}" class="inline-flex items-center justify-center px-4 py-2 md:px-6 md:py-3 bg-ocean-500 hover:bg-ocean-600 text-white rounded-lg md:rounded-xl font-bold transition shadow-lg shadow-ocean-500/25 gap-2 w-fit">
            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span class="text-[11px] md:text-sm">Tambah Pengeluaran</span>
        </a>
    </div>

    {{-- Expense Table --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="text-left px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Keterangan</th>
                        <th class="text-left px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Detail</th>
                        <th class="text-left px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Jumlah (Rp)</th>
                        <th class="text-center px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($expenses as $expense)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-600">
                                {{ $expense->expense_date->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-ocean-900">
                                {{ $expense->title }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs">
                                <p class="truncate">{{ $expense->description ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-red-600">
                                Rp {{ number_format($expense->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.expenses.edit', $expense) }}" class="p-2 text-ocean-500 hover:bg-ocean-50 rounded-lg transition" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.expenses.destroy', $expense) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition" title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="w-12 h-12 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    <p>Belum ada data pengeluaran.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($expenses->hasPages())
            <div class="px-6 py-4 border-t border-gray-50">
                {{ $expenses->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
