@extends('layouts.app')

@section('title', ($currentCategory ? $currentCategory->name . ' - ' : '') . 'Produk - BetafishIT')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ 
    search: '{{ request('search') }}',
    submit() { $refs.mainForm.submit() }
}">
    <div class="flex flex-col lg:flex-row gap-2 lg:gap-8">
        {{-- Sidebar (Kategori) --}}
        <aside class="lg:w-64 flex-shrink-0">
            {{-- Mobile Category Dropdown --}}
            <div class="lg:hidden">
                <select 
                    onchange="window.location.href = this.value"
                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 outline-none appearance-none font-medium"
                    style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%236B7280%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C/polyline%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 1rem center; background-size: 1.2em;"
                >
                    <option value="{{ route('products.index') }}" {{ !$currentCategory ? 'selected' : '' }}>Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ route('products.index', $cat->slug) }}" {{ ($currentCategory && $currentCategory->id === $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Desktop Sidebar --}}
            <div class="hidden lg:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-50 flex items-center gap-3">
                    <svg class="w-5 h-5 text-ocean-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <h3 class="font-bold text-ocean-900">Kategori</h3>
                </div>
                <div class="px-3 py-4">
                    <ul class="space-y-1">
                        <li>
                            <a href="{{ route('products.index') }}"
                                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all {{ !$currentCategory ? 'bg-ocean-50 border border-ocean-200 text-ocean-600 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                                <div class="w-5 h-5 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                </div>
                                Semua Kategori
                            </a>
                        </li>
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('products.index', $cat->slug) }}"
                                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition-all {{ ($currentCategory && $currentCategory->id === $cat->id) ? 'bg-ocean-50 border border-ocean-200 text-ocean-600 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
                                    <span class="flex-1">{{ $cat->name }}</span>
                                    <span class="text-[10px] bg-blue-500/10 text-blue-600 px-2 py-0.5 rounded-full font-bold border border-blue-100/50">{{ $cat->products_count }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1">
            {{-- Search Bar (Full Width Top) --}}
            <div class="mb-1 lg:mb-6">
                <form x-ref="mainForm" action="{{ route('products.index', $currentCategory->slug ?? '') }}" method="GET" class="relative group">
                    @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-ocean-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input 
                        type="text" 
                        name="search" 
                        x-model="search"
                        @input.debounce.1300ms="submit()"
                        placeholder="Cari produk..."
                        class="w-full pl-12 pr-12 py-4 bg-white border border-gray-100 shadow-sm rounded-2xl text-base focus:ring-4 focus:ring-ocean-500/10 focus:border-ocean-500 outline-none transition-all"
                    >
                    <button 
                        type="button" 
                        x-show="search.length > 0" 
                        @click="window.location.href = '{{ route('products.index', $currentCategory->slug ?? '') }}' + (new URLSearchParams(window.location.search).has('sort') ? '?sort=' + new URLSearchParams(window.location.search).get('sort') : '')" 
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 hover:text-gray-500 transition-colors z-10 cursor-pointer"
                    >
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    </button>
                </form>
            </div>

            {{-- Title & Sorting Row --}}
            <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-2">
                <div class="hidden md:block">
                    <h1 class="text-3xl font-bold text-ocean-900">{{ $currentCategory ? $currentCategory->name : 'Semua Produk' }}</h1>
                </div>
                
                <div class="flex flex-col md:flex-row items-start md:items-center gap-2 md:gap-4 mt-2 md:mt-0">
                    <span class="text-sm text-gray-400 font-medium md:inline hidden">Urutkan:</span>
                    <select 
                        onchange="window.location.href = this.value"
                        class="w-full md:w-auto min-w-[140px] px-3 py-2 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 outline-none cursor-pointer focus:border-ocean-500 transition-all appearance-none"
                        style="background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%236B7280%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C/polyline%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 0.7rem center; background-size: 1em;"
                    >
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'terbaru']) }}" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'terlaris']) }}" {{ request('sort') == 'terlaris' ? 'selected' : '' }}>Terlaris</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'termurah']) }}" {{ request('sort') == 'termurah' ? 'selected' : '' }}>Harga: Terendah</option>
                        <option value="{{ request()->fullUrlWithQuery(['sort' => 'termahal']) }}" {{ request('sort') == 'termahal' ? 'selected' : '' }}>Harga: Tertinggi</option>
                    </select>
                </div>
            </div>

            {{-- Product Count Info --}}
            <div class="mb-4 md:mb-8">
                <p class="text-sm text-gray-500">Menampilkan {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk</p>
            </div>

            {{-- Products Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-6">
                @forelse($products as $product)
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
                                <div class="absolute top-2 left-2 bg-red-500 text-white text-[10px] md:text-xs font-bold px-1.5 py-0.5 md:px-2 md:py-1 rounded-md md:rounded-lg">
                                    -{{ round((($product->price - $product->discount_price) / $product->price) * 100) }}%
                                </div>
                            @endif

                            @if($product->stock <= 0)
                                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                                    <span class="bg-red-500 text-white px-3 py-1 rounded-lg font-bold text-sm">Habis</span>
                                </div>
                            @endif
                        </div>
                        <div class="p-3 md:p-4">
                            <p class="text-[10px] md:text-xs text-ocean-500 font-medium mb-1 truncate">{{ $product->category->name ?? '' }}</p>
                            <h3 class="font-semibold text-gray-800 text-sm mb-0.5 line-clamp-2">{{ $product->name }}</h3>
                            <div class="flex flex-col gap-1 mt-auto">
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
                                <div class="mt-2 flex items-center gap-1 text-[10px] bg-gray-50 px-2 py-0.5 rounded-lg border border-gray-100 text-gray-500 font-medium w-fit">
                                    <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                    {{ $product->sold_count }} Terjual
                                </div>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-16 text-gray-400">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                        <p class="text-lg font-medium">Produk tidak ditemukan</p>
                        <p class="text-sm mt-1">Coba ubah kategori atau kata kunci pencarian.</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
@media (max-width: 768px) {
    footer {
        display: none !important;
    }
}
</style>
@endsection
