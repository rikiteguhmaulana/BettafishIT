@extends('layouts.app')

@section('title', 'BetafishIT - Toko Ikan Hias & Aquarium Terlengkap')

@section('content')
    {{-- HERO BANNER --}}
    <section id="hero-section" class="relative bg-ocean-900 overflow-hidden min-h-[500px] flex items-center">
        {{-- Background Image --}}
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('storage/home/tampilanutama.png') }}" alt="Hero Background" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-ocean-950/40"></div> {{-- Overlay to ensure text readability --}}
        </div>
        
        <div class="absolute inset-0 opacity-20 pointer-events-none">
            <div class="absolute top-10 left-10 w-72 h-72 bg-ocean-500 rounded-full filter blur-3xl"></div>
            <div class="absolute bottom-10 right-10 w-96 h-96 bg-cyan-500 rounded-full filter blur-3xl"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32">
            <div class="text-center">
                <div class="inline-flex items-center px-4 py-2 bg-ocean-800/50 backdrop-blur-sm rounded-full text-ocean-300 text-sm mb-6 border border-ocean-700/50">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" clip-rule="evenodd"/></svg>
                    Koleksi Ikan Hias Terbaik
                </div>
                <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 leading-tight">
                    Temukan Ikan Hias<br>
                    <span class="gradient-text">Impianmu di Sini</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto mb-10 leading-relaxed">
                    Cupang, Guppy, Molly & Perlengkapan Aquarium berkualitas dengan harga terjangkau. Pengiriman aman ke seluruh Indonesia.
                </p>
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                    <a href="{{ route('products.index') }}" class="px-8 py-4 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-semibold text-lg transition-all duration-300 shadow-lg shadow-ocean-500/25 hover:shadow-ocean-500/40 hover:scale-105 sm:w-auto text-center">
                        Lihat Produk
                    </a>
                    <a href="{{ route('gallery.index') }}" class="px-8 py-4 bg-ocean-800/50 hover:bg-ocean-700/50 text-white rounded-xl font-semibold text-lg transition-all duration-300 border border-ocean-600/50 backdrop-blur-sm sm:w-auto text-center">
                        Galeri
                    </a>
                </div>
            </div>
        </div>

        {{-- Wave SVG --}}
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L48 110C96 100 192 80 288 75C384 70 480 80 576 85C672 90 768 90 864 82.5C960 75 1056 60 1152 57.5C1248 55 1344 65 1392 70L1440 75V120H1392C1344 120 1248 120 1152 120C1056 120 960 120 864 120C768 120 672 120 576 120C480 120 384 120 288 120C192 120 96 120 48 120H0Z" fill="#f9fafb"/>
            </svg>
        </div>
    </section>

    {{-- Voucher Section --}}
    @if($vouchers && count($vouchers) > 0)
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 mb-16 relative z-10">
            <div class="text-center mb-8">
                <h2 class="text-2xl md:text-3xl font-bold text-ocean-900">Voucher Spesial</h2>
                <p class="text-gray-500">Klaim voucher dan dapatkan diskon menarik!</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($vouchers as $voucher)
                    <div x-data="{ open: false }" class="flex flex-col group">
                        {{-- Ticket Container --}}
                        <div class="flex h-32 bg-white rounded-2xl shadow-sm border border-ocean-100 overflow-hidden relative transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                            {{-- Left Side (Info) --}}
                            <div class="flex-1 p-4 bg-gradient-to-r from-ocean-500 to-ocean-600 text-white relative flex flex-col justify-center">
                                {{-- Background Decorous Circle --}}
                                <div class="absolute -left-4 top-1/2 -translate-y-1/2 w-8 h-8 bg-gray-50 rounded-full border border-ocean-100 shadow-inner"></div>
                                
                                <div class="pl-4">
                                    <span class="block text-[10px] font-bold uppercase tracking-[0.2em] opacity-80 mb-1">{{ $voucher->subtitle ?? 'OFFICIAL VOUCHER' }}</span>
                                    <div class="flex items-end gap-2 mb-1">
                                        <h3 class="text-3xl font-black leading-none">{{ $voucher->discount_label }}</h3>
                                        <span class="text-sm font-bold opacity-90 mb-0.5">Potongan</span>
                                    </div>
                                    <p class="text-[11px] font-semibold opacity-90 px-2 py-0.5 bg-white/20 rounded w-fit">{{ $voucher->title }}</p>
                                </div>
                            </div>

                            {{-- Middle Dashed Line --}}
                            <div class="w-[2px] border-l-2 border-dashed border-gray-200 relative">
                                <div class="absolute -top-3 -left-[9px] w-4 h-4 bg-gray-50 rounded-full border border-gray-100 shadow-inner"></div>
                                <div class="absolute -bottom-3 -left-[9px] w-4 h-4 bg-gray-50 rounded-full border border-gray-100 shadow-inner"></div>
                            </div>

                            {{-- Right Side (Action/Quota) --}}
                            <div class="w-24 md:w-32 bg-white p-4 flex flex-col items-center justify-center relative">
                                {{-- Background Decorous Circle --}}
                                <div class="absolute -right-4 top-1/2 -translate-y-1/2 w-8 h-8 bg-gray-50 rounded-full border border-ocean-100 shadow-inner"></div>
                                
                                <div class="text-center group-hover:scale-110 transition-transform duration-300">
                                    <span class="block text-2xl font-black text-ocean-600">{{ $voucher->quantity ? $voucher->quantity . 'X' : '∞' }}</span>
                                    <span class="block text-[9px] font-bold text-gray-400 uppercase tracking-wider">Kuota Total</span>
                                </div>
                                <button @click="open = !open" class="mt-2 text-[10px] font-bold text-ocean-500 hover:text-ocean-700 underline transition-colors">
                                    <span x-text="open ? 'Tutup Detail' : 'Lihat Detail'"></span>
                                </button>
                            </div>
                        </div>

                        {{-- Expandable Detail (Fixes Overlapping) --}}
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 -translate-y-4"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-cloak 
                             class="mt-2 bg-white/50 backdrop-blur-sm border border-ocean-50 rounded-xl p-4 shadow-inner">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <div class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Kode Voucher</div>
                                    <p class="font-mono text-lg font-black text-ocean-600 select-all tracking-wider">{{ $voucher->code }}</p>
                                </div>
                                <div class="space-y-3">
                                    <ul class="text-xs text-gray-600 space-y-1.5 list-disc pl-4">
                                        <li>Minimal belanja <span class="text-ocean-600 font-bold">{{ $voucher->formatted_min_purchase }}</span></li>
                                        @if($voucher->max_discount > 0)
                                            <li>Potongan maksimal <span class="text-ocean-600 font-bold">{{ $voucher->formatted_max_discount }}</span></li>
                                        @endif
                                        <li>Batas pemakaian <span class="font-bold text-ocean-600">{{ $voucher->limit_per_user }}x</span> per user</li>
                                        @if($voucher->quantity)
                                            <li>Sisa kuota: <span class="font-bold">{{ max(0, $voucher->quantity - $voucher->used_count) }}</span> penggunaan</li>
                                        @endif
                                        <li class="italic text-gray-400">{{ $voucher->description }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif


    {{-- PRODUK TERLARIS --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-ocean-900 mb-3">Produk <span class="gradient-text">Terlaris</span></h2>
            <p class="text-gray-500 max-w-xl mx-auto">Koleksi ikan hias paling diminati pelanggan kami</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
            @forelse($featuredProducts as $product)
                <a href="{{ route('products.show', $product->slug) }}" class="product-card bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 group">
                    <div class="aspect-square bg-gray-100 relative overflow-hidden">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="flex items-center justify-center h-full bg-gradient-to-br from-ocean-100 to-cyan-50">
                                <svg class="w-16 h-16 text-ocean-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif

                        @if($product->discount_price)
                            <div class="absolute top-2 left-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-lg">
                                -{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <p class="text-xs text-ocean-500 font-medium mb-1">{{ $product->category->name ?? '' }}</p>
                        <h3 class="font-semibold text-gray-800 text-sm mb-0.5 line-clamp-2">{{ $product->name }}</h3>
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mt-1 gap-1 sm:gap-0">
                            <div class="flex flex-wrap items-baseline gap-1.5">
                                @if($product->discount_price)
                                    <span class="text-base md:text-lg font-bold text-ocean-600">{{ $product->formatted_discount_price }}</span>
                                    <span class="text-[10px] md:text-xs text-gray-400 line-through">{{ $product->formatted_price }}</span>
                                @else
                                    <span class="text-base md:text-lg font-bold text-ocean-600">{{ $product->formatted_price }}</span>
                                @endif
                            </div>
                        </div>
                        @if($product->sold_count > 0)
                            <div class="mt-1 flex items-center gap-1 text-[10px] bg-gray-50 px-2 py-0.5 rounded-lg border border-gray-100 text-gray-500 font-medium w-fit">
                                <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                {{ $product->sold_count }} Terjual
                            </div>
                        @endif
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center py-12 text-gray-400">
                    <p>Belum ada produk terlaris.</p>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 bg-ocean-900 hover:bg-ocean-800 text-white rounded-xl font-semibold transition-all duration-300">
                Lihat Semua Produk
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </section>

    {{-- KATEGORI --}}
    <section class="bg-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl md:text-4xl font-bold text-ocean-900 mb-3">Kategori <span class="gradient-text">Produk</span></h2>
                <p class="text-gray-500 max-w-xl mx-auto">Temukan ikan hias dan perlengkapan sesuai kebutuhanmu</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                @foreach($categories as $category)
                    <a href="{{ route('products.index', $category->slug) }}" class="group relative bg-gradient-to-br from-ocean-900 to-ocean-700 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105">
                        <div class="p-6 md:p-8 text-center">
                            <div class="w-16 h-16 mx-auto mb-4 bg-ocean-600/30 rounded-2xl flex items-center justify-center">
                                @if($category->slug === 'ikan-cupang')
                                    <span class="text-3xl">🐟</span>
                                @elseif($category->slug === 'ikan-guppy')
                                    <span class="text-3xl">🐠</span>
                                @elseif($category->slug === 'ikan-molly')
                                    <span class="text-3xl">🐡</span>
                                @else
                                    <span class="text-3xl">🪣</span>
                                @endif
                            </div>
                            <h3 class="text-white font-bold text-lg mb-1">{{ $category->name }}</h3>
                            <p class="text-ocean-300 text-sm">{{ $category->products_count }} Produk</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- KEUNGGULAN --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-start space-x-4">
                <div class="w-12 h-12 bg-ocean-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-ocean-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-ocean-900 mb-1">Packing Aman</h3>
                    <p class="text-gray-500 text-sm">Ikan dikemas dengan styrofoam & oksigen untuk keamanan selama pengiriman.</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-start space-x-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-ocean-900 mb-1">Garansi Ikan Hidup</h3>
                    <p class="text-gray-500 text-sm">Garansi ikan sampai tujuan dalam keadaan hidup & sehat.</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-start space-x-4">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-ocean-900 mb-1">Pengiriman Cepat</h3>
                    <p class="text-gray-500 text-sm">Kirim ke seluruh Indonesia via JNE, J&T, SiCepat & lainnya.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- LOKASI & RATING --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-ocean-900">Lokasi & Ulasan</h2>
            <p class="text-gray-500">Kunjungi toko kami atau lihat apa kata pelanggan</p>
        </div>
        
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                {{-- Map --}}
                <div class="h-96 w-full relative">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.4803491427315!2d108.21221867471594!3d-6.832864893165109!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f2f451bdd07cf%3A0xbe4247edd1a34a4b!2sUniversitas%20Majalengka!5e0!3m2!1sid!2sid!4v1770791245447!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <div class="absolute bottom-4 right-4">
                        <a href="https://maps.app.goo.gl/4EQeMPRw3pyKFBwn9" target="_blank" class="flex items-center gap-2 px-4 py-2 bg-white/90 backdrop-blur-sm hover:bg-white text-ocean-600 rounded-lg font-bold text-sm shadow-lg tracking-wide transition-all border border-ocean-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Lihat Lokasi
                        </a>
                    </div>
                </div>

                {{-- Ratings --}}
                <div class="p-8 lg:p-10 flex flex-col bg-gray-50">
                    <div class="flex items-center mb-6">
                        <span class="text-6xl font-black text-ocean-900 mr-4">4.5</span>
                        <div>
                            <div class="flex text-yellow-400 mb-1">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                    <defs>
                                        <linearGradient id="half">
                                            <stop offset="50%" stop-color="currentColor"/>
                                            <stop offset="50%" stop-color="#D1D5DB" stop-opacity="1"/>
                                        </linearGradient>
                                    </defs>
                                    <path fill="url(#half)" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </div>
                            <p class="text-sm text-gray-500">Berdasarkan 460+ ulasan Google Maps</p>
                        </div>
                    </div>

                    <div class="space-y-4 max-h-[350px] overflow-y-auto pr-2 custom-scrollbar">
                        {{-- Review 1 --}}
                        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="font-bold text-gray-800 text-sm">Denis Andriyana</div>
                                <div class="flex text-yellow-400">
                                    @for($i=0; $i<5; $i++)
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-gray-600 text-xs leading-relaxed italic">"Beli ikan cupang langsung ke toko, pilihannya banyak dan sehat semua. Sangat puas ambil di toko karena bisa milih yang paling lincah!"</p>
                        </div>

                        {{-- Review 2 --}}
                        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="font-bold text-gray-800 text-sm">Asep Kurnia</div>
                                <div class="flex text-yellow-400">
                                    @for($i=0; $i<5; $i++)
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-gray-600 text-xs leading-relaxed italic">"Lokasi strategis dekat kampus, ambil pesanan guppy di toko dilayani dengan sangat baik. Ownernya ramah!"</p>
                        </div>

                        {{-- Review 3 --}}
                        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="font-bold text-gray-800 text-sm">Siti Nurhaliza</div>
                                <div class="flex text-yellow-400">
                                    @for($i=0; $i<5; $i++)
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-gray-600 text-xs leading-relaxed italic">"Toko bersih, ikan molly nya bagus-bagus. Senang bisa milih langsung di tempat dan ikannya awet hidup semua."</p>
                        </div>

                        {{-- Review 4 --}}
                        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="font-bold text-gray-800 text-sm">Deni Ramdani</div>
                                <div class="flex text-yellow-400">
                                    @for($i=0; $i<5; $i++)
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-gray-600 text-xs leading-relaxed italic">"Ambil paket aquascape di toko, ownernya ramah dan kasih edukasi cara perawatan. Top banget layanannya!"</p>
                        </div>

                        {{-- Review 5 --}}
                        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="font-bold text-gray-800 text-sm">Maya Indah</div>
                                <div class="flex text-yellow-400">
                                    @for($i=0; $i<4; $i++)
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    @endfor
                                    <svg class="w-3 h-3 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path fill="url(#half)" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                </div>
                            </div>
                            <p class="text-gray-600 text-xs leading-relaxed italic">"Ikannya bagus, ambil di toko lebih enak bisa liat jenis lain. Cuma pas kesana lagi rame banget jadi nunggu bentar. Selebihnya oke!"</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@section('styles')
<style>
    .ripple {
        position: absolute;
        border: 2px solid rgba(255, 255, 255, 0.5);
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        pointer-events: none;
        z-index: 10;
        transform: translate(-50%, -50%);
        animation: ripple-animation 1s ease-out forwards;
    }

    @keyframes ripple-animation {
        0% {
            width: 0;
            height: 0;
            opacity: 0.8;
            border-width: 3px;
        }
        100% {
            width: 120px;
            height: 120px;
            opacity: 0;
            border-width: 1px;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const hero = document.getElementById('hero-section');
        if (!hero) return;

        let lastRipple = 0;
        const rippleDelay = 40;

        hero.addEventListener('mousemove', (e) => {
            if (window.innerWidth < 1024) return;

            const now = Date.now();
            if (now - lastRipple < rippleDelay) return;
            lastRipple = now;

            const ripple = document.createElement('div');
            ripple.className = 'ripple';
            
            const rect = hero.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';

            hero.appendChild(ripple);

            setTimeout(() => {
                ripple.remove();
            }, 1000);
        });
    });
</script>
@endsection
@endsection
