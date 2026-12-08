@extends('layouts.app')
@section('title', 'Galeri BettafishIT - Referensi Ikan Cupang')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12" x-data="{ 
    open: false, 
    activeImage: '', 
    activeTitle: '', 
    activeDesc: '',
    showLightbox(img, title, desc) {
        this.activeImage = img;
        this.activeTitle = title;
        this.activeDesc = desc;
        this.open = true;
        document.body.style.overflow = 'hidden';
    },
    closeLightbox() {
        this.open = false;
        document.body.style.overflow = 'auto';
    }
}">
    <div class="text-center mb-10 md:mb-16 relative">
        <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-40 h-40 bg-ocean-500/10 rounded-full blur-3xl -z-10"></div>
        <h1 class="text-4xl md:text-5xl font-black text-ocean-900 mb-4 tracking-tight">Galeri <span class="gradient-text">BettafishIT</span></h1>
        <p class="text-gray-500 max-w-2xl mx-auto font-medium text-lg leading-relaxed">Koleksi referensi ikan cupang terbaik. Jadikan inspirasi untuk koleksi pribadi Anda.</p>
        <div class="hidden md:block w-20 h-1.5 bg-gradient-to-r from-ocean-500 to-cyan-400 mx-auto mt-6 rounded-full"></div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-8">
        @forelse($galleries as $gallery)
            <div class="group relative bg-white rounded-2xl md:rounded-[2rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100 cursor-pointer"
                 @click="showLightbox('{{ asset('storage/' . $gallery->image) }}', {{ json_encode($gallery->title) }}, {{ json_encode($gallery->description) }})">
                <div class="aspect-[4/5] overflow-hidden relative">
                    {{-- Image --}}
                    <img src="{{ asset('storage/' . $gallery->image) }}" 
                         alt="{{ $gallery->title }}" 
                         class="w-full h-full object-cover transition duration-1000 group-hover:scale-110 group-hover:rotate-1">
                    
                    {{-- Glassmorphism Overlay --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-ocean-950/90 via-ocean-950/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-6 translate-y-4 group-hover:translate-y-0 text-white">
                        @if($gallery->title)
                            <h3 class="font-black text-xl mb-1 drop-shadow-md">{{ $gallery->title }}</h3>
                        @endif
                        @if($gallery->description)
                            <p class="text-ocean-100 text-xs line-clamp-2 opacity-90 mb-4 leading-relaxed">{{ $gallery->description }}</p>
                        @endif
                        <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-ocean-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Lihat Detail
                        </div>
                    </div>

                    {{-- Hover Floating Icon --}}
                    <div class="absolute top-4 right-4 w-10 h-10 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-x-4 group-hover:translate-x-0 border border-white/30">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-32 text-center bg-gray-50/50 rounded-[3rem] border border-dashed border-gray-200">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="text-gray-400 font-bold text-lg">Belum ada koleksi di galeri.</p>
                <p class="text-gray-400 text-sm mt-1">Nantikan koleksi menarik kami segera!</p>
            </div>
        @endforelse
    </div>

    <div class="mt-20">
        {{ $galleries->links() }}
    </div>

    {{-- LIGHTBOX MODAL --}}
    <div x-show="open" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.escape.window="closeLightbox()"
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-ocean-950/95 backdrop-blur-sm">
        
        {{-- Close Button --}}
        <button @click="closeLightbox()" class="absolute top-6 right-6 text-white/50 hover:text-white transition-colors p-2 hover:bg-white/10 rounded-full">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="max-w-5xl w-full grid grid-cols-1 lg:grid-cols-12 gap-0 overflow-hidden rounded-[2.5rem] bg-white shadow-2xl m-4 md:m-0" @click.away="closeLightbox()">
            {{-- Image Side --}}
            <div class="lg:col-span-8 bg-gray-100 flex items-center justify-center overflow-hidden h-[40vh] md:h-[50vh] lg:h-[80vh]">
                <img :src="activeImage" class="w-full h-full object-contain">
            </div>
            
            {{-- Info Side --}}
            <div class="lg:col-span-4 p-8 md:p-12 flex flex-col justify-center bg-white">
                <span class="text-ocean-500 font-bold text-xs uppercase tracking-[0.3em] mb-4 block">Detail Koleksi</span>
                <h2 class="text-3xl font-black text-ocean-900 mb-6 leading-tight" x-text="activeTitle"></h2>
                <div class="w-12 h-1 bg-ocean-500/20 rounded-full mb-8"></div>
                <p class="text-gray-500 leading-relaxed font-medium" x-text="activeDesc"></p>
                
                <div class="mt-10 flex flex-col gap-4">
                    <a href="{{ route('products.index') }}" class="w-full text-center px-6 py-4 bg-ocean-100 text-ocean-700 rounded-2xl font-bold hover:bg-ocean-200 transition-colors">
                        Cari Produk Terkait
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
