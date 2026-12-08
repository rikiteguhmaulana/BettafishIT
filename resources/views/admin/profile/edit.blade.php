@extends('admin.layouts.admin')

@section('title', 'Edit Profil - Admin BetafishIT')
@section('page-title', 'Pengaturan Profil')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-ocean-900">Profil Saya</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola akun administrator dan alamat utama toko.</p>
    </div>

    <div class="mb-8 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 flex flex-col md:flex-row items-center gap-6">
            <div class="relative group">
                <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-ocean-50 bg-ocean-50 flex items-center justify-center shadow-md">
                    <img id="avatarPreview" src="{{ $user->avatar_url }}" alt="Profile Picture" class="w-full h-full object-cover">
                </div>
                {{-- Overlay for edit --}}
                <label for="avatarInput" class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer rounded-full">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </label>
            </div>

            <div class="flex-1 text-center md:text-left">
                <h3 class="text-lg font-bold text-ocean-900 mb-1">Foto Profil</h3>
                <p class="text-gray-500 text-xs mb-4">Max 5MB (JPG, JPEG, PNG)</p>
                
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-3">
                    <form id="avatarForm" action="{{ route('profile.avatar.update') }}" method="POST" enctype="multipart/form-data" class="hidden">
                        @csrf
                        <input type="file" id="avatarInput" name="avatar" accept=".jpg,.jpeg,.png" onchange="document.getElementById('avatarForm').submit()">
                    </form>
                    
                    <button type="button" onclick="document.getElementById('avatarInput').click()" class="px-4 py-2 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-bold text-xs transition shadow-lg shadow-ocean-500/20">
                        {{ $user->avatar ? 'Ubah Foto' : 'Tambah Foto' }}
                    </button>

                    @if($user->avatar)
                        <form action="{{ route('profile.avatar.delete') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto profil?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-white hover:bg-red-50 text-red-600 border border-red-100 rounded-xl font-bold text-xs transition">
                                Hapus
                            </button>
                        </form>
                    @endif
                </div>
                @error('avatar') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-6 pb-20">
        @csrf
        @method('PUT')

        {{-- Info Dasar --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden text-sm md:text-base">
            <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50">
                <h2 class="font-bold text-ocean-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-ocean-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Informasi Akun
                </h2>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none transition-all @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none transition-all @error('email') border-red-500 @enderror">
                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon <span class="text-red-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none transition-all @error('phone') border-red-500 @enderror">
                    @error('phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Toko (Muncul di Footer)</label>
                    <textarea name="address" rows="3" placeholder="Contoh: Majalengka, Jawa Barat"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none transition-all @error('address') border-red-500 @enderror">{{ old('address', $user->address) }}</textarea>
                    @error('address') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    <p class="text-[10px] text-gray-400 mt-1 italic">*Alamat ini akan ditampilkan secara otomatis di bagian bawah (footer) website toko.</p>
                </div>
            </div>
        </div>

        {{-- Keamanan --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden text-sm md:text-base">
            <div class="px-6 py-4 border-b border-gray-50 bg-gray-50/50">
                <h2 class="font-bold text-ocean-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-ocean-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Ganti Kata Sandi
                </h2>
                <p class="text-[10px] text-gray-400">Kosongkan jika tidak ingin mengubah kata sandi.</p>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none transition-all @error('current_password') border-red-500 @enderror">
                    @error('current_password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kata Sandi Baru</label>
                        <input type="password" name="password"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none transition-all @error('password') border-red-500 @enderror">
                        @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Sandi Baru</label>
                        <input type="password" name="password_confirmation"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none transition-all">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <button type="reset" class="px-6 py-2.5 text-sm font-semibold text-gray-500 hover:text-gray-800 transition">Batal</button>
            <button type="submit" class="px-8 py-2.5 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-bold text-sm transition-all shadow-lg shadow-ocean-500/25 active:scale-95">
                Simpan Profil
            </button>
        </div>
    </form>
</div>
@endsection
