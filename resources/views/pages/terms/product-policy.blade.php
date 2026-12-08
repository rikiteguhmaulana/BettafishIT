@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-sm p-8 md:p-12">
            <h1 class="text-3xl font-bold text-ocean-900 mb-8 border-b pb-4">Kebijakan Produk & Kualitas</h1>
            
            <div class="space-y-6 text-gray-700 leading-relaxed">
                <section>
                    <h2 class="text-xl font-semibold text-ocean-800 mb-3">1. Deskripsi Produk</h2>
                    <p>
                        Setiap ikan cupang yang kami jual dijamin sesuai dengan deskripsi yang tertera pada halaman produk, meliputi jenis, perkiraan usia, dan ukuran (Size S, M, L, XL). Kami berusaha memberikan informasi seakurat mungkin agar Anda mendapatkan ikan impian Anda.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-ocean-800 mb-3">2. Akurasi Foto & Video</h2>
                    <p>
                        Foto dan video yang kami tampilkan adalah real-pict (foto asli) dari ikan yang dijual, kecuali dinyatakan sebagai "contoh jenis" (sample). Namun, mohon dipahami bahwa:
                    </p>
                    <ul class="list-disc list-inside mt-2 ml-4 space-y-1">
                        <li>Warna asli ikan mungkin sedikit berbeda akibat faktor pencahayaan lampu aquarium, kamera, atau layar perangkat Anda.</li>
                        <li>Ikan adalah makhluk hidup yang warnanya dapat bermutasi atau berubah seiring waktu (marbling) dan kondisi air.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-ocean-800 mb-3">3. Standard Kesehatan</h2>
                    <p>
                        Seluruh ikan yang dikirim telah melalui proses karantina dan pengecekan kesehatan ketat. Kami memastikan ikan dalam kondisi sehat, aktif, dan bebas penyakit (seperti jamur atau white spot) sebelum dikemas.
                    </p>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
