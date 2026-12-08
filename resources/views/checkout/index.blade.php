@extends('layouts.app')

@section('title', 'Checkout - BetafishIT')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="checkoutForm()">
    <h1 class="text-3xl font-bold text-ocean-900 mb-8">Checkout</h1>

    <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
        @csrf
        <input type="hidden" name="items" value="{{ request('items') }}">

        {{-- Hidden Inputs untuk data ongkir dinamis --}}
        <input type="hidden" name="shipping_cost" x-model="selectedShippingCost">
        <input type="hidden" name="courier_name" x-model="selectedCourierName">
        <input type="hidden" name="shipping_payment_type" x-model="shippingPaymentType">
        <input type="hidden" name="destination_label" x-model="destinationLabel">
        <input type="hidden" name="province_name" x-model="selectedProvinceName">
        <input type="hidden" name="city_name" x-model="selectedCityName">
        <input type="hidden" name="district_name" x-model="selectedDistrictName">
        <input type="hidden" name="village_name" x-model="selectedVillageName">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Left: Form --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Penerima --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-ocean-900 mb-4">Informasi Penerima</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Nama Penerima</label>
                            <input type="text" name="recipient_name" value="{{ auth()->user()->name }}" required
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">No. Telepon</label>
                            <input type="tel" name="recipient_phone" value="{{ auth()->user()->phone }}" required
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-sm">
                        </div>
                    </div>
                </div>

                {{-- Metode Pengiriman --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-ocean-900 mb-4">Metode Pengiriman</h2>

                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="shipping_method" value="delivery" x-model="shippingMethod" @change="onShippingMethodChange()" class="hidden peer">
                            <div class="p-4 border-2 border-gray-200 rounded-xl peer-checked:border-ocean-500 peer-checked:bg-ocean-50 transition-all">
                                <div class="text-center">
                                    <svg class="w-8 h-8 mx-auto mb-2 text-ocean-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                                    <p class="font-bold text-gray-800 text-sm">Kirim ke Rumah</p>
                                    <p class="text-[10px] text-gray-500 mt-1 uppercase tracking-tight">Ongkir dihitung otomatis</p>
                                </div>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="shipping_method" value="pickup" x-model="shippingMethod" @change="onShippingMethodChange()" class="hidden peer">
                            <div class="p-4 border-2 border-gray-200 rounded-xl peer-checked:border-ocean-500 peer-checked:bg-ocean-50 transition-all">
                                <div class="text-center">
                                    <svg class="w-8 h-8 mx-auto mb-2 text-ocean-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    <p class="font-bold text-gray-800 text-sm">Ambil di Toko</p>
                                    <p class="text-[10px] text-gray-500 mt-1 uppercase tracking-tight">Gratis biaya kirim</p>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Alamat & Ongkir Dinamis (Show when delivery) --}}
                <div x-show="shippingMethod === 'delivery'" x-transition class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-ocean-900 mb-4">Alamat Pengiriman</h2>

                    <div class="space-y-4">
                        {{-- Dropdown Provinsi --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Provinsi</label>
                            <select x-model="selectedProvinceId" @change="onProvinceChange()"
                                :required="shippingMethod === 'delivery'"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-sm bg-white">
                                <option value="">-- Pilih Provinsi --</option>
                                <template x-for="prov in provinces" :key="prov.id">
                                    <option :value="prov.id" x-text="prov.name"></option>
                                </template>
                            </select>
                            <div x-show="isLoadingProvinces" class="mt-1 text-xs text-gray-400">Memuat provinsi...</div>
                        </div>

                        {{-- Dropdown Kota/Kabupaten --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Kota / Kabupaten</label>
                            <select x-model="selectedCityId" @change="onCityChange()"
                                :required="shippingMethod === 'delivery'"
                                :disabled="!selectedProvinceId || cities.length === 0"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-sm bg-white disabled:bg-gray-100">
                                <option value="">-- Pilih Kota/Kabupaten --</option>
                                <template x-for="city in cities" :key="city.id">
                                    <option :value="city.id" x-text="city.name"></option>
                                </template>
                            </select>
                            <div x-show="isLoadingCities" class="mt-1 text-xs text-gray-400">Memuat kota...</div>
                        </div>

                        {{-- Dropdown Kecamatan --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Kecamatan</label>
                            <select x-model="selectedDistrictId" @change="onDistrictChange()"
                                :required="shippingMethod === 'delivery'"
                                :disabled="!selectedCityId || districts.length === 0"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-sm bg-white disabled:bg-gray-100">
                                <option value="">-- Pilih Kecamatan --</option>
                                <template x-for="dist in districts" :key="dist.id">
                                    <option :value="dist.id" x-text="dist.name"></option>
                                </template>
                            </select>
                            <div x-show="isLoadingDistricts" class="mt-1 text-xs text-gray-400">Memuat kecamatan...</div>
                        </div>

                        {{-- Dropdown Desa/Kelurahan --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Desa / Kelurahan</label>
                            <select x-model="selectedVillageId" @change="onVillageChange()"
                                :required="shippingMethod === 'delivery'"
                                :disabled="!selectedDistrictId || villages.length === 0"
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-sm bg-white disabled:bg-gray-100">
                                <option value="">-- Pilih Desa --</option>
                                <template x-for="vill in villages" :key="vill.id">
                                    <option :value="vill.id" x-text="vill.name"></option>
                                </template>
                            </select>
                            <div x-show="isLoadingVillages" class="mt-1 text-xs text-gray-400">Memuat desa...</div>
                        </div>

                        {{-- Selected destination badge --}}
                        <div x-show="destinationLabel" class="flex items-center gap-2 bg-ocean-50 border border-ocean-200 rounded-xl px-4 py-2.5">
                            <svg class="w-4 h-4 text-ocean-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                            <span class="text-sm font-medium text-ocean-800" x-text="destinationLabel"></span>
                            <button type="button" @click="clearDestination()" class="ml-auto text-ocean-400 hover:text-red-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        {{-- Detail Alamat --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">Detail Alamat Lengkap</label>
                            <textarea name="address" rows="3" :required="shippingMethod === 'delivery'" placeholder="Jl. Nama Jalan No. XX, RT/RW..."
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-sm resize-none">{{ auth()->user()->address }}</textarea>
                        </div>

                        <div class="pt-2">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <div class="relative flex items-center">
                                    <input type="checkbox" name="set_default_address" value="1" class="w-5 h-5 rounded border-gray-300 text-ocean-500 focus:ring-ocean-500">
                                </div>
                                <span class="text-sm font-medium text-gray-700 group-hover:text-ocean-600 transition-colors">Jadikan alamat ini sebagai alamat utama di profil.</span>
                            </label>
                        </div>
                    </div>

                    {{-- Pilihan Kurir --}}
                    <div x-show="destinationLabel" x-transition class="mt-6">
                        <h3 class="text-md font-bold text-ocean-900 mb-3">Pilih Kurir</h3>

                        {{-- Packing notice --}}
                        <div x-show="packingApplied" class="mb-3 bg-amber-50 border border-amber-200 rounded-xl px-4 py-2.5 flex items-start gap-2">
                            <svg class="w-4 h-4 text-amber-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            <p class="text-xs text-amber-700"><strong>Biaya Packing Khusus</strong> (Rp <span x-text="formatRp(packingCostAmount)"></span>) ditambahkan karena <span x-text="packingReason"></span>.</p>
                        </div>

                        {{-- Tab Bayar Langsung / COD --}}
                        <div class="flex gap-2 mb-4">
                            <button type="button"
                                @click="shippingPaymentType = 'prepaid'; selectedCourierIndex = null; selectedShippingCost = 0; selectedCourierName = '';"
                                :class="shippingPaymentType === 'prepaid' ? 'bg-ocean-500 text-white shadow-lg shadow-ocean-500/25' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                class="flex-1 py-2.5 px-4 rounded-xl font-bold text-xs transition-all uppercase tracking-wide">
                                Bayar Langsung
                            </button>
                            <button type="button"
                                @click="shippingPaymentType = 'cod'; selectedCourierIndex = null; selectedShippingCost = 0; selectedCourierName = '';"
                                :class="shippingPaymentType === 'cod' ? 'bg-green-500 text-white shadow-lg shadow-green-500/25' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                class="flex-1 py-2.5 px-4 rounded-xl font-bold text-xs transition-all uppercase tracking-wide">
                                Bayar di Tempat (COD)
                            </button>
                        </div>

                        {{-- Info COD --}}
                        <div x-show="shippingPaymentType === 'cod'" class="mb-3 bg-green-50 border border-green-200 rounded-xl px-4 py-2.5">
                            <p class="text-xs text-green-700">Ongkos kirim dibayar tunai ke kurir saat barang diterima. Total pembayaran online hanya harga produk.</p>
                        </div>

                        {{-- Loading ongkir --}}
                        <div x-show="isCalculating" class="text-center py-8">
                            <svg class="animate-spin h-8 w-8 text-ocean-500 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <p class="text-sm text-gray-500 font-medium">Menghitung ongkos kirim...</p>
                        </div>

                        {{-- Error message --}}
                        <div x-show="shippingError" class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 mb-3">
                            <p class="text-sm text-red-600" x-text="shippingError"></p>
                        </div>

                        {{-- Daftar kurir (Radio Buttons) --}}
                        <div id="shipping-methods-container" x-show="!isCalculating && currentServices.length > 0" class="space-y-2">
                            <template x-for="(svc, index) in currentServices" :key="index">
                                <label class="cursor-pointer block">
                                    <input type="radio" name="courier_selection" :value="index"
                                        @change="selectCourier(svc)"
                                        x-model="selectedCourierIndex"
                                        class="hidden peer">
                                    <div class="p-4 border-2 border-gray-200 rounded-xl peer-checked:border-ocean-500 peer-checked:bg-ocean-50 hover:border-gray-300 transition-all">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="font-semibold text-gray-800 text-sm">
                                                    <span x-text="svc.courier_name"></span>
                                                    <span class="text-gray-500 font-normal" x-text="'— ' + svc.service"></span>
                                                </p>
                                                <p class="text-xs text-gray-500 mt-0.5">
                                                    Estimasi: <span x-text="svc.etd"></span> hari
                                                    <template x-if="svc.packing_cost > 0">
                                                        <span class="text-amber-600 ml-1">(termasuk packing Rp <span x-text="formatRp(svc.packing_cost)"></span>)</span>
                                                    </template>
                                                </p>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-bold text-ocean-600 text-sm whitespace-nowrap">Rp <span x-text="formatRp(svc.total_cost)"></span></p>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </template>
                        </div>

                        {{-- No services message --}}
                        <div x-show="!isCalculating && currentServices.length === 0 && !shippingError && destinationLabel" class="text-center py-6">
                            <p class="text-sm text-gray-500" x-text="shippingPaymentType === 'cod' ? 'Tidak ada layanan COD untuk tujuan ini.' : 'Tidak ada layanan kurir tersedia.'"></p>
                        </div>
                    </div>
                </div>

                {{-- Info Ambil di Toko --}}
                <div x-show="shippingMethod === 'pickup'" x-transition class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-ocean-900 mb-4">Lokasi Pengambilan</h2>
                    <div class="bg-ocean-50 rounded-xl p-4 border border-ocean-200">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-ocean-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                            <div>
                                <p class="font-semibold text-ocean-900">Majalengka, Jawa Barat</p>
                                <p class="text-sm text-gray-600 mt-1">Silakan datang ke toko kami untuk mengambil pesanan.</p>
                                <div class="mt-4 flex flex-wrap gap-2">
                                    <a href="https://wa.me/6287740111563?text=Halo%20Admin%20BetafishIT,%20saya%20ingin%20mengambil%20pesanan%20saya%20di%20toko."
                                        target="_blank"
                                        class="inline-flex items-center gap-2.5 py-3 px-6 bg-[#25D366] hover:bg-[#20ba59] text-white rounded-xl font-bold text-sm transition-all shadow-md active:scale-95">
                                        <svg class="w-5 h-5 fill-white" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.883 1.027 4.009 1.569 6.163 1.569h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                        Hubungi Admin via WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Voucher --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-lg font-bold text-ocean-900 mb-4">Voucher</h2>
                    <div class="flex gap-2">
                        <input type="text" x-model="voucherInput" placeholder="Masukkan kode voucher"
                            class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-sm"
                            :disabled="isLoadingVoucher">
                        <button type="button" @click="applyVoucher()"
                            class="px-6 py-3 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-bold text-sm transition disabled:bg-gray-300"
                            :disabled="!voucherInput || isLoadingVoucher">
                            <span x-show="!isLoadingVoucher">Pakai</span>
                            <span x-show="isLoadingVoucher">...</span>
                        </button>
                    </div>
                    <p x-show="voucherMessage" x-text="voucherMessage"
                        class="mt-2 text-xs" :class="voucherValid ? 'text-green-600' : 'text-red-600'"></p>
                </div>

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                        <ul class="text-sm text-red-600 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Right: Summary --}}
            <div>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24">
                    <h2 class="text-lg font-bold text-ocean-900 mb-4">Ringkasan Pesanan</h2>

                    <div class="space-y-3 mb-6">
                        @foreach($cartItems as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 truncate mr-2">
                                    {{ $item['product']->name }}
                                    @if($item['slot_number'])
                                        <strong class="text-ocean-600 ml-1">#{{ $item['slot_number'] }}</strong>
                                    @endif
                                    x{{ $item['qty'] }}
                                </span>
                                <span class="font-medium text-gray-800 whitespace-nowrap">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-gray-100 pt-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Subtotal</span>
                            <span class="font-medium">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Ongkir</span>
                            <span class="font-medium" id="summary-shipping-cost">
                                <template x-if="shippingMethod === 'pickup'">
                                    <span class="text-green-600">Gratis</span>
                                </template>
                                <template x-if="shippingMethod === 'delivery' && selectedShippingCost > 0">
                                    <span>
                                        Rp <span x-text="formatRp(selectedShippingCost)"></span>
                                        <template x-if="shippingPaymentType === 'cod'">
                                            <span class="text-xs text-green-600 block">(Bayar ke kurir)</span>
                                        </template>
                                    </span>
                                </template>
                                <template x-if="shippingMethod === 'delivery' && selectedShippingCost === 0">
                                    <span class="text-gray-400 text-xs">Pilih kurir</span>
                                </template>
                            </span>
                        </div>
                        <template x-if="discountAmount > 0">
                            <div class="flex justify-between text-sm text-green-600 font-medium">
                                <span>Diskon Voucher</span>
                                <span x-text="'-Rp ' + formatRp(discountAmount)"></span>
                            </div>
                        </template>
                        <div class="border-t border-gray-100 pt-3">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-ocean-900">Total Pembayaran</span>
                                <span class="font-extrabold text-2xl text-ocean-600 ml-auto" id="summary-grand-total"
                                    x-text="'Rp ' + formatRp(grandTotal)"></span>
                            </div>
                            <template x-if="shippingPaymentType === 'cod' && selectedShippingCost > 0 && shippingMethod === 'delivery'">
                                <p class="text-xs text-green-600 mt-1 text-right">
                                    + Ongkir Rp <span x-text="formatRp(selectedShippingCost)"></span> dibayar ke kurir
                                </p>
                            </template>
                        </div>
                    </div>

                    <button type="submit"
                        :disabled="shippingMethod === 'delivery' && (selectedShippingCost === 0 || !selectedCourierName)"
                        class="w-full mt-6 py-4 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-bold text-lg transition-all duration-300 shadow-lg shadow-ocean-500/25 disabled:bg-gray-300 disabled:shadow-none disabled:cursor-not-allowed">
                        <span x-show="shippingMethod === 'delivery' && (selectedShippingCost === 0 || !selectedCourierName)">Pilih kurir terlebih dahulu</span>
                        <span x-show="shippingMethod !== 'delivery' || (selectedShippingCost > 0 && selectedCourierName)">Bayar Sekarang</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@section('scripts')
<script>
function checkoutForm() {
    return {
        shippingMethod: 'delivery',
        shippingPaymentType: 'prepaid',

        // Region dropdowns
        provinces: [],
        cities: [],
        districts: [],
        villages: [],
        selectedProvinceId: '',
        selectedCityId: '',
        selectedDistrictId: '',
        selectedVillageId: '',
        isLoadingProvinces: false,
        isLoadingCities: false,
        isLoadingDistricts: false,
        isLoadingVillages: false,

        // Profile data for auto-sync
        profileProvince: '{{ auth()->user()->province }}',
        profileCity: '{{ auth()->user()->city }}',
        profileDistrict: '{{ auth()->user()->district }}',
        profileVillage: '{{ auth()->user()->village }}',

        // Selected destination info
        destinationLabel: '',
        selectedProvinceName: '',
        selectedCityName: '',
        selectedDistrictName: '',
        selectedVillageName: '',

        // Shipping calculation
        isCalculating: false,
        shippingError: '',
        regularServices: [],
        codServices: [],
        packingApplied: false,
        packingCostAmount: 0,
        packingReason: '',

        // Selected courier
        selectedCourierIndex: null,
        selectedShippingCost: 0,
        selectedCourierName: '',

        // Voucher
        voucherInput: '{{ session('voucher_code') }}',
        discountAmount: {{ $discountAmount ?? 0 }},
        voucherMessage: '',
        voucherValid: {{ $discountAmount > 0 ? 'true' : 'false' }},
        isLoadingVoucher: false,

        // Data dari backend
        subtotal: {{ $total }},
        totalWeight: {{ $totalWeight ?? 1000 }},
        needsPacking: {{ ($needsPacking ?? false) ? 'true' : 'false' }},
        hasAquarium: {{ ($hasAquarium ?? false) ? 'true' : 'false' }},
        totalFishQty: {{ $totalFishQty ?? 0 }},

        get currentServices() {
            return this.shippingPaymentType === 'cod' ? this.codServices : this.regularServices;
        },

        get grandTotal() {
            let total = this.subtotal - this.discountAmount;
            if (this.shippingMethod === 'delivery' && this.shippingPaymentType === 'prepaid') {
                total += this.selectedShippingCost;
            }
            return Math.max(0, total);
        },

        async init() {
            await this.loadProvinces();
            
            // Auto-populate from profile if data exists
            if (this.profileProvince) {
                const prov = this.provinces.find(p => p.name.toLowerCase() === this.profileProvince.toLowerCase());
                if (prov) {
                    this.selectedProvinceId = prov.id;
                    await this.onProvinceChange(true);
                    
                    if (this.profileCity) {
                        const city = this.cities.find(c => c.name.toLowerCase() === this.profileCity.toLowerCase());
                        if (city) {
                            this.selectedCityId = city.id;
                            await this.onCityChange(true);
                            
                            if (this.profileDistrict) {
                                const dist = this.districts.find(d => d.name.toLowerCase() === this.profileDistrict.toLowerCase());
                                if (dist) {
                                    this.selectedDistrictId = dist.id;
                                    await this.onDistrictChange(true);
                                    
                                    if (this.profileVillage) {
                                        const vill = this.villages.find(v => v.name.toLowerCase() === this.profileVillage.toLowerCase());
                                        if (vill) {
                                            this.selectedVillageId = vill.id;
                                            this.onVillageChange();
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        },

        onShippingMethodChange() {
            if (this.shippingMethod === 'pickup') {
                this.selectedShippingCost = 0;
                this.selectedCourierName = '';
                this.selectedCourierIndex = null;
                this.shippingPaymentType = 'prepaid';
            }
        },

        async loadProvinces() {
            this.isLoadingProvinces = true;
            try {
                const res = await fetch('/shipping/provinces');
                const json = await res.json();
                if (json.success && json.data) {
                    this.provinces = json.data;
                }
            } catch (e) {
                console.error('Failed to load provinces:', e);
            } finally {
                this.isLoadingProvinces = false;
            }
        },

        async onProvinceChange(isAuto = false) {
            // Reset downstream
            if (!isAuto) {
                this.selectedCityId = '';
                this.selectedDistrictId = '';
                this.selectedVillageId = '';
                this.cities = [];
                this.districts = [];
                this.villages = [];
                this.destinationLabel = '';
                this.resetCourier();
            }

            if (!this.selectedProvinceId) return;

            // Store province name
            const prov = this.provinces.find(p => p.id === this.selectedProvinceId);
            this.selectedProvinceName = prov ? prov.name : '';

            // Load cities
            this.isLoadingCities = true;
            try {
                const res = await fetch(`/shipping/cities/${this.selectedProvinceId}`);
                const json = await res.json();
                if (json.success && json.data) {
                    this.cities = json.data;
                }
            } catch (e) {
                console.error('Failed to load cities:', e);
            } finally {
                this.isLoadingCities = false;
            }
        },

        async onCityChange(isAuto = false) {
            // Reset downstream
            if (!isAuto) {
                this.selectedDistrictId = '';
                this.selectedVillageId = '';
                this.districts = [];
                this.villages = [];
                this.destinationLabel = '';
                this.resetCourier();
            }

            if (!this.selectedCityId) return;

            // Store city name
            const city = this.cities.find(c => c.id === this.selectedCityId);
            this.selectedCityName = city ? city.name : '';

            // Load districts
            this.isLoadingDistricts = true;
            try {
                const res = await fetch(`/shipping/districts/${this.selectedCityId}`);
                const json = await res.json();
                if (json.success && json.data) {
                    this.districts = json.data;
                }
            } catch (e) {
                console.error('Failed to load districts:', e);
            } finally {
                this.isLoadingDistricts = false;
            }
        },

        async onDistrictChange(isAuto = false) {
            // Reset downstream
            if (!isAuto) {
                this.selectedVillageId = '';
                this.villages = [];
                this.destinationLabel = '';
                this.resetCourier();
            }

            if (!this.selectedDistrictId) return;

            // Store district name
            const dist = this.districts.find(d => d.id === this.selectedDistrictId);
            this.selectedDistrictName = dist ? dist.name : '';

            // Load villages
            this.isLoadingVillages = true;
            try {
                const res = await fetch(`/shipping/villages/${this.selectedDistrictId}`);
                const json = await res.json();
                if (json.success && json.data) {
                    this.villages = json.data;
                }
            } catch (e) {
                console.error('Failed to load villages:', e);
            } finally {
                this.isLoadingVillages = false;
            }
        },

        onVillageChange() {
            if (!this.selectedVillageId) {
                this.destinationLabel = '';
                this.resetCourier();
                return;
            }

            // Store village name
            const vill = this.villages.find(v => v.id === this.selectedVillageId);
            this.selectedVillageName = vill ? vill.name : '';

            // Build destination label
            this.destinationLabel = `${this.selectedVillageName}, ${this.selectedDistrictName}, ${this.selectedCityName}, ${this.selectedProvinceName}`;

            // Calculate shipping
            this.calculateShipping();
        },

        resetCourier() {
            this.selectedCourierIndex = null;
            this.selectedShippingCost = 0;
            this.selectedCourierName = '';
            this.regularServices = [];
            this.codServices = [];
            this.shippingError = '';
        },

        clearDestination() {
            this.selectedProvinceId = '';
            this.selectedCityId = '';
            this.selectedDistrictId = '';
            this.cities = [];
            this.districts = [];
            this.destinationLabel = '';
            this.selectedProvinceName = '';
            this.selectedCityName = '';
            this.selectedDistrictName = '';
            this.resetCourier();
        },

        async calculateShipping() {
            if (!this.destinationLabel) return;

            this.isCalculating = true;
            this.shippingError = '';
            this.regularServices = [];
            this.codServices = [];

            // Determine packing reason
            let packingReason = '';
            if (this.hasAquarium) packingReason = 'pesanan mengandung aquarium';
            else if (this.totalFishQty > 10) packingReason = 'jumlah ikan lebih dari 10 ekor';

            try {
                const res = await fetch('{{ route('shipping.calculateCost') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        province_name: this.selectedProvinceName,
                        city_name: this.selectedCityName,
                        district_name: this.selectedDistrictName,
                        village_name: this.selectedVillageName,
                        weight: this.totalWeight,
                        item_value: this.subtotal,
                        needs_packing: this.needsPacking,
                        packing_reason: packingReason,
                    })
                });

                const json = await res.json();

                if (json.success) {
                    this.regularServices = json.regular_services || [];
                    this.codServices = json.cod_services || [];
                    this.packingApplied = json.packing_applied || false;
                    this.packingCostAmount = json.packing_cost || 0;
                    this.packingReason = json.packing_reason || '';
                } else {
                    this.shippingError = json.message || 'Gagal menghitung ongkos kirim.';
                }
            } catch (e) {
                console.error('Calculate shipping failed:', e);
                this.shippingError = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
            } finally {
                this.isCalculating = false;
            }
        },

        selectCourier(svc) {
            this.selectedShippingCost = svc.total_cost;
            this.selectedCourierName = svc.courier_name + ' - ' + svc.service;
        },

        async applyVoucher() {
            if (!this.voucherInput) return;

            this.isLoadingVoucher = true;
            this.voucherMessage = '';

            try {
                const response = await fetch('{{ route('checkout.checkVoucher') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        voucher_code: this.voucherInput,
                        items: '{{ request('items') }}'
                    })
                });

                const result = await response.json();

                if (result.valid) {
                    this.discountAmount = result.discount;
                    this.voucherValid = true;
                    this.voucherMessage = result.message;
                } else {
                    this.discountAmount = 0;
                    this.voucherValid = false;
                    this.voucherMessage = result.message;
                }
            } catch (e) {
                console.error('Voucher check failed:', e);
                this.voucherMessage = 'Terjadi kesalahan sistem.';
                this.voucherValid = false;
            } finally {
                this.isLoadingVoucher = false;
            }
        },

        formatRp(n) {
            return new Intl.NumberFormat('id-ID').format(n);
        }
    }
}
</script>
@endsection
@endsection
