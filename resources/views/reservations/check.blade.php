@extends('layouts.public')
 
@section('title', 'Cek Status Reservasi | Wisata Bhumi Bambu Baturraden')
 
@section('content')
<section class="container page-section">
    <div class="check-card">
        <div class="text-center mb-6">
            <p class="eyebrow">Pelacakan Tiket</p>
            <h1 class="heading-xl mt-1">Cek Status Reservasi</h1>
            <p class="text-sm text-muted mt-2">
                Masukkan kode reservasi dan nomor WhatsApp Anda saat pemesanan untuk melihat status verifikasi dan riwayat tiket.
            </p>
        </div>
 
        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="alert-list" style="margin-top: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
 
        <form method="GET" action="{{ route('reservations.check') }}" class="stack-md">
            <div class="form-group">
                <div class="row-between">
                    <label for="bookingCodeInput" class="form-label" style="text-transform: uppercase; letter-spacing: 0.06em;">Kode Reservasi</label>
                    <span class="text-xs text-subtle">Contoh: BB-2026B202</span>
                </div>
                <input id="bookingCodeInput" type="text" name="booking_code" value="{{ old('booking_code', $bookingCode) }}" required placeholder="BB-2026B202" class="form-control mono">
            </div>
 
            <div class="form-group">
                <div class="row-between">
                    <label for="phoneInput" class="form-label" style="text-transform: uppercase; letter-spacing: 0.06em;">Nomor WhatsApp</label>
                    <span class="text-xs text-subtle">Nomor aktif saat pemesanan</span>
                </div>
                <input id="phoneInput" type="text" name="phone" value="{{ old('phone', $phone) }}" required placeholder="081234567890" class="form-control tabular">
            </div>
 
            <button type="submit" class="btn btn-primary btn-lg btn-block btn-pill mt-2">
                Cari Status Reservasi &rarr;
            </button>
        </form>
 
        <p class="divider-top mt-6 text-center text-xs text-muted">
            Ingin mengunduh e-tiket atau unggah ulang bukti?
            <a href="{{ route('login') }}" class="font-semibold text-pine link-underline">Masuk ke akun pengunjung</a>
        </p>
    </div>
 
    <p class="text-center text-xs text-subtle mt-4">
        Data reservasi dilindungi dan hanya dapat diakses menggunakan kombinasi kode booking dan nomor WhatsApp terdaftar.
    </p>
 
    @if ($reservation)
        <div class="card card-pad stack-md mt-8" style="max-width: 720px; margin-left: auto; margin-right: auto;">
            <div class="row-between divider-bottom">
                <div>
                    <p class="eyebrow">Hasil Pelacakan</p>
                    <p class="mono text-xl font-bold mt-1">{{ $reservation->booking_code }}</p>
                </div>
                <span class="badge {{ $reservation->statusBadgeClass() }}">{{ $reservation->statusLabel() }}</span>
            </div>
 
            <div class="form-grid-2 text-sm">
                <div>
                    <p class="text-xs text-subtle">Nama pemesan</p>
                    <p class="font-semibold mt-1">{{ $reservation->customer_name }}</p>
                </div>
                <div>
                    <p class="text-xs text-subtle">Paket wisata</p>
                    <p class="font-semibold mt-1">{{ $reservation->package->name }}</p>
                    <p class="text-xs text-muted">{{ $reservation->durationLabel() }} | {{ $reservation->guest_count }} orang</p>
                </div>
                <div>
                    <p class="text-xs text-subtle">Jadwal</p>
                    @if ($reservation->package->isOutbound())
                        <p class="font-semibold mt-1">{{ $reservation->check_in_date->translatedFormat('d M Y') }}</p>
                    @else
                        <p class="font-semibold mt-1">{{ $reservation->check_in_date->translatedFormat('d M') }} – {{ $reservation->computedCheckOutDate()->translatedFormat('d M Y') }}</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs text-subtle">Status pembayaran</p>
                    <p class="font-semibold mt-1 {{ $reservation->isPaidOff() ? 'text-green' : 'text-amber' }}">
                        {{ $reservation->paymentStatusLabel() }}
                    </p>
                    @if ($reservation->remaining_balance > 0)
                        <p class="text-xs text-muted tabular">Sisa: {{ \App\Models\Reservation::formatRupiah($reservation->remaining_balance) }}</p>
                    @endif
                </div>
            </div>
 
            @if ($reservation->ticket_code)
                <div class="sub-box row-between">
                    <div>
                        <p class="text-xs text-subtle">Kode e-tiket</p>
                        <p class="mono font-semibold text-pine mt-1">{{ $reservation->ticket_code }}</p>
                    </div>
                    @auth
                        @if (auth()->id() === $reservation->user_id)
                            <a href="{{ route('visitor.reservations.eticket', $reservation) }}" class="btn btn-primary btn-sm btn-pill">Buka E-Tiket</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm btn-pill">Masuk untuk Cetak E-Tiket</a>
                    @endauth
                </div>
            @endif
 
            @if ($reservation->status === 'ditolak' && $reservation->rejection_reason)
                <div class="alert alert-danger text-xs">
                    <p><strong>Alasan penolakan:</strong> {{ $reservation->rejection_reason }}</p>
                </div>
            @endif
 
            @if ($reservation->statusLogs->isNotEmpty())
                <div class="divider-top">
                    <p class="heading-sm mb-2">Riwayat Status</p>
                    <div class="stack-xs text-xs">
                        @foreach ($reservation->statusLogs as $log)
                            <div class="row-between">
                                <span class="font-semibold text-ink">{{ $log->newStatusLabel() }}{{ $log->note ? ' - ' . $log->note : '' }}</span>
                                <span class="text-subtle tabular nowrap">{{ $log->created_at->translatedFormat('d M Y, H:i') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @elseif ($notFound)
        <div class="alert alert-danger mt-6" style="max-width: 540px; margin-left: auto; margin-right: auto;">
            <div class="stack-xs">
                <p class="font-semibold">Data reservasi tidak ditemukan</p>
                <p class="text-xs">Pastikan kode booking (contoh: <span class="mono">BB-2026B202</span>) dan nomor WhatsApp sesuai dengan data saat pemesanan.</p>
            </div>
        </div>
    @endif
</section>
@endsection
