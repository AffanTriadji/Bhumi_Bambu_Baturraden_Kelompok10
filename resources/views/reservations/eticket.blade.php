@extends('layouts.public')
 
@section('title', 'E-Tiket ' . $reservation->ticket_code)
@section('page_title', 'E-tiket resmi')
@section('page_subtitle', 'Tunjukkan kode tiket ini kepada petugas front desk saat kedatangan')
 
@section('header_actions')
    <div class="row-wrap">
        <a href="{{ route('visitor.reservations.index') }}" class="btn btn-outline btn-sm">Kembali</a>
        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">Cetak / simpan PDF</button>
    </div>
@endsection
 
@section('content')
<div class="eticket">
    <div class="eticket-head">
        <div class="row" style="gap: 16px;">
            <img src="{{ asset('images/logo-bhumi-bambu.png') }}" alt="Bhumi Bambu Baturraden" style="height: 48px; width: auto;">
            <div style="border-left: 1px solid rgba(255,255,255,0.18); padding-left: 16px;">
                <p class="text-sm font-semibold">Voucher reservasi resmi</p>
                <p class="text-xs mt-1" style="color: rgba(236,231,220,0.72);">Desa Karangsalam, Baturraden</p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-xs" style="color: rgba(236,231,220,0.68);">Kode tiket</p>
            <p class="mono text-lg font-semibold mt-1" style="color: var(--teak-400);">{{ $reservation->ticket_code }}</p>
        </div>
    </div>
 
    <div class="eticket-body">
        <div class="stack-md">
            <div class="row-wrap text-xs">
                <span class="badge {{ $reservation->statusBadgeClass() }}">{{ $reservation->statusLabel() }}</span>
                <span class="font-semibold tabular {{ $reservation->isPaidOff() ? 'text-green' : 'text-amber' }}">
                    {{ $reservation->isPaidOff() ? 'Lunas 100%' : 'DP 50% | Sisa ' . \App\Models\Reservation::formatRupiah($reservation->remaining_balance) }}
                </span>
            </div>
 
            <div>
                <p class="text-xs text-subtle">{{ $reservation->package->categoryLabel() }}</p>
                <h2 class="heading-lg mt-1">{{ $reservation->package->name }}</h2>
            </div>
 
            <div class="form-grid-2 text-sm">
                <div>
                    <p class="text-xs text-subtle">Kode booking</p>
                    <p class="mono font-semibold mt-1">{{ $reservation->booking_code }}</p>
                </div>
                <div>
                    <p class="text-xs text-subtle">Nama pemesan</p>
                    <p class="font-semibold mt-1">{{ $reservation->customer_name }}</p>
                </div>
                <div>
                    <p class="text-xs text-subtle">{{ $reservation->package->isOutbound() ? 'Tanggal kunjungan' : 'Jadwal menginap' }}</p>
                    @if ($reservation->package->isOutbound())
                        <p class="font-semibold mt-1">{{ $reservation->check_in_date->translatedFormat('d F Y') }}</p>
                        <p class="text-xs text-muted tabular">Mulai {{ $reservation->package->check_in_time }}</p>
                    @else
                        <p class="font-semibold mt-1">{{ $reservation->check_in_date->translatedFormat('d M') }} – {{ $reservation->computedCheckOutDate()->translatedFormat('d M Y') }}</p>
                        <p class="text-xs text-muted tabular">Check-in {{ $reservation->package->check_in_time }} | Check-out {{ $reservation->package->check_out_time }}</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs text-subtle">Peserta &amp; durasi</p>
                    <p class="font-semibold tabular mt-1">{{ $reservation->guest_count }} orang</p>
                    <p class="text-xs text-muted">{{ $reservation->durationLabel() }}</p>
                </div>
 
                @if ($reservation->package->isOutbound())
                    <div class="span-2 divider-top">
                        <p class="text-xs text-subtle">Tipe kunjungan</p>
                        <p class="font-semibold mt-1">Tiket rombongan harian Outbound &amp; Gathering (tanpa lahan tenda)</p>
                    </div>
                @elseif ($reservation->tent)
                    <div class="span-2 divider-top">
                        <p class="text-xs text-subtle">Penempatan lahan tenda</p>
                        <p class="font-semibold mt-1">{{ $reservation->tent->tent_number }} - {{ $reservation->tent->name }}</p>
                    </div>
                @endif
            </div>
        </div>
 
        <div class="eticket-stub">
            <div class="qr-box">
                <svg viewBox="0 0 100 100" style="width: 100%; height: 100%; color: var(--pine-900);" fill="currentColor">
                    <rect x="4" y="4" width="26" height="26" rx="2" fill="none" stroke="currentColor" stroke-width="6"/>
                    <rect x="11" y="11" width="12" height="12"/>
                    <rect x="70" y="4" width="26" height="26" rx="2" fill="none" stroke="currentColor" stroke-width="6"/>
                    <rect x="77" y="11" width="12" height="12"/>
                    <rect x="4" y="70" width="26" height="26" rx="2" fill="none" stroke="currentColor" stroke-width="6"/>
                    <rect x="11" y="77" width="12" height="12"/>
                    @php $hash = md5($reservation->ticket_code); @endphp
                    @for ($i = 0; $i < 25; $i++)
                        @if (hexdec($hash[$i % 32]) % 2 === 0)
                            <rect x="{{ 36 + ($i % 5) * 12 }}" y="{{ 36 + intdiv($i, 5) * 12 }}" width="9" height="9" rx="1"/>
                        @endif
                    @endfor
                    <rect x="40" y="10" width="8" height="8"/><rect x="52" y="18" width="8" height="8"/>
                    <rect x="10" y="42" width="8" height="8"/><rect x="20" y="52" width="8" height="8"/>
                </svg>
            </div>
            <p class="mono text-xs font-semibold mt-3">{{ $reservation->ticket_code }}</p>
            <p class="text-xs text-subtle mt-1">Validasi di front desk</p>
        </div>
    </div>
 
    <div class="eticket-footer tabular">
        <div class="row-wrap">
            <span>Total: <strong>{{ \App\Models\Reservation::formatRupiah($reservation->total_price) }}</strong></span>
            <span>|</span>
            <span>Terbayar: <strong class="text-green">{{ \App\Models\Reservation::formatRupiah($reservation->amount_paid) }}</strong></span>
            @if ($reservation->remaining_balance > 0)
                <span>|</span>
                <span>Sisa DP: <strong class="text-amber">{{ \App\Models\Reservation::formatRupiah($reservation->remaining_balance) }}</strong></span>
            @endif
        </div>
        <span class="text-subtle">Tersimpan permanen di akun Anda</span>
    </div>
</div>
@endsection
