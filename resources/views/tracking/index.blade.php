@extends('layouts.app')

@section('title', 'Cek Resi - BetafishIT')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-ocean-900 mb-2">Lacak Paket</h1>
        <p class="text-gray-500">Lacak status pengiriman anda disini</p>
    </div>

    {{-- Form --}}
    @if(!isset($result))
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
            <form action="{{ route('tracking.track') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-1">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Kurir</label>
                        <select name="courier" required
                            class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-sm bg-white">
                            <option value="">Pilih Kurir</option>
                            <option value="jne" {{ (isset($courier) && $courier === 'jne') ? 'selected' : '' }}>JNE</option>
                            <option value="jnt" {{ (isset($courier) && $courier === 'jnt') ? 'selected' : '' }}>J&T Express</option>
                            <option value="sicepat" {{ (isset($courier) && $courier === 'sicepat') ? 'selected' : '' }}>SiCepat</option>
                            <option value="pos" {{ (isset($courier) && $courier === 'pos') ? 'selected' : '' }}>POS Indonesia</option>
                            <option value="tiki" {{ (isset($courier) && $courier === 'tiki') ? 'selected' : '' }}>TIKI</option>
                            <option value="anteraja" {{ (isset($courier) && $courier === 'anteraja') ? 'selected' : '' }}>AnterAja</option>
                            <option value="ninja" {{ (isset($courier) && $courier === 'ninja') ? 'selected' : '' }}>Ninja Xpress</option>
                            <option value="lion" {{ (isset($courier) && $courier === 'lion') ? 'selected' : '' }}>Lion Parcel</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Nomor Resi</label>
                        <div class="flex gap-2">
                            <input type="text" name="resi" value="{{ $resi ?? '' }}" required placeholder="Masukkan nomor resi..."
                                class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-sm">
                            <button type="submit" class="px-6 py-3 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-semibold transition-all duration-300 shadow-lg shadow-ocean-500/25 whitespace-nowrap">
                                Lacak
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    @else
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="javascript:history.back()" class="w-10 h-10 flex items-center justify-center bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <label class="block text-[10px] uppercase font-bold text-gray-400 mb-1">No. Resi</label>
                    <p class="font-bold text-ocean-900">{{ $resi }}</p>
                </div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
            <ul class="text-sm text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Result --}}
    @if(isset($result))
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            @if(isset($result['status']) && $result['status'] == 200 && isset($result['data']))
                @php $data = $result['data']; @endphp

                {{-- Summary --}}
                <div class="p-6 bg-gradient-to-r from-ocean-900 to-ocean-700 text-white">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div>
                            <p class="text-ocean-300 text-xs">Kurir</p>
                            <p class="font-bold">{{ strtoupper($data['summary']['courier'] ?? $courier) }}</p>
                        </div>
                        <div>
                            <p class="text-ocean-300 text-xs">Status</p>
                            <p class="font-bold">
                                @if(isset($data['summary']['status']) && strtoupper($data['summary']['status']) === 'DELIVERED')
                                    TELAH DITERIMA
                                @else
                                    {{ $data['summary']['status'] ?? '-' }}
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-ocean-300 text-xs">Pengirim</p>
                            <p class="font-bold">{{ $data['detail']['shipper'] ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-ocean-300 text-xs">Penerima</p>
                            <p class="font-bold">{{ $data['detail']['receiver'] ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Timeline --}}
                <div class="p-6">
                    <h3 class="font-bold text-ocean-900 mb-6">Timeline Pengiriman</h3>
                    @if(isset($data['history']) && count($data['history']) > 0)
                        <div class="space-y-0">
                            @foreach($data['history'] as $index => $history)
                                <div class="flex gap-4">
                                    <div class="flex flex-col items-center">
                                        <div class="w-3 h-3 rounded-full {{ $index === 0 ? 'bg-ocean-500' : 'bg-gray-300' }}"></div>
                                        @if(!$loop->last)
                                            <div class="w-0.5 h-full bg-gray-200 my-1"></div>
                                        @endif
                                    </div>
                                    <div class="pb-6">
                                        <p class="text-xs text-gray-400">{{ $history['date'] ?? '' }}</p>
                                        <p class="text-sm font-medium text-gray-800 mt-1">{{ $history['desc'] ?? '' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-sm">Belum ada riwayat pengiriman.</p>
                    @endif
                </div>
            @else
                <div class="p-8 text-center">
                    <svg class="w-16 h-16 mx-auto text-yellow-400 mb-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    <p class="text-gray-600 font-medium">{{ $result['message'] ?? 'Gagal melacak paket. Silakan periksa nomor resi dan kurir.' }}</p>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
