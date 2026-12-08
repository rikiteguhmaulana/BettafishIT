@extends('admin.layouts.admin')
@section('page-title', 'Kelola Produk')
@section('content')
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-ocean-900">Daftar Produk</h2>
            <div class="flex items-center gap-1 mt-2">
                <a href="{{ route('admin.products.index', ['filter' => 'live']) }}" 
                   class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ $filter == 'live' ? 'bg-ocean-500 text-white' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                    Live
                </a>
                <a href="{{ route('admin.products.index', ['filter' => 'habis']) }}" 
                   class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ $filter == 'habis' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                    Habis
                </a>
                <a href="{{ route('admin.products.index', ['filter' => 'archived']) }}" 
                   class="px-4 py-1.5 rounded-full text-xs font-bold transition {{ $filter == 'archived' ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                    Terarsip
                </a>
            </div>
        </div>
        <a href="{{ route('admin.products.create') }}" class="px-5 py-2.5 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl text-sm font-bold transition shadow-lg shadow-ocean-500/20 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Produk
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Produk</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Kategori</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Harga</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Stok</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Terjual</th>
                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50 transition {{ $product->is_archived ? 'bg-gray-50/50' : '' }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4 {{ $product->is_archived ? 'opacity-60 grayscale' : '' }}">
                                    <div class="w-12 h-12 bg-gray-50 rounded-xl overflow-hidden flex-shrink-0 border border-gray-100">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="flex items-center justify-center h-full text-gray-300">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-ocean-900 line-clamp-1">{{ $product->name }}</p>
                                        @if($product->is_featured)
                                            <div class="flex items-center gap-1 mt-0.5">
                                                <svg class="w-3 h-3 text-yellow-400 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                <span class="text-[10px] text-yellow-600 font-bold uppercase tracking-wider">Unggulan</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 {{ $product->is_archived ? 'opacity-60 grayscale' : '' }}">
                                <span class="px-2.5 py-1 bg-gray-100 text-gray-600 rounded-lg text-[10px] font-bold uppercase">{{ $product->category->name ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4 {{ $product->is_archived ? 'opacity-60 grayscale' : '' }}">
                                @if($product->discount_price)
                                    <p class="text-sm font-bold text-ocean-600">{{ $product->formatted_discount_price }}</p>
                                    <p class="text-[10px] text-gray-400 line-through">{{ $product->formatted_price }}</p>
                                @else
                                    <p class="text-sm font-bold text-gray-800">{{ $product->formatted_price }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center {{ $product->is_archived ? 'opacity-60 grayscale' : '' }}">
                                <span class="inline-flex items-center justify-center min-w-[24px] h-6 px-2 rounded-lg text-xs font-black {{ $product->stock <= 5 ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center {{ $product->is_archived ? 'opacity-60 grayscale' : '' }}">
                                <span class="text-sm font-bold text-gray-800">{{ (int)$product->sold_sum }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="p-2 text-ocean-500 hover:bg-ocean-50 rounded-xl transition shadow-sm" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    
                                    @if($product->is_archived)
                                        <form action="{{ route('admin.products.restore', $product) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="p-2 text-green-500 hover:bg-green-50 rounded-xl transition shadow-sm" title="Pulihkan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.products.archive', $product) }}" method="POST" class="inline" onsubmit="return confirm('Arsipkan produk ini?')">
                                            @csrf
                                            <button type="submit" class="p-2 text-orange-500 hover:bg-orange-50 rounded-xl transition shadow-sm" title="Arsipkan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Hapus permanen produk ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-xl transition shadow-sm" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-12 text-center text-gray-400 font-medium">Belum ada produk dalam kategori ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $products->links() }}</div>
@endsection
