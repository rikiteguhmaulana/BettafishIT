@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-sm p-8 md:p-12">
            <h1 class="text-3xl font-bold text-ocean-900 mb-8 border-b pb-4">Pengiriman & Risiko</h1>
            
            <div class="space-y-6 text-gray-700 leading-relaxed">
                <section>
                    <h2 class="text-xl font-semibold text-ocean-800 mb-3">1. Proses Pengiriman</h2>
                    <p>
                        Pengiriman dilakukan ke seluruh Indonesia menggunakan jasa ekspedisi yang mendukung pengiriman hewan hidup (seperti Tiki ONS, JNE YES, atau kurir khusus). Pesanan akan dikirim sesuai dengan alamat yang Anda berikan saat checkout. Mohon pastikan alamat lengkap dan nomor telepon aktif.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-ocean-800 mb-3">2. Jadwal Pengiriman</h2>
                    <p>
                        Demi keselamatan ikan, pengiriman biasanya dilakukan pada hari Senin - Kamis untuk menghindari ikan tertahan di gudang ekspedisi saat akhir pekan. Pesanan yang masuk di akhir pekan akan diproses pada hari kerja berikutnya.
                    </p>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-ocean-800 mb-3">3. Risiko Perjalanan</h2>
                    <p>
                        BetafishIT bertanggung jawab atas kondisi ikan sampai ke tangan Anda, sesuai dengan syarat Garansi DOA (Dead on Arrival). Namun, kami tidak bertanggung jawab atas:
                    </p>
                    <ul class="list-disc list-inside mt-2 ml-4 space-y-1">
                        <li>Keterlambatan pengiriman yang disebabkan oleh pihak ekspedisi atau <em>force majeure</em> (bencana alam).</li>
                        <li>Kesalahan pihak pembeli dalam memberikan alamat atau tidak bisa dihubungi kurir.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-ocean-800 mb-3">4. Pengemasan Aman</h2>
                    <p>
                        Kami menggunakan standar pengemasan profesional dengan oksigen murni, plastik berlapis, dan kotak styrofoam/kardus tebal untuk meminimalkan risiko guncangan dan perubahan suhu.
                    </p>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
