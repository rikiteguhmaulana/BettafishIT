@extends('admin.layouts.admin')
@section('page-title', 'Kelola Galeri')
@section('content')
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-ocean-900">Daftar Galeri</h2>
        <a href="{{ route('admin.galleries.create') }}" class="px-4 py-2 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl text-sm font-semibold transition">+ Tambah Foto</a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-6">
        @forelse($galleries as $gallery)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden group hover:shadow-md transition">
                <div class="aspect-square bg-gray-100 relative overflow-hidden">
                    <img src="{{ asset('storage/' . $gallery->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
                        <a href="{{ route('admin.galleries.edit', $gallery) }}" class="p-2 bg-white text-ocean-600 rounded-lg hover:bg-ocean-50 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Yakin hapus foto ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 bg-white text-red-500 rounded-lg hover:bg-red-50 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="p-3 md:p-4">
                    <h3 class="font-bold text-gray-800 text-[10px] md:text-sm truncate">{{ $gallery->title ?? 'Tanpa Judul' }}</h3>
                    <p class="text-[8px] md:text-xs text-gray-400 mt-1">{{ $gallery->created_at->format('d M Y') }}</p>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="text-gray-400">Belum ada foto di galeri.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $galleries->links() }}
    </div>
@endsection
