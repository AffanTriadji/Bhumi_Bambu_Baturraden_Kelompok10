@extends('layouts.public')
 
@section('title', 'Cerita Kami | Wisata Bhumi Bambu Baturraden')
 
@section('content')
<article class="container page-section">
    <div style="max-width: 720px;">
        <h1 class="heading-xl">Merawat rumpun bambu, membuka ruang istirahat di lereng Gunung Slamet</h1>
        <p class="text-base text-muted mt-4">
            Bhumi Bambu tumbuh dari upaya warga Desa Karangsalam menjaga kawasan resapan mata air pegunungan agar tetap lestari sambil menghadirkan manfaat ekonomi yang berkelanjutan.
        </p>
    </div>
 
    <div class="photo-frame-wide mt-8">
        <img src="{{ asset('images/spot-bambu.jpg') }}" alt="Jalur hutan bambu Wisata Bhumi Bambu Baturraden">
    </div>
 
    <div class="two-col-main mt-8">
        <div class="stack-md text-body">
            <p>
                Di selatan puncak Gunung Slamet, rimbunnya bambu petung sejak lama berperan sebagai penyangga tanah dan penjaga kejernihan sungai desa. Alih-alih membuka lahan secara masif, pengelola Bhumi Bambu menata jalur setapak, dek tenda dari kayu daur ulang, dan pendopo bambu mengikuti kontur alami perbukitan.
            </p>
            <p>
                Kini kawasan ini melayani keluarga yang ingin berkemah dengan tenang, komunitas yang mencari udara sejuk, hingga instansi dan sekolah yang mengadakan kegiatan outbound edukatif. Seluruh proses pemesanan dilakukan secara transparan melalui sistem daring agar kapasitas area selalu terjaga dan setiap tamu mendapatkan pelayanan yang tertata.
            </p>
        </div>
 
        <div class="story-aside">
            <div>
                <h2 class="heading-sm">Konservasi bambu dan air</h2>
                <p class="text-sm text-muted mt-1">Jumlah area berkemah dibatasi pada 10 lahan tenda aktif agar daya dukung alam dan ketenangan suasana tetap terjaga.</p>
            </div>
            <div class="divider-top">
                <h2 class="heading-sm">Dikelola warga Karangsalam</h2>
                <p class="text-sm text-muted mt-1">Mulai dari fasilitator outbound, pengelola operasional tenda, hingga dapur sarapan tradisional dijalankan oleh warga setempat.</p>
            </div>
            <div class="divider-top">
                <h2 class="heading-sm">Reservasi terukur dan transparan</h2>
                <p class="text-sm text-muted mt-1">Bukti pembayaran diverifikasi langsung oleh tim kami dan e-tiket tersimpan permanen di akun pengunjung.</p>
            </div>
        </div>
    </div>
</article>
@endsection
