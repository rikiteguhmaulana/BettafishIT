@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-sm p-8 md:p-12">
            <h1 class="text-3xl font-bold text-ocean-900 mb-8 border-b pb-4">Pengembalian & Refund</h1>
            
            <div class="space-y-6 text-gray-700 leading-relaxed">
                <section>
                    <h2 class="text-xl font-semibold text-ocean-800 mb-3">1. Garansi Ikan Mati (DOA)</h2>
                    <p>
                        Kami memberikan garansi <strong>Dead On Arrival (DOA)</strong>. Jika ikan mati saat paket dibuka, kami akan bertanggung jawab sepenuhnya. Garansi ini berlaku untuk semua jenis pengiriman yang kami rekomendasikan.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-ocean-800 mb-3">2. Syarat Klaim Garansi</h2>
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 my-2">
                        <p class="font-bold text-red-700">PENTING:</p>
                        <p class="text-red-700 text-sm">Anda WAJIB menyertakan video unboxing (buka paket) tanpa jeda/edit sejak paket masih tersegel utuh.</p>
                    </div>
                    <ul class="list-disc list-inside mt-2 ml-4 space-y-1">
                        <li>Video harus jelas memperlihatkan kondisi paket dan ikan.</li>
                        <li>Klaim maksimal 1x24 jam setelah status paket "Diterima" menurut tracking ekspedisi.</li>
                        <li>Garansi hangus jika pembeli memberikan rating buruk sebelum diskusi solusi dengan kami.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-ocean-800 mb-3">3. Opsi Refund</h2>
                    <p>
                        Jika syarat klaim terpenuhi, Anda dapat memilih salah satu opsi berikut:
                    </p>
                    <ul class="list-decimal list-inside mt-2 ml-4 space-y-1">
                        <li><strong>Kirim Ulang:</strong> Kami kirimkan ikan baru dengan jenis/kualitas setara (ongkir ditanggung pembeli/sesuai kesepakatan).</li>
                        <li><strong>Refund Dana:</strong> Pengembalian dana seharga ikan (tidak termasuk ongkos kirim).</li>
                    </ul>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
