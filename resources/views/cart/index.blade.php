@extends('layouts.app')

@section('title', 'Keranjang - BetafishIT')

@section('hide_footer', true)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-ocean-900 mb-8">Keranjang Belanja</h1>

    @if(count($cartItems) > 0)
        <div x-data="cartView()">
            {{-- Pilih Semua --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-4 flex items-center gap-3">
                <input type="checkbox" id="selectAll" @change="toggleSelectAll($event.target.checked)" :checked="isAllSelected()"
                    class="w-5 h-5 text-ocean-600 border-gray-300 rounded focus:ring-ocean-500">
                <label for="selectAll" class="text-sm font-semibold text-gray-700 cursor-pointer">Pilih Semua Produk</label>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                @foreach($cartItems as $item)
                    <div class="flex items-center gap-4 p-4 md:p-6 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                        {{-- Checkbox --}}
                        <div class="flex-shrink-0">
                            <input type="checkbox" name="selected_items[]" value="{{ $item['key'] }}" 
                                x-model="selectedItems" @change="calculateTotal()"
                                class="w-5 h-5 text-ocean-600 border-gray-300 rounded focus:ring-ocean-500">
                        </div>

                        {{-- Image --}}
                        <div class="w-16 h-16 md:w-20 md:h-20 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0 relative">
                            @if($item['product']->image)
                                <img src="{{ asset('storage/' . $item['product']->image) }}" alt="{{ $item['product']->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="flex items-center justify-center h-full bg-gradient-to-br from-ocean-100 to-cyan-50">
                                    <svg class="w-8 h-8 text-ocean-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif

                            @if($item['product']->stock <= 0)
                                <div class="absolute inset-0 bg-black/40 flex items-end">
                                    <div class="w-full bg-red-500 text-white text-[10px] py-0.5 text-center font-bold">Habis</div>
                                </div>
                            @elseif($item['product']->stock < 10)
                                <div class="absolute inset-0 flex items-end">
                                    <div class="w-full bg-ocean-500/90 text-white text-[10px] py-0.5 text-center font-bold">Tersisa {{ $item['product']->stock }}</div>
                                </div>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-800 text-sm md:text-base line-clamp-1">
                                {{ $item['product']->name }}
                                @if($item['slot_number'])
                                    <span class="text-ocean-600 font-bold ml-1"> - Kode #{{ $item['slot_number'] }}</span>
                                @endif
                            </h3>
                            <p class="text-ocean-600 font-bold mt-1">Rp {{ number_format($item['subtotal'] / $item['qty'], 0, ',', '.') }}</p>

                            <div class="flex items-center gap-4 mt-2">
                                {{-- Qty Form --}}
                                @if($item['slot_number'])
                                    <div class="px-3 py-0.5 text-xs font-medium bg-gray-100 rounded-lg text-gray-500 border border-gray-200 cursor-not-allowed" title="Live item quantity fixed">
                                        1 Item
                                    </div>
                                @else
                                    <form action="{{ route('cart.update') }}" method="POST" class="flex items-center">
                                        @csrf @method('PUT')
                                        <input type="hidden" name="cart_key" value="{{ $item['key'] }}">
                                        <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden">
                                            <button type="submit" name="qty" value="{{ max(1, $item['qty'] - 1) }}" class="px-2 py-0.5 bg-gray-50 hover:bg-gray-100 text-gray-600 text-xs">−</button>
                                            <span class="px-3 py-0.5 text-xs font-medium">{{ $item['qty'] }}</span>
                                            <button type="submit" name="qty" value="{{ $item['qty'] + 1 }}" class="px-2 py-0.5 bg-gray-50 hover:bg-gray-100 text-gray-600 text-xs">+</button>
                                        </div>
                                    </form>
                                @endif

                                {{-- Remove --}}
                                <form action="{{ route('cart.remove', $item['key']) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Subtotal --}}
                        <div class="text-right hidden sm:block">
                            <p class="text-xs text-gray-500">Subtotal</p>
                            <p class="font-bold text-ocean-900 text-sm">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Total & Checkout --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-6">
                <div class="flex justify-between items-center mb-6">
                    <span class="text-lg font-medium text-gray-600">Total Belanja</span>
                    <span class="text-2xl font-extrabold text-ocean-900" x-text="'Rp ' + formatRp(totalPrice)"></span>
                </div>
                @if(auth()->user()->isAdmin())
                    <button type="button" disabled
                        class="block w-full py-4 bg-gray-400 text-white rounded-xl font-bold text-lg text-center transition-all duration-300 shadow-lg cursor-not-allowed">
                        Mode Preview Admin
                    </button>
                    <p class="text-center text-xs text-gray-400 mt-2 italic">*Silakan login sebagai user biasa untuk melakukan pembelian.</p>
                @else
                    <form action="{{ route('checkout.index') }}" method="GET" @submit="handleCheckout($event)">
                        <input type="hidden" name="items" :value="selectedItems.join(',')">
                        <button type="submit" :disabled="selectedItems.length === 0"
                            class="block w-full py-4 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-bold text-lg text-center transition-all duration-300 shadow-lg shadow-ocean-500/25 disabled:bg-gray-300 disabled:shadow-none disabled:cursor-not-allowed">
                            Lanjut ke Checkout
                        </button>
                    </form>
                @endif
            </div>
        </div>

    @else
        <div class="text-center py-20">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
            <h2 class="text-xl font-bold text-gray-700 mb-2">Keranjang Kosong</h2>
            <p class="text-gray-400 mb-6">Yuk mulai belanja ikan hias favoritmu!</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-semibold transition">
                Mulai Belanja
            </a>
        </div>
    @endif
</div>
@section('scripts')
<script>
function cartView() {
    return {
        selectedItems: [], 
        cartItems: @json($cartItems),
        totalPrice: 0,

        init() {
            // Ambil key item terakhir yang ditambahkan dari session
            const lastKey = "{{ session('last_added_key') }}";
            if (lastKey) {
                this.selectedItems = [String(lastKey)];
            } else {
                // Default pilih semua jika baru buka keranjang tanpa aksi tambah
                this.selectedItems = this.cartItems.map(item => String(item.key));
            }
            
            this.calculateTotal();
            
            // Re-calculate total whenever selectedItems changes
            this.$watch('selectedItems', () => {
                this.calculateTotal();
            });
        },

        calculateTotal() {
            this.totalPrice = this.cartItems.reduce((sum, item) => {
                if (this.selectedItems.includes(String(item.key))) {
                    return sum + parseInt(item.subtotal);
                }
                return sum;
            }, 0);
        },

        toggleSelectAll(checked) {
            if (checked) {
                this.selectedItems = this.cartItems.map(item => String(item.key));
            } else {
                this.selectedItems = [];
            }
        },

        isAllSelected() {
            return this.cartItems.length > 0 && this.selectedItems.length === this.cartItems.length;
        },

        formatRp(n) {
            return new Intl.NumberFormat('id-ID').format(n);
        },

        handleCheckout(e) {
            if (this.selectedItems.length === 0) {
                e.preventDefault();
                alert('Pilih setidaknya satu item untuk checkout.');
            }
        }
    }
}
</script>
@endsection

@endsection
