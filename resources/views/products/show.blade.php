@extends('layouts.app')

@section('title', $product->name . ' - BetafishIT')

@section('hide_footer', true)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Breadcrumb --}}
    <nav class="flex items-center text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-ocean-500">Beranda</a>
        <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
        <a href="{{ route('products.index', $product->category->slug ?? '') }}" class="hover:text-ocean-500">{{ $product->category->name ?? 'Produk' }}</a>
        <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
        <span class="text-gray-800 font-medium">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
        {{-- Product Gallery Slider --}}
        @php
            $allImages = collect();
            if ($product->image) {
                $allImages->push(asset('storage/' . $product->image));
            }
            foreach ($product->images as $img) {
                $allImages->push(asset('storage/' . $img->image_path));
            }
        @endphp

        <div class="space-y-4" x-data="{ 
            activeIndex: 0, 
            images: {{ $allImages->toJson() }},
            next() { this.activeIndex = (this.activeIndex + 1) % this.images.length },
            prev() { this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length }
        }">
            {{-- Main Image Display --}}
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 relative group aspect-square">
                @if($allImages->isNotEmpty())
                    <template x-for="(img, index) in images" :key="index">
                        <div x-show="activeIndex === index" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 transform scale-95"
                             x-transition:enter-end="opacity-100 transform scale-100"
                             class="absolute inset-0 w-full h-full">
                            <img :src="img" :alt="'{{ $product->name }} ' + (index + 1)" class="w-full h-full object-cover">
                        </div>
                    </template>

                    {{-- Navigation Arrows (Visible only if > 1 image) --}}
                    <template x-if="images.length > 1">
                        <div>
                            <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white p-2 rounded-full shadow-md text-ocean-600 transition-all opacity-0 group-hover:opacity-100 z-10">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white p-2 rounded-full shadow-md text-ocean-600 transition-all opacity-0 group-hover:opacity-100 z-10">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </template>

                    @if($product->stock <= 0)
                        <div class="absolute inset-0 bg-black/40 flex items-center justify-center z-20">
                            <span class="bg-red-500 text-white px-6 py-2 rounded-xl font-bold text-lg shadow-xl tracking-wider uppercase">Stok Habis</span>
                        </div>
                    @endif
                @else
                    <div class="flex items-center justify-center h-full bg-gradient-to-br from-ocean-100 to-cyan-50">
                        <svg class="w-32 h-32 text-ocean-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
            </div>

            {{-- Thumbnail Selectors --}}
            @if($allImages->count() > 1)
                <div class="flex flex-wrap gap-2 py-2">
                    <template x-for="(img, index) in images" :key="index">
                        <button @click="activeIndex = index" 
                                :class="activeIndex === index ? 'ring-2 ring-ocean-500 scale-105' : 'opacity-60 hover:opacity-100'"
                                class="w-16 h-16 rounded-lg overflow-hidden border border-gray-100 transition-all duration-200">
                            <img :src="img" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>
            @endif
        </div>

        {{-- Product Info --}}
        <div @if($product->is_live_product) 
            x-data="liveProduct('{{ $product->slug }}', {{ (float)$product->price }}, '{{ route('products.getSlotStatus', $product->slug) }}', @js($product->variants->map(fn($v) => [
                'slot_number' => (int)$v->slot_number,
                'status' => $v->status,
                'price' => (float)($v->price > 0 ? $v->price : ($product->discount_price ?? $product->price))
            ])))" 
            @voucher-applied.window="voucherCode = $event.detail"
        @endif>
            <span class="inline-block px-3 py-1 bg-ocean-100 text-ocean-600 text-xs font-semibold rounded-full mb-3">{{ $product->category->name ?? '' }}</span>
            <h1 class="text-2xl md:text-3xl font-bold text-ocean-900 mb-2">{{ $product->name }}</h1>

            <div class="flex items-end gap-3 mb-1">
                @php
                    $effectivePrice = $product->discount_price ?? $product->price;
                    $availableSlots = $product->variants->where('status', 'available');
                    $readyAvailableCount = $availableSlots->count();
                    $minPrice = $product->variants->min('price') ?: $effectivePrice;
                    $maxPrice = $product->variants->max('price') ?: $effectivePrice;
                @endphp
                @if($product->is_live_product)
                    <template x-if="selectedSlot">
                        <span class="text-3xl font-extrabold text-ocean-600" x-text="formatRupiah(selectedPrice)"></span>
                    </template>
                    <template x-if="!selectedSlot">
                        <div class="flex items-end gap-3">
                            @if($minPrice != $maxPrice)
                                <span class="text-3xl font-extrabold text-ocean-600">Rp {{ number_format($minPrice, 0, ',', '.') }} - {{ number_format($maxPrice, 0, ',', '.') }}</span>
                            @else
                                <span class="text-3xl font-extrabold text-ocean-600">Rp {{ number_format($minPrice, 0, ',', '.') }}</span>
                            @endif
                        </div>
                    </template>
                @else
                    @if($product->effective_price < $product->price)
                        <span class="text-3xl font-extrabold text-ocean-600">{{ $product->formatted_effective_price }}</span>
                        <span class="text-lg text-gray-400 line-through">{{ $product->formatted_price }}</span>
                    @else
                        <span class="text-3xl font-extrabold text-ocean-600">{{ $product->formatted_price }}</span>
                    @endif
                @endif
            </div>

            <div class="mb-4 h-6">
                @if($product->is_live_product)
                    <div class="text-sm">
                        {{-- Available/Habis Logic with Zero Delay --}}
                        <div x-data="{ isSelectedSold: false }" x-effect="isSelectedSold = selectedSlot && getStatus(selectedSlot) === 'sold'">
                            {{-- State: Sold Out (Either truly out of stock or selecting a sold slot) --}}
                            <span x-show="isSelectedSold || (availableCount === 0 && slots.length > 0) || (slots.length === 0 && {{ $readyAvailableCount }} === 0)" 
                                  class="font-bold text-red-500 uppercase tracking-wider"
                                  @if($readyAvailableCount > 0) style="display: none;" @endif>
                                Stok: Habis
                            </span>

                            {{-- State: Available --}}
                            <span x-show="!isSelectedSold && (availableCount > 0 || (slots.length === 0 && {{ $readyAvailableCount }} > 0))" 
                                  class="font-medium text-gray-500"
                                  @if($readyAvailableCount === 0) style="display: none;" @endif>
                                Stok: 1
                            </span>
                        </div>
                    </div>
                @else
                    <span class="text-sm text-gray-500">Stok: {{ $product->stock }}</span>
                @endif
            </div>

            {{-- Description --}}
            @if($product->description)
                <div class="bg-gray-50 rounded-xl p-4 mb-4">
                    <h3 class="font-semibold text-ocean-900 mb-1 text-sm">Deskripsi Produk</h3>
                    <p class="text-gray-600 text-xs leading-relaxed">{{ $product->description }}</p>
                </div>
            @endif

            {{-- Selection Logic for Live Product --}}
            @if($product->is_live_product)
                <div class="mt-2 pt-2 border-t border-gray-100" x-cloak>
                    
                    <div class="flex justify-between items-end mb-3">
                        <div>
                            <h3 class="font-bold text-gray-900 text-sm">Pilih Kode Ikan:</h3>
                        </div>
                        <div class="text-right">
                            <template x-if="selectedSlot">
                                <span class="text-[10px] text-ocean-500 font-bold bg-ocean-50 px-2 py-0.5 rounded-full">Kode #<span x-text="selectedSlot"></span> Terpilih</span>
                            </template>
                        </div>
                    </div>

                    {{-- Error States --}}
                    <div x-show="errorMessage" class="mb-4 p-3 bg-red-50 text-red-600 rounded-lg text-xs font-semibold border border-red-100" x-text="errorMessage"></div>

                    <div class="grid grid-cols-5 sm:grid-cols-10 gap-2 mb-6">
                        @foreach($product->variants as $variant)
                            @php 
                                $vNumber = (int)$variant->slot_number; 
                                $isSold = $variant->status !== 'available';
                            @endphp
                            <button type="button" 
                                @click="selectSlot({{ $vNumber }}, getStatus({{ $vNumber }}), getPrice({{ $vNumber }}))"
                                class="aspect-square flex flex-col items-center justify-center rounded-lg border text-xs font-bold transition-all duration-200 relative overflow-hidden shadow-sm pt-0.5 
                                {{ $isSold ? 'bg-white text-gray-300 border-gray-100' : 'bg-white text-gray-700 border-gray-100 hover:border-ocean-300 hover:bg-ocean-50' }}"
                                :class="{
                                    'bg-white text-ocean-600 border-ocean-500 ring-2 ring-ocean-500 scale-[1.05] z-10': selectedSlot == {{ $vNumber }},
                                    'bg-white text-gray-300 border-gray-100': getStatus({{ $vNumber }}) !== 'available' && selectedSlot != {{ $vNumber }},
                                    'bg-white text-gray-700 border-gray-100 hover:border-ocean-300 hover:bg-ocean-50': getStatus({{ $vNumber }}) === 'available' && selectedSlot != {{ $vNumber }}
                                }">
                                <span class="relative z-10 {{ $isSold ? 'opacity-40' : '' }}" 
                                      :class="getStatus({{ $vNumber }}) !== 'available' ? 'opacity-40' : ''">
                                    {{ $vNumber }}
                                </span>
                                
                                {{-- Sold Label: Removed as per request, keeping only number --}}
                                @if($isSold)
                                    <div class="absolute inset-0 bg-white/40 backdrop-blur-[0.5px] z-0" x-show="slots.length === 0 || getStatus({{ $vNumber }}) === 'sold'"></div>
                                @endif
                                <template x-if="getStatus({{ $vNumber }}) === 'sold'" x-cloak>
                                    <div class="absolute inset-0 bg-white/40 backdrop-blur-[0.5px] z-0" x-show="getStatus({{ $vNumber }}) === 'sold'"></div>
                                </template>
                            </button>
                        @endforeach
                    </div>

                    @auth
                        <form action="{{ route('cart.add') }}" method="POST" id="live-product-form">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="slot_number" :value="selectedSlot">
                            <input type="hidden" name="qty" value="1">
                            <input type="hidden" name="voucher_code" x-model="voucherCode">
                        </form>

                        @include('products.partials.voucher_form', ['product' => $product])

                        <div class="flex gap-3 mt-6">
                            <a :href="'https://wa.me/6287740111563?text=Halo, saya ingin bertanya tentang produk {{ urlencode($product->name) }}' + (selectedSlot ? ' (Kode %23' + selectedSlot + ')' : '') + ' ini: {{ url()->current() }}'" target="_blank"
                                class="w-14 h-12 flex items-center justify-center bg-white border border-green-500 text-green-500 rounded-xl hover:bg-green-50 transition"
                                title="Tanya Produk via WhatsApp">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </a>
                            <button type="submit" form="live-product-form" :disabled="!selectedSlot || getStatus(selectedSlot) !== 'available'"
                                class="w-14 h-12 flex items-center justify-center bg-white border border-ocean-600 text-ocean-600 rounded-xl hover:bg-ocean-50 transition disabled:opacity-50 disabled:cursor-not-allowed"
                                title="Tambah ke Troli">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                            </button>
                            <button type="submit" form="live-product-form" name="direct_checkout" value="1" :disabled="!selectedSlot || getStatus(selectedSlot) !== 'available'"
                                class="flex-1 h-12 bg-ocean-600 text-white rounded-xl font-bold hover:bg-ocean-700 shadow-lg transition disabled:bg-gray-300 disabled:shadow-none disabled:cursor-not-allowed">
                                <span x-text="(selectedSlot && getStatus(selectedSlot) === 'sold') ? 'Stok Habis' : (availableCount > 0 ? 'Beli Sekarang' : 'Stok Habis')">
                                    {{ $readyAvailableCount > 0 ? 'Beli Sekarang' : 'Stok Habis' }}
                                </span>
                            </button>
                        </div>
                    @else
                        <div class="mt-6">
                            <button type="button" @click="window.location.href='{{ route('login') }}'" class="block w-full py-4 bg-ocean-500 text-white rounded-xl font-bold text-center hover:bg-ocean-600 shadow-lg transition">Login untuk Membeli</button>
                        </div>
                    @endauth
                </div>
            @else
                {{-- Standard Product Flow --}}
                @auth
                    <form action="{{ route('cart.add') }}" method="POST" class="mt-6" x-data="{ qty: 1, voucherCode: '' }" @voucher-applied.window="voucherCode = $event.detail">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="voucher_code" x-model="voucherCode">
                        
                        <div class="flex items-center gap-4 mb-6">
                            <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden bg-white">
                                <button type="button" @click="qty > 1 ? qty-- : null" class="px-4 py-2 hover:bg-gray-50 text-gray-500 font-bold">-</button>
                                <input type="number" name="qty" x-model="qty" class="w-12 text-center border-none focus:ring-0 text-sm font-bold" readonly min="1">
                                <button type="button" @click="qty < {{ $product->stock }} ? qty++ : null" class="px-4 py-2 hover:bg-gray-50 text-gray-500 font-bold">+</button>
                            </div>
                            <span class="text-sm text-gray-400">Tersedia {{ $product->stock }} unit</span>
                        </div>

                        @include('products.partials.voucher_form', ['product' => $product])

                        <div class="flex gap-3 mt-6">
                            <a href="https://wa.me/6287740111563?text=Halo, saya ingin bertanya tentang produk {{ urlencode($product->name) }} ini: {{ url()->current() }}" target="_blank"
                                class="w-14 h-12 flex items-center justify-center bg-white border border-green-500 text-green-500 rounded-xl hover:bg-green-50 transition"
                                title="Tanya Produk via WhatsApp">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </a>
                            <button type="submit" class="w-14 h-12 flex items-center justify-center bg-white border border-ocean-600 text-ocean-600 rounded-xl hover:bg-ocean-50 transition" title="Tambah ke Troli">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                            </button>
                            <button type="submit" name="direct_checkout" value="1" class="flex-1 h-12 bg-ocean-600 text-white rounded-xl font-bold hover:bg-ocean-700 shadow-lg transition">
                                Beli Sekarang
                            </button>
                        </div>
                    </form>
                @else
                    <div class="mt-6">
                        <button type="button" @click="window.location.href='{{ route('login') }}'" class="block w-full py-4 bg-ocean-500 text-white rounded-xl font-bold text-center hover:bg-ocean-600 shadow-lg transition">Login untuk Membeli</button>
                    </div>
                @endauth
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function formatRupiah(angka) {
        return 'Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(angka);
    }

    document.addEventListener('alpine:init', () => {
        Alpine.data('liveProduct', (slug, basePrice, fetchUrl, initialSlots = []) => ({
            slots: initialSlots,
            selectedSlot: null,
            selectedPrice: basePrice,
            basePrice: basePrice,
            fetchUrl: fetchUrl,
            slug: slug,
            errorMessage: '',
            isLoading: false,
            availableCount: 0,
            voucherCode: '',

            init() {
                this.updateAvailableCount();
                
                // Polling for live status updates
                setInterval(() => this.fetchStatus(), 5000);
            },

            updateAvailableCount() {
                this.availableCount = this.slots.filter(s => s.status === 'available').length;
            },

            getStatus(num) {
                const s = this.slots.find(x => x.slot_number == num);
                return s ? s.status : 'available';
            },

            getPrice(num) {
                const s = this.slots.find(x => x.slot_number == num);
                return s ? s.price : this.basePrice;
            },

            selectSlot(num, status, price) {
                this.selectedSlot = num;
                this.selectedPrice = price;
                this.errorMessage = '';
            },

            fetchStatus() {
                fetch(this.fetchUrl)
                    .then(res => res.json())
                    .then(data => {
                        this.slots = data;
                        this.updateAvailableCount();
                        if (this.selectedSlot) {
                            const current = this.slots.find(x => x.slot_number == this.selectedSlot);
                            if (!current || current.status !== 'available') {
                                // No longer reset or show error, just keep selected but buttons will be disabled by reactive logic
                            }
                        }
                    })
                    .catch(err => console.debug('Polling silent fail'));
            }
        }));
    });
</script>
@endsection

