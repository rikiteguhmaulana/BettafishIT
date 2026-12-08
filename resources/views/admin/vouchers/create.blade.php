@extends('admin.layouts.admin')
@section('page-title', 'Buat Voucher Baru')
@section('content')
    <div class="max-w-2xl">
        <a href="{{ route('admin.vouchers.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-ocean-500 mb-4">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Kembali
        </a>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-bold text-ocean-900 mb-6">Informasi Voucher</h2>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl p-3 mb-6 text-sm text-red-600">
                    @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
                </div>
            @endif

            <form action="{{ route('admin.vouchers.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Kode Voucher (Unik)</label>
                    <input type="text" name="code" value="{{ old('code') }}" required placeholder="MJIHEMAT" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none uppercase font-mono">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Judul</label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="MJI HEMAT" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none">
                    </div>
                     <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Sub Judul</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle') }}" placeholder="UP TO 100K" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Label Diskon</label>
                    <input type="text" name="discount_label" value="{{ old('discount_label') }}" required placeholder="3X atau 15%" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Min. Belanja (Rp)</label>
                        <input type="number" name="min_purchase" value="{{ old('min_purchase', 0) }}" required min="0" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Max Diskon (Rp)</label>
                        <input type="number" name="max_discount" value="{{ old('max_discount') }}" min="0" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none" placeholder="Opsional">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Kuota Total (Opsional)</label>
                        <input type="number" name="quantity" value="{{ old('quantity') }}" min="1" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none" placeholder="Unlimit jika kosong">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Batas Per User</label>
                        <input type="number" name="limit_per_user" value="{{ old('limit_per_user', 1) }}" required min="1" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Deskripsi (Syarat & Ketentuan)</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none resize-none" placeholder="• Minimal belanja Rp 10.000">{{ old('description') }}</textarea>
                </div>
                <div class="flex items-center gap-2">
                     <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', 1) ? 'checked' : '' }} class="w-4 h-4 rounded border-gray-300 text-ocean-500 focus:ring-ocean-500" id="active">
                    <label for="active" class="text-sm text-gray-600">Aktifkan Voucher</label>
                </div>
                <button type="submit" class="w-full py-3 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-bold transition shadow-lg shadow-ocean-500/25">
                    Simpan Voucher
                </button>
            </form>
        </div>
    </div>
@endsection
