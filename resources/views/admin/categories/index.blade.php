@extends('admin.layouts.admin')
@section('page-title', 'Kelola Kategori')
@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Form --}}
        <div>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h2 class="text-lg font-bold text-ocean-900 mb-4">{{ isset($editCategory) ? 'Edit Kategori' : 'Tambah Kategori' }}</h2>

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-xl p-3 mb-4 text-sm text-red-600">
                        @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
                    </div>
                @endif

                <form action="{{ isset($editCategory) ? route('admin.categories.update', $editCategory) : route('admin.categories.store') }}"
                    method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @if(isset($editCategory)) @method('PUT') @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Nama Kategori</label>
                        <input type="text" name="name" value="{{ old('name', $editCategory->name ?? '') }}" required
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Gambar</label>
                        @if(isset($editCategory) && $editCategory->image)
                            <img src="{{ asset('storage/' . $editCategory->image) }}" class="w-16 h-16 object-cover rounded-lg mb-2">
                        @endif
                        <input type="file" name="image" accept="image/*"
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-ocean-50 file:text-ocean-600 hover:file:bg-ocean-100">
                    </div>
                    <button type="submit" class="w-full py-3 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-bold transition shadow-lg shadow-ocean-500/25">
                        {{ isset($editCategory) ? 'Update' : 'Simpan' }}
                    </button>
                    @if(isset($editCategory))
                        <a href="{{ route('admin.categories.index') }}" class="block text-center text-sm text-gray-500 hover:text-gray-700">Batal</a>
                    @endif
                </form>
            </div>
        </div>

        {{-- List --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-ocean-900">Daftar Kategori</h2>
                </div>
                <div class="divide-y divide-gray-50">
                    @forelse($categories as $cat)
                        <div class="flex items-center justify-between p-4 hover:bg-gray-50 transition">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                    @if($cat->image)
                                        <img src="{{ asset('storage/' . $cat->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="flex items-center justify-center h-full text-gray-300 text-lg">📂</div>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-medium text-gray-800 text-sm">{{ $cat->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $cat->products_count ?? 0 }} produk</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.categories.edit', $cat) }}" class="p-2 text-ocean-500 hover:bg-ocean-50 rounded-lg transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Yakin hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-red-400 hover:bg-red-50 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-gray-400">Belum ada kategori.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
