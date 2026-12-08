@extends('layouts.app')

@section('title', 'Tentang Kami - BettafishIT')

@section('content')
<div class="bg-white pt-6 pb-16 sm:pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16">
            {{-- Bagian Gambar (Sticky di Desktop) --}}
            <div class="lg:sticky lg:top-24 self-start order-1 lg:order-1">
                <div class="relative group">
                    <div class="absolute -inset-4 bg-gradient-to-r from-ocean-500 to-cyan-400 rounded-3xl blur opacity-10 group-hover:opacity-20 transition duration-1000 group-hover:duration-200"></div>
                    <div class="relative bg-white ring-1 ring-gray-100 rounded-2xl shadow-2xl overflow-hidden p-3 flex justify-center">
                        <img src="{{ asset('storage/about/tentangkami.jpg') }}" alt="BettafishIT Team" class="w-full h-auto rounded-xl shadow-inner">
                    </div>
                </div>
            </div>

            {{-- Bagian Teks --}}
            <div class="space-y-8 order-2 lg:order-2 lg:pt-2">
                <div>
                    <h1 class="text-4xl font-extrabold text-ocean-900 tracking-tight sm:text-5xl border-b-4 border-ocean-500 inline-block pb-1">
                        Tentang BettafishIT
                    </h1>
                </div>

                <div class="space-y-6 text-lg text-gray-700 leading-relaxed text-justify">
                    <p>
                        <span class="font-bold text-ocean-600">BettafishIT</span> lahir dari perpaduan antara passion terhadap dunia ikan hias air tawar dan latar belakang di bidang teknologi informasi (IT). Berawal dari ketertarikan terhadap keindahan ikan cupang serta peluang bisnis di industri ikan hias, BettafishIT hadir sebagai platform yang menggabungkan hobi, edukasi, dan kemudahan transaksi dalam satu ekosistem digital.
                    </p>

                    <p>
                        Didirikan oleh <span class="text-ocean-900 font-semibold">Riki Teguh Maulana</span>, seorang penggiat teknologi yang memiliki minat kuat pada budidaya dan perdagangan ikan hias, BettafishIT tidak hanya berfokus pada penjualan ikan seperti cupang, guppy, molly, dan berbagai jenis ikan lainnya, tetapi juga menyediakan perlengkapan pendukung seperti pakan ikan, serokan, garam ikan, toples, daun ketapang, serta kebutuhan aquascape lainnya.
                    </p>

                    <p>
                        Melalui pendekatan berbasis teknologi, BettafishIT bertujuan untuk menghadirkan pengalaman berbelanja yang lebih modern, cepat, dan terpercaya. Platform ini dirancang untuk membantu para penghobi, pemula, maupun pelaku usaha dalam menemukan kebutuhan ikan hias secara praktis melalui website yang terintegrasi.
                    </p>

                    <div class="bg-ocean-50 border-l-4 border-ocean-500 p-6 rounded-r-2xl transform transition hover:scale-[1.01]">
                        <p class="text-ocean-900 font-medium leading-relaxed italic">
                            "BettafishIT percaya bahwa perkembangan dunia digital dapat memberikan nilai tambah bagi industri ikan hias di Indonesia. Oleh karena itu, kami berkomitmen untuk terus berinovasi, menghadirkan produk berkualitas, serta menjadi jembatan antara komunitas pecinta ikan dengan teknologi masa kini."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
