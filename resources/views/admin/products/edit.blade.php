@extends('admin.layouts.admin')
@section('page-title', 'Edit Produk')
@section('content')
    <div class="max-w-2xl">
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-ocean-500 mb-4">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Kembali
        </a>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-xl font-bold text-ocean-900 mb-6">Edit Produk: {{ $product->name }}</h2>
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl p-3 mb-6 text-sm text-red-600">
                    @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
                </div>
            @endif
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none bg-white">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Harga (Rp) <span class="text-red-500">*</span></label>
                        <input type="text" name="price" value="{{ old('price', intval($product->price)) }}" required class="rupiah-input w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Harga Diskon (Rp)</label>
                        <input type="text" name="discount_price" value="{{ old('discount_price', $product->discount_price ? intval($product->discount_price) : '') }}" class="rupiah-input w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none" placeholder="Opsional">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Berat (gram) <span class="text-red-500">*</span></label>
                        <input type="number" name="weight" value="{{ old('weight', $product->weight ?? 500) }}" required min="1" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Biaya Packing (Rp)</label>
                        <input type="number" name="packing_cost" value="{{ old('packing_cost', intval($product->packing_cost ?? 0)) }}" min="0" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none" placeholder="Contoh: 5000">
                    </div>
                </div>

                <div x-data="{ isLive: {{ $product->is_live_product ? 'true' : 'false' }} }">
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-5">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_live_product" value="1" x-model="isLive" class="w-5 h-5 rounded border-gray-300 text-ocean-500 focus:ring-ocean-500">
                            <span class="font-bold text-ocean-900">Aktifkan Live Shopping Mode?</span>
                        </label>
                        <p class="text-sm text-gray-600 mt-2 ml-7">Jika aktif, stok akan otomatis mengikuti jumlah slot. User memilih nomor kode unik saat membeli.</p>
                    </div>

                    <div x-show="isLive">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Jumlah Slot / Kode Ikan</label>
                        <input type="number" name="live_slot_count" value="{{ old('live_slot_count', $product->live_slot_count ?? 20) }}" min="1" max="50" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none">
                        <p class="text-xs text-gray-500 mt-1 mb-4">Maksimal 50 slot. Sistem otomatis membuat kode 1 sampai N.</p>

                        @if($product->is_live_product && $product->variants->count() > 0)
                            <div class="border border-gray-200 rounded-xl p-4 bg-gray-50">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="font-bold text-ocean-900 text-sm">Status Slot Live</h3>
                                    <button type="submit" form="reset-all-form" class="text-xs text-red-500 hover:text-red-700 font-bold underline">Reset Semua</button>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                                    @foreach($product->variants as $variant)
                                        <div class="border rounded-lg p-2 bg-white shadow-sm {{ $variant->status === 'sold' ? 'border-red-200 bg-red-50' : 'border-gray-200' }}">
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="font-bold text-sm text-gray-700">#{{ $variant->slot_number }}</span>
                                                <span class="text-xs px-1.5 py-0.5 rounded {{ $variant->status === 'available' ? 'bg-green-100 text-green-700' : ($variant->status === 'sold' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                                    {{ ucfirst($variant->status) }}
                                                </span>
                                            </div>
                                            
                                            <input type="hidden" name="variants[{{ $variant->id }}][id]" value="{{ $variant->id }}">
                                            
                                            <div class="mb-2">
                                                <label class="block text-[10px] text-gray-500">Harga (Rp)</label>
                                                <input type="text" name="variants[{{ $variant->id }}][price]" value="{{ intval($variant->price ?? $product->price) }}" class="rupiah-input w-full px-2 py-1 text-xs border rounded focus:ring-1 focus:ring-ocean-500" placeholder="Default">
                                            </div>
                                            
                                            @if($variant->status !== 'available')
                                                <div class="mt-2 text-right">
                                                    <button type="submit" form="reset-form-{{ $variant->id }}" class="text-[10px] text-red-500 hover:underline">Reset</button>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                                <div class="flex gap-4 mt-4 text-xs">
                                    <div class="flex items-center gap-1"><span class="w-3 h-3 bg-white border border-green-200 rounded"></span> Available</div>
                                    <div class="flex items-center gap-1"><span class="w-3 h-3 bg-red-50 border border-red-200 rounded"></span> Sold/Booked</div>
                                </div>
                            </div>
                        @else
                            <p class="text-sm text-yellow-600 italic bg-yellow-50 p-2 rounded-lg border border-yellow-100">Simpan produk terlebih dahulu untuk generate slot.</p>
                        @endif
                    </div>

                    <div x-show="!isLive">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Stok</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Deskripsi</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none resize-none">{{ old('description', $product->description) }}</textarea>
                </div>

                {{-- Refined Multi-image Upload UI (Robust & Dynamic) --}}
                <div class="space-y-4" x-data="imageManager()">
                    <div class="flex items-center justify-between">
                        <label class="block text-sm font-bold text-gray-700">Galeri Foto Produk (Maks. 10)</label>
                    </div>

                    <div class="grid grid-cols-4 sm:grid-cols-5 gap-3">
                        <template x-for="i in 10" :key="i">
                            <div class="relative" x-show="isSlotVisible(i-1)">
                                <label 
                                    :for="'fileInput' + (i-1)"
                                    @dragover.prevent="dragOverIndex = i-1"
                                    @dragleave.prevent="dragOverIndex = null"
                                    @drop.prevent="handleDrop($event, i-1)"
                                    :class="{
                                        'border-ocean-500 bg-ocean-50/50 scale-[1.02]': dragOverIndex === i-1,
                                        'border-gray-200 bg-gray-50/30 hover:bg-gray-50 hover:border-ocean-300': !slots[i-1].preview,
                                        'border-ocean-200 bg-white': slots[i-1].preview
                                    }"
                                    class="aspect-square border-2 border-dashed rounded-2xl flex flex-col items-center justify-center cursor-pointer transition-all overflow-hidden relative group"
                                >
                                    <!-- Empty Slot Content -->
                                    <template x-if="!slots[i-1].preview">
                                        <div class="text-center p-2">
                                            <svg class="w-6 h-6 mx-auto mb-1 text-gray-400 group-hover:text-ocean-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                            </svg>
                                            <span class="text-[10px] font-bold text-gray-400 group-hover:text-ocean-500 transition-colors" x-text="i === 1 ? 'UTAMA' : '#' + i"></span>
                                        </div>
                                    </template>
                                    
                                    <!-- Preview Image -->
                                    <template x-if="slots[i-1].preview">
                                        <div class="w-full h-full relative group">
                                            <img :src="slots[i-1].preview" class="w-full h-full object-cover">
                                            <!-- Overlay with change icon -->
                                            <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                            </div>
                                            <!-- Delete Button -->
                                            <button 
                                                type="button" 
                                                @click.prevent="removeImage(i-1)"
                                                class="absolute top-1 right-1 bg-red-500 text-white rounded-lg p-1.5 shadow-lg hover:bg-red-600 transition-all transform hover:scale-110 active:scale-95 z-10"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                    </template>

                                    <!-- Hidden Inputs for image deletion tracking -->
                                    <template x-if="slots[i-1].id && slots[i-1].isDeleted">
                                        <input type="hidden" name="delete_images[]" :value="slots[i-1].id">
                                    </template>
                                </label>
                                
                                <input 
                                    :id="'fileInput' + (i-1)"
                                    type="file" 
                                    :name="i === 1 ? 'image' : 'images[]'" 
                                    :x-ref="'fileInput' + (i-1)"
                                    class="hidden" 
                                    accept="image/*"
                                    @change="handleFileSelect($event, i-1)"
                                >
                            </div>
                        </template>
                    </div>
                    <div class="flex items-center gap-1.5 px-1">
                        <svg class="w-3.5 h-3.5 text-ocean-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-[10px] text-gray-500 font-medium tracking-tight">Klik/Drop foto ke kotak. Slot pertama adalah Gambar Utama (Produk).</p>
                    </div>
                </div>

                <script>
                function imageManager() {
                    return {
                        slots: [
                            // Main Image at index 0
                            { id: 'main', preview: @json($product->image ? asset('storage/' . $product->image) : null), isDeleted: false },
                            // Gallery Images
                            @foreach($product->images as $img)
                            { id: {{ $img->id }}, preview: @json(asset('storage/' . $img->image_path)), isDeleted: false },
                            @endforeach
                            // Fill remaining slots
                            ...Array(10 - 1 - {{ $product->images->count() }}).fill(null).map(() => ({ id: null, preview: null, isDeleted: false }))
                        ].slice(0, 10),
                        dragOverIndex: null,
                        isMobile: window.innerWidth < 640,
                        
                        init() {
                            window.addEventListener('resize', () => {
                                this.isMobile = window.innerWidth < 640;
                            });
                        },

                        isSlotVisible(index) {
                            if (!this.isMobile) return true;
                            // Mobile: show first 4 slots, OR if slot has preview, OR if previous slot has preview
                            if (index < 4) return true;
                            if (this.slots[index].preview) return true;
                            if (index > 0 && this.slots[index-1].preview) return true;
                            return false;
                        },
                        
                        handleFileSelect(event, index) {
                            const file = event.target.files[0];
                            if (file) {
                                this.slots[index].preview = URL.createObjectURL(file);
                                if (this.slots[index].id) this.slots[index].isDeleted = true; // Mark old as replaced
                            }
                        },
                        
                        handleDrop(event, index) {
                            this.dragOverIndex = null;
                            const files = Array.from(event.dataTransfer.files).filter(f => f.type.startsWith('image/'));
                            if (files.length === 0) return;

                            let currentSlot = index;
                            files.forEach(file => {
                                // Find next empty slot starting from currentSlot
                                while (currentSlot < 10 && this.slots[currentSlot].preview) {
                                    currentSlot++;
                                }

                                if (currentSlot < 10) {
                                    const input = this.$refs['fileInput' + currentSlot];
                                    const dataTransfer = new DataTransfer();
                                    dataTransfer.items.add(file);
                                    input.files = dataTransfer.files;
                                    
                                    this.slots[currentSlot].preview = URL.createObjectURL(file);
                                    if (this.slots[currentSlot].id) this.slots[currentSlot].isDeleted = true;
                                    currentSlot++;
                                }
                            });
                        },
                        
                        removeImage(index) {
                            if (this.slots[index].id) {
                                this.slots[index].isDeleted = true;
                            }
                            this.slots[index].preview = null;
                            this.$refs['fileInput' + index].value = '';
                        }
                    }
                }
                </script>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }} class="w-4 h-4 rounded border-gray-300 text-ocean-500 focus:ring-ocean-500" id="featured">
                    <label for="featured" class="text-sm text-gray-600">Tandai sebagai Produk Unggulan</label>
                </div>
                <button type="submit" class="w-full py-3 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-bold transition shadow-lg shadow-ocean-500/25">
                    Update Produk
                </button>
            </form>
            
            {{-- External Forms (Moved outside main form to prevent nesting) --}}
            @if($product->is_live_product)
                <form id="reset-all-form" action="{{ route('admin.products.resetAllSlots', $product) }}" method="POST" style="display:none;" onsubmit="return confirm('Reset semua slot ke Available? Pemilik booking akan dihapus.')">
                    @csrf
                </form>

                @foreach($product->variants as $variant)
                    @if($variant->status !== 'available')
                        <form id="reset-form-{{ $variant->id }}" action="{{ route('admin.products.resetSlot', [$product, $variant->slot_number]) }}" method="POST" style="display:none;" onsubmit="return confirm('Reset slot #{{ $variant->slot_number }}?')">
                            @csrf
                        </form>
                    @endif
                @endforeach
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Format Rupiah inputs
            const priceInputs = document.querySelectorAll('.rupiah-input');
            
            priceInputs.forEach(input => {
                // Initial format
                if (input.value) {
                    input.value = formatRupiah(input.value);
                }

                input.addEventListener('keyup', function(e) {
                    input.value = formatRupiah(this.value);
                });
            });

            // Clean inputs before submit
            const mainForm = document.querySelector('form[action="{{ route('admin.products.update', $product) }}"]');
            if(mainForm) {
                mainForm.addEventListener('submit', function(e) {
                    priceInputs.forEach(input => {
                        input.value = input.value.replace(/\./g, '');
                    });
                });
            }

            function formatRupiah(angka, prefix) {
                var number_string = angka.replace(/[^,\d]/g, '').toString(),
                    split = number_string.split(','),
                    sisa = split[0].length % 3,
                    rupiah = split[0].substr(0, sisa),
                    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                if (ribuan) {
                    separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
            }
        });
    </script>
    @endpush
@endsection
