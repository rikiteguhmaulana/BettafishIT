@extends('layouts.app')

@section('title', 'Verifikasi OTP - BetafishIT')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-block">
                    <span class="text-2xl font-bold text-ocean-900">Betafish<span class="text-ocean-500">IT</span></span>
                </a>
                <div class="w-16 h-16 bg-ocean-50 rounded-2xl flex items-center justify-center mx-auto mt-6 mb-4">
                    <svg class="w-8 h-8 text-ocean-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h2 class="text-xl font-bold text-gray-800">Verifikasi Email</h2>
                <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                    Kami telah mengirimkan kode 6 digit ke<br>
                    <strong class="text-ocean-600">{{ auth()->user()->email }}</strong>
                </p>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 rounded-xl p-3 mb-6">
                    <p class="text-sm text-green-600">{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl p-3 mb-6">
                    <p class="text-sm text-red-600">{{ $errors->first() }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('verify.otp.submit') }}" class="space-y-6" x-data="{ code: '' }">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2 text-center">Masukkan Kode OTP</label>
                    <input type="text" name="otp_code" x-model="code" maxlength="6" required autofocus
                        class="w-full px-4 py-4 border border-gray-200 rounded-xl focus:ring-2 focus:ring-ocean-500 focus:border-ocean-500 outline-none text-2xl text-center font-mono font-bold tracking-[0.5em] placeholder:tracking-normal placeholder:text-base placeholder:font-normal"
                        placeholder="••••••">
                </div>

                <button type="submit" :disabled="code.length < 6"
                    class="w-full py-3 bg-ocean-500 hover:bg-ocean-600 text-white rounded-xl font-bold text-base transition-all duration-300 shadow-lg shadow-ocean-500/25 disabled:opacity-50 disabled:cursor-not-allowed">
                    Verifikasi
                </button>
            </form>

            <div class="text-center mt-6 space-y-3">
                <p class="text-sm text-gray-500">
                    Tidak menerima kode?
                </p>
                <form action="{{ route('resend.otp') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-ocean-500 hover:text-ocean-600 font-semibold text-sm transition">
                        Kirim Ulang OTP
                    </button>
                </form>
            </div>

            <div class="border-t border-gray-100 mt-6 pt-4">
                <form action="{{ route('logout') }}" method="POST" class="text-center">
                    @csrf
                    <button type="submit" class="text-gray-400 hover:text-red-500 text-xs transition">
                        Gunakan akun lain
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
