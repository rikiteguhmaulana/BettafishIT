    {{-- FOOTER --}}
    <footer class="bg-ocean-900 text-gray-300 mt-16 border-t border-ocean-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 md:gap-12">
                
                {{-- 1. Brand & Kontak (Accordion on Mobile: "Tentang Kami") --}}
                <div x-data="{ open: false }" class="md:col-span-1 border-b border-ocean-800 md:border-none pb-4 md:pb-0">
                    <button @click="open = !open" class="flex justify-between items-center w-full md:hidden py-2 text-white font-semibold group">
                        <span>Tentang Kami</span>
                        <svg class="w-5 h-5 text-ocean-400 transition-transform duration-200 group-hover:text-white" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <div :class="open ? 'block mt-4' : 'hidden md:block'" class="space-y-6">
                        <div>
                            <a href="{{ route('home') }}" class="flex items-center space-x-3 mb-4">
                                <img src="{{ asset('storage/logo/logo_bettafishit.png') }}" alt="BettafishIT Logo" class="h-10 w-10 rounded-full object-cover aspect-square">
                                <span class="text-xl font-bold text-white tracking-tight">Bettafish<span class="text-ocean-400">IT</span></span>
                            </a>
                            <p class="text-ocean-200/80 text-sm leading-relaxed">
                                Solusi terbaik untuk kebutuhan ikan hias premium dan perlengkapan aquarium Anda.
                            </p>
                        </div>

                        @php
                            $adminUser = \App\Models\User::where('role', 'admin')->first();
                        @endphp
                        
                        <div class="space-y-3">
                            <div class="flex items-start gap-3 text-sm group">
                                <div class="w-8 h-8 rounded-lg bg-ocean-800/50 flex items-center justify-center shrink-0 group-hover:bg-ocean-700 transition">
                                    <svg class="w-4 h-4 text-ocean-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </div>
                                <span class="py-1">{{ $adminUser->phone ?? '0877-4011-1563' }}</span>
                            </div>
                            <div class="flex items-start gap-3 text-sm group">
                                <div class="w-8 h-8 rounded-lg bg-ocean-800/50 flex items-center justify-center shrink-0 group-hover:bg-ocean-700 transition">
                                    <svg class="w-4 h-4 text-ocean-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <span class="py-1">{{ $adminUser->address ?? 'Majalengka, Jawa Barat' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. Syarat & Ketentuan (Was: Tentang Kami) --}}
                <div x-data="{ open: false }" class="border-b border-ocean-800 md:border-none pb-4 md:pb-0">
                    <button @click="open = !open" class="flex justify-between items-center w-full md:hidden py-2 text-white font-semibold group">
                        <span>Syarat & Ketentuan</span>
                        <svg class="w-5 h-5 text-ocean-400 transition-transform duration-200 group-hover:text-white" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <h3 class="hidden md:block text-lg font-bold text-white mb-6">Syarat & Ketentuan</h3>
                    <ul class="space-y-3 text-sm" :class="open ? 'block mt-4' : 'hidden md:block'">
                        <li>
                            <a href="{{ route('terms.product-policy') }}" class="hover:text-ocean-400 transition flex items-center gap-2 group">
                                <span class="w-1.5 h-1.5 rounded-full bg-ocean-600 group-hover:bg-ocean-400 transition"></span> Kebijakan Produk & Kualitas
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('terms.shipping-policy') }}" class="hover:text-ocean-400 transition flex items-center gap-2 group">
                                <span class="w-1.5 h-1.5 rounded-full bg-ocean-600 group-hover:bg-ocean-400 transition"></span> Pengiriman & Risiko
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('terms.refund-policy') }}" class="hover:text-ocean-400 transition flex items-center gap-2 group">
                                <span class="w-1.5 h-1.5 rounded-full bg-ocean-600 group-hover:bg-ocean-400 transition"></span> Pengembalian & Refund
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('terms.user-rights') }}" class="hover:text-ocean-400 transition flex items-center gap-2 group">
                                <span class="w-1.5 h-1.5 rounded-full bg-ocean-600 group-hover:bg-ocean-400 transition"></span> Hak & Kewajiban
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- 3. Metode Pembayaran --}}
                <div x-data="{ open: false }" class="border-b border-ocean-800 md:border-none pb-4 md:pb-0">
                    <button @click="open = !open" class="flex justify-between items-center w-full md:hidden py-2 text-white font-semibold group">
                        <span>Metode Pembayaran</span>
                        <svg class="w-5 h-5 text-ocean-400 transition-transform duration-200 group-hover:text-white" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <h3 class="hidden md:block text-lg font-bold text-white mb-6">Metode Pembayaran</h3>
                    <div :class="open ? 'block mt-4' : 'hidden md:block'">
                        <div class="grid grid-cols-4 md:grid-cols-3 gap-2 md:gap-3">
                            @if(file_exists(public_path('storage/payment_method')))
                                @foreach(glob(public_path('storage/payment_method/*')) as $file)
                                    @if(stripos(basename($file), 'ovo') === false) {{-- Hide OVO --}}
                                        <div class="bg-white p-1 md:p-2 rounded md:rounded-lg aspect-[2/1] shadow-sm border border-gray-100 flex items-center justify-center overflow-hidden hover:scale-105 transition-transform duration-300">
                                            <img src="{{ asset('storage/payment_method/' . basename($file)) }}" alt="Payment" class="w-full h-full object-contain">
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                {{-- 4. Metode Pengiriman --}}
                <div x-data="{ open: false }" class="border-b border-ocean-800 md:border-none pb-4 md:pb-0 border-none">
                    <button @click="open = !open" class="flex justify-between items-center w-full md:hidden py-2 text-white font-semibold group">
                        <span>Metode Pengiriman</span>
                        <svg class="w-5 h-5 text-ocean-400 transition-transform duration-200 group-hover:text-white" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div :class="open ? 'block mt-4' : 'hidden md:block'">
                        <h3 class="hidden md:block text-lg font-bold text-white mb-6">Metode Pengiriman</h3>
                        <div class="grid grid-cols-4 md:grid-cols-3 gap-2 md:gap-3 mb-8">
                            @if(file_exists(public_path('storage/delivery_method')))
                                @foreach(glob(public_path('storage/delivery_method/*')) as $file)
                                    <div class="bg-white p-1 md:p-2 rounded md:rounded-lg aspect-[2/1] shadow-sm border border-gray-100 flex items-center justify-center overflow-hidden hover:scale-105 transition-transform duration-300">
                                        <img src="{{ asset('storage/delivery_method/' . basename($file)) }}" alt="Delivery" class="w-full h-full object-contain">
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            {{-- Social Media & Copyright --}}
            <div class="border-t border-ocean-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                    <p class="text-sm text-gray-500 text-center md:text-left order-2 md:order-1">
                        &copy; {{ date('Y') }} BettafishIT. Hak Cipta Dilindungi.
                    </p>
                    
                    <div class="flex gap-4 order-1 md:order-2">
                        <a href="mailto:bettafishit@gmail.com" class="w-10 h-10 rounded-full bg-ocean-800 flex items-center justify-center text-gray-400 hover:bg-white hover:text-ocean-600 transition duration-300" title="Email Kami">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </a>
                        <a href="https://www.instagram.com/bettafish.it/" target="_blank" class="w-10 h-10 rounded-full bg-ocean-800 flex items-center justify-center text-gray-400 hover:bg-[#E1306C] hover:text-white transition duration-300" title="Ikuti Instagram">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="https://www.tiktok.com/@bettafishit" class="w-10 h-10 rounded-full bg-ocean-800 flex items-center justify-center text-gray-400 hover:bg-black hover:text-white transition duration-300" title="Ikuti TikTok">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
