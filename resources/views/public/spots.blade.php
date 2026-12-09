@extends('layouts.public')
 
@section('title', 'Spot Alami | Wisata Bhumi Bambu Baturraden')
 
@section('content')
<section class="container" style="padding-top: 48px; padding-bottom: 36px; border-bottom: 1px solid var(--border);">
    <div style="max-width: 640px;">
        <h1 class="heading-xl">Spot alami di kawasan Bhumi Bambu</h1>
        <p class="text-base text-muted mt-3">
            Dari aliran curug yang jernih hingga lapangan hijau berlatar perbukitan Baturraden, setiap sudut dirancang menyatu dengan lanskap asli lereng Gunung Slamet.
        </p>
    </div>
</section>
 
<section class="container page-section">
    @php
        $spots = [
            [
                'title' => 'Tirto Widodari & Kolam Mata Air',
                'meta' => 'Kolam renang alami lereng Gunung Slamet | Air jernih langsung dari mata air',
                'img' => asset('images/hero-bhumi-bambu.jpg'),
                'desc' => 'Kolam pemandian alami berwarna hijau toska yang dikelilingi tebing rimbun dan pancuran air terjun. Menjadi ikon utama Wisata Bhumi Bambu untuk berenang santai maupun berfoto.',
            ],
            [
                'title' => 'Curug Temon & Curug Kracakan',
                'meta' => 'Akses jalan kaki 5 menit dari area camping | Aliran sungai bebatuan alami',
                'img' => asset('images/spot-curug.jpg'),
                'desc' => 'Deretan air terjun alami yang mengalir tenang di sela pepohonan dan rumpun bambu. Aman untuk bermain air bersama keluarga di pagi hari dengan udara pegunungan yang sejuk.',
            ],
            [
                'title' => 'Hutan Bambu 50+ Spesies & Camping Ground',
                'meta' => 'Kawasan 5,5 hektar | 10 lahan tenda eksklusif (T-01 s/d T-10)',
                'img' => asset('images/pkg-camping.jpg'),
                'desc' => 'Hamparan rumput hijau berlatar rimbunnya puluhan jenis bambu tempat berdirinya 10 lahan tenda Camping Ground, lengkap dengan jalur setapak batu alam dan fasilitas kamar mandi air hangat.',
            ],
            [
                'title' => 'Jalur Trekking Bambu & Pendopo Gathering',
                'meta' => 'Kapasitas rombongan hingga 150 peserta | Pendopo bambu & area edukasi',
                'img' => asset('images/spot-bambu.jpg'),
                'desc' => 'Jalur pejalan kaki teduh di bawah kanopi bambu yang terhubung langsung ke pendopo bambu dan lapangan terbuka untuk kegiatan Outbound & Gathering instansi maupun sekolah.',
            ],
        ];
    @endphp
 
    <div class="editorial-list">
        @foreach ($spots as $idx => $spot)
            <div class="split-row-editorial {{ $idx % 2 === 1 ? 'reverse' : '' }}">
                <div class="split-media">
                    <div class="photo-frame">
                        <img src="{{ $spot['img'] }}" onerror="this.src='{{ asset('images/pkg-camping.jpg') }}'" alt="{{ $spot['title'] }}">
                    </div>
                </div>
                <div class="split-copy">
                    <p class="text-xs text-muted">{{ $spot['meta'] }}</p>
                    <h2 class="heading-lg mt-2">{{ $spot['title'] }}</h2>
                    <p class="text-sm text-muted mt-3">{{ $spot['desc'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
 
    <div class="row-between divider-top mt-8">
        <div>
            <h3 class="heading-lg">Rencanakan kunjungan Anda</h3>
            <p class="text-sm text-muted mt-1">Lihat paket menginap dan kegiatan rombongan yang tersedia.</p>
        </div>
        <a href="{{ \Illuminate\Support\Facades\Route::has('packages.catalog') ? route('packages.catalog') : route('home') }}" class="btn btn-primary">Buka katalog paket &rarr;</a>
    </div>
</section>
@endsection
