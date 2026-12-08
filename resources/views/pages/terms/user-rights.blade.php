@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-sm p-8 md:p-12">
            <h1 class="text-3xl font-bold text-ocean-900 mb-8 border-b pb-4">Hak & Kewajiban Pengguna</h1>
            
            <div class="space-y-6 text-gray-700 leading-relaxed">
                <section>
                    <h2 class="text-xl font-semibold text-ocean-800 mb-3">1. Kewajiban Pembeli</h2>
                    <ul class="list-disc list-inside mt-2 ml-4 space-y-1">
                        <li>Memberikan data alamat pengiriman yang lengkap, benar, dan jelas (termasuk RT/RW, Patokan).</li>
                        <li>Menyediakan nomor telepon/WhatsApp yang aktif dan bisa dihubungi kurir.</li>
                        <li>Melakukan pembayaran sesuai nominal invoice dalam batas waktu yang ditentukan.</li>
                        <li>Membaca deskripsi produk dengan teliti sebelum membeli.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-ocean-800 mb-3">2. Hak Pembeli</h2>
                    <ul class="list-disc list-inside mt-2 ml-4 space-y-1">
                        <li>Mendapatkan ikan sesuai dengan spesifikasi yang ditampilkan (sesuai kebijakan produk).</li>
                        <li>Mendapatkan layanan bantuan (chat support) jika ada kendala.</li>
                        <li>Mengajukan klaim garansi jika ikan diterima dalam kondisi mati (sesuai syarat garansi).</li>
                        <li>Mendapatkan perlindungan privasi data pribadi (data alamat/kontak hanya untuk pengiriman).</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-xl font-semibold text-ocean-800 mb-3">3. Hak Penjual (BetafishIT)</h2>
                    <ul class="list-disc list-inside mt-2 ml-4 space-y-1">
                        <li>Berhak menolak atau membatalkan pesanan jika terindikasi adanya penipuan, alamat fiktif, atau penyalahgunaan sistem.</li>
                        <li>Berhak mengubah harga atau stok sewaktu-waktu tanpa pemberitahuan sebelumnya (namun pesanan yang sudah dibayar tidak akan berubah harganya).</li>
                        <li>Berhak menolak klaim garansi yang tidak memenuhi syarat (tidak ada video unboxing, video editan, dll).</li>
                    </ul>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
