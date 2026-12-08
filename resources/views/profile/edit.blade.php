@extends('layouts.app')

@section('title', 'Edit Profil - BetafishIT')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="profileForm()">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('home') }}" class="text-gray-400 hover:text-ocean-500 transition">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-ocean-900">Pengaturan Profil</h1>
            <p class="text-gray-500 mt-1">
                @if(auth()->user()->isAdmin())
                    Kelola informasi akun administrator dan alamat toko Anda.
                @else
                    Kelola informasi akun dan alamat pengiriman Anda.
                @endif
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif



    {{-- Section: Foto Profil --}}
    <div class="mb-8 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 flex flex-col md:flex-row items-center gap-6">
            <div class="relative group">
                <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-ocean-50 bg-ocean-50 flex items-center justify-center shadow-md">
                    <img id="avatarPreview" src="{{ $user->avatar_url }}" alt="Profile Picture" class="w-full h-full object-cover">
                </div>
                {{-- Overlay for edit --}}
                <label for="avatarInput" class="absolute inset-0 flex items-center justify-center bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer rounded-full">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </label>
            </div>

            <div class="flex-1 text-center md:text-left">
                <h3 class="text-xl font-bold text-ocean-900 mb-2">Foto Profil</h3>
                <p class="text-gray-500 text-sm mb-4">Besar file: maksimum 5.000 KB (5 MB). Ekstensi file yang diperbolehkan: .JPG .JPEG .PNG</p>
                
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-3">
                    <form id="avatarForm" action="{{ route('profile.avatar.update') }}" method="POST" enctype="multipart/form-data" class="hidden">
                        @csrf
                        <input type="file" id="avatarInput" name="avatar" accept=".jpg,.jpeg,.png" @change="submitAvatar()">
                    </form>
                    
                    <button type="button" onclick="document.getElementById('avatarInput').click()" class="px-5 py-2.5 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-bold text-sm transition shadow-lg shadow-ocean-500/20">
                        {{ $user->avatar ? 'Ubah Foto' : 'Tambah Foto' }}
                    </button>

                    @if($user->avatar)
                        <form action="{{ route('profile.avatar.delete') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto profil?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-5 py-2.5 bg-white hover:bg-red-50 text-red-600 border border-red-100 rounded-xl font-bold text-sm transition">
                                Hapus
                            </button>
                        </form>
                    @endif
                </div>
                @error('avatar') <p class="text-xs text-red-500 mt-2">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <form action="{{ route('profile.update') }}" method="POST" class="space-y-8">
        @csrf
        @method('PUT')

        {{-- Section: Dasar --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                <h2 class="text-lg font-bold text-ocean-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-ocean-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Informasi Profil
                </h2>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 transition-all outline-none @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 transition-all outline-none @error('email') border-red-500 @enderror">
                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon <span class="text-red-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 transition-all outline-none @error('phone') border-red-500 @enderror">
                    @error('phone') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="border-t border-gray-50 md:col-span-2 pt-4 mt-2">
                    <h3 class="text-sm font-bold text-gray-800 mb-4">
                        @if(auth()->user()->isAdmin())
                            Alamat Toko (Footer)
                        @else
                            Alamat Pengiriman
                        @endif
                    </h3>
                </div>

                @if(!auth()->user()->isAdmin())
                    {{-- Provinsi --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Provinsi</label>
                        <select name="province" x-model="selectedProvince" @change="fetchCities()"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-sm bg-white">
                            <option value="">Pilih Provinsi</option>
                            <template x-for="prov in provinces" :key="prov.id">
                                <option :value="prov.name" x-text="prov.name"></option>
                            </template>
                        </select>
                    </div>

                    {{-- Kota --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kota / Kabupaten</label>
                        <select name="city" x-model="selectedCity" @change="fetchDistricts()"
                            :disabled="cities.length === 0"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-sm bg-white disabled:bg-gray-100">
                            <option value="">Pilih Kota/Kabupaten</option>
                            <template x-for="city in cities" :key="city.id">
                                <option :value="city.name" x-text="city.name"></option>
                            </template>
                        </select>
                    </div>

                    {{-- Kecamatan --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kecamatan</label>
                        <select name="district" x-model="selectedDistrict" @change="fetchVillages()"
                            :disabled="districts.length === 0"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-sm bg-white disabled:bg-gray-100">
                            <option value="">Pilih Kecamatan</option>
                            <template x-for="dist in districts" :key="dist.id">
                                <option :value="dist.name" x-text="dist.name"></option>
                            </template>
                        </select>
                    </div>

                    {{-- Desa/Kelurahan --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Desa / Kelurahan</label>
                        <select name="village" x-model="selectedVillage"
                            :disabled="villages.length === 0"
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-sm bg-white disabled:bg-gray-100">
                            <option value="">Pilih Desa/Kelurahan</option>
                            <template x-for="vill in villages" :key="vill.id">
                                <option :value="vill.name" x-text="vill.name"></option>
                            </template>
                        </select>
                    </div>
                @endif

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        @if(auth()->user()->isAdmin())
                            Alamat Toko (Muncul di Footer)
                        @else
                            Alamat Lengkap
                        @endif
                    </label>
                    <textarea name="address" rows="3" placeholder="{{ auth()->user()->isAdmin() ? 'Contoh: Majalengka, Jawa Barat' : 'Nama Jalan, No. Rumah, RT/RW' }}"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 transition-all outline-none @error('address') border-red-500 @enderror">{{ old('address', $user->address) }}</textarea>
                    @error('address') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>


        {{-- Section: Password --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                <h2 class="text-lg font-bold text-ocean-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-ocean-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Keamanan Akun
                </h2>
                <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah kata sandi.</p>
            </div>
            <div class="p-6 space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 transition-all outline-none @error('current_password') border-red-500 @enderror">
                    @error('current_password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kata Sandi Baru</label>
                        <input type="password" name="password" 
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 transition-all outline-none @error('password') border-red-500 @enderror">
                        @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" 
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 transition-all outline-none">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4">
            <button type="reset" class="px-6 py-3 text-gray-600 font-semibold hover:text-gray-900 transition">Batal</button>
            <button type="submit" class="px-10 py-3 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-bold transition-all shadow-lg shadow-ocean-500/25">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@section('scripts')
<script>
function profileForm() {
    return {
        provinces: [],
        cities: [],
        districts: [],
        villages: [],
        selectedProvince: '',
        selectedCity: '',
        selectedDistrict: '',
        selectedVillage: '',
        
        // Stored initial values from PHP
        initData: {
            province: String(@json(old('province', $user->province) ?? '')).trim(),
            city: String(@json(old('city', $user->city) ?? '')).trim(),
            district: String(@json(old('district', $user->district) ?? '')).trim(),
            village: String(@json(old('village', $user->village) ?? '')).trim()
        },

        async init() {
            // 1. Load Provinces
            await this.fetchProvinces();
            
            if (this.initData.province) {
                this.selectedProvince = this.initData.province;
                // Wait for DOM to render options before continuing
                await this.$nextTick(); 
                await this.fetchCities(true);
                
                if (this.initData.city) {
                    this.selectedCity = this.initData.city;
                    await this.$nextTick();
                    await this.fetchDistricts(true);
                    
                    if (this.initData.district) {
                        this.selectedDistrict = this.initData.district;
                        await this.$nextTick();
                        await this.fetchVillages(true);
                        
                        if (this.initData.village) {
                            this.selectedVillage = this.initData.village;
                            await this.$nextTick();
                        }
                    }
                }
            }
        },


        submitAvatar() {
            const input = document.getElementById('avatarInput');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    document.getElementById('avatarPreview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
                document.getElementById('avatarForm').submit();
            }
        },

        async fetchProvinces() {
            try {
                const res = await fetch('/shipping/provinces');
                const json = await res.json();
                this.provinces = json.data || [];
            } catch(e) { console.error('Failed to load provinces:', e); }
        },

        async fetchCities(isInit = false) {
            if (!isInit) {
                this.cities = [];
                this.districts = [];
                this.villages = [];
                this.selectedCity = '';
                this.selectedDistrict = '';
                this.selectedVillage = '';
            }

            if (!this.selectedProvince) return;
            const prov = this.provinces.find(p => p.name.trim().toLowerCase() === this.selectedProvince.trim().toLowerCase());
            if (!prov) return;

            try {
                const res = await fetch(`/shipping/cities/${prov.id}`);
                const json = await res.json();
                this.cities = json.data || [];
            } catch(e) { console.error('Failed to load cities:', e); }
        },

        async fetchDistricts(isInit = false) {
            if (!isInit) {
                this.districts = [];
                this.villages = [];
                this.selectedDistrict = '';
                this.selectedVillage = '';
            }

            if (!this.selectedCity) return;
            const city = this.cities.find(c => c.name.trim().toLowerCase() === this.selectedCity.trim().toLowerCase());
            if (!city) return;

            try {
                const res = await fetch(`/shipping/districts/${city.id}`);
                const json = await res.json();
                this.districts = json.data || [];
            } catch(e) { console.error('Failed to load districts:', e); }
        },

        async fetchVillages(isInit = false) {
            if (!isInit) {
                this.villages = [];
                this.selectedVillage = '';
            }

            if (!this.selectedDistrict) return;
            const dist = this.districts.find(d => d.name.trim().toLowerCase() === this.selectedDistrict.trim().toLowerCase());
            if (!dist) return;

            try {
                const res = await fetch(`/shipping/villages/${dist.id}`);
                const json = await res.json();
                this.villages = json.data || [];
            } catch(e) { console.error('Failed to load villages:', e); }
        }
    }
}
</script>
@endsection
@endsection

