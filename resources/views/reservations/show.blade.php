@extends('layouts.public')
 
@section('title', 'Detail Reservasi ' . $reservation->booking_code)
@section('page_title', 'Detail reservasi ' . $reservation->booking_code)
@section('page_subtitle', 'Rincian pemesanan, status verifikasi, dan riwayat pembayaran')
 
@section('header_actions')
    <div class="row-wrap">
        <a href="{{ route('visitor.reservations.index') }}" class="btn btn-outline btn-sm">Kembali</a>
        @if ($reservation->ticket_code && in_array($reservation->status, ['disetujui', 'check_in', 'check_out']))
            <a href="{{ route('visitor.reservations.eticket', $reservation) }}" class="btn btn-primary btn-sm">Buka e-tiket</a>
        @endif
    </div>
@endsection
 
@section('content')
<div class="two-col-main">
    <div class="stack-lg">
        <div class="card card-pad stack-md">
            <div class="row-between divider-bottom">
                <div>
                    <p class="text-xs text-subtle">Kode booking</p>
                    <p class="mono text-lg font-semibold mt-1">{{ $reservation->booking_code }}</p>
                </div>
                <span class="badge {{ $reservation->statusBadgeClass() }}">{{ $reservation->statusLabel() }}</span>
            </div>
 
            @if ($reservation->status === 'ditolak')
                <div class="alert alert-danger">
                    <div class="stack-xs text-xs">
                        <p class="font-semibold">Pembayaran ditolak oleh admin</p>
                        <p>{{ $reservation->rejection_reason }}</p>
                        <div class="mt-2">
                            <a href="{{ route('visitor.reservations.edit', $reservation) }}" class="btn btn-danger btn-sm">Ajukan ulang bukti pembayaran</a>
                        </div>
                    </div>
                </div>
            @endif
 
            <div class="form-grid-2 text-sm">
                <div>
                    <p class="text-xs text-subtle">Paket wisata</p>
                    <p class="font-semibold mt-1">{{ $reservation->package->name }}</p>
                    <p class="text-xs text-muted mt-1">{{ $reservation->package->categoryLabel() }} | {{ $reservation->durationLabel() }}</p>
                </div>
                <div>
                    <p class="text-xs text-subtle">{{ $reservation->package->isOutbound() ? 'Jadwal kunjungan' : 'Jadwal menginap' }}</p>
                    @if ($reservation->package->isOutbound())
                        <p class="font-semibold mt-1">{{ $reservation->check_in_date->translatedFormat('l, d F Y') }}</p>
                        <p class="text-xs text-muted tabular mt-1">{{ $reservation->package->check_in_time }} | {{ $reservation->guest_count }} orang</p>
                    @else
                        <p class="font-semibold mt-1">{{ $reservation->check_in_date->translatedFormat('d M Y') }} – {{ $reservation->computedCheckOutDate()->translatedFormat('d M Y') }}</p>
                        <p class="text-xs text-muted tabular mt-1">{{ $reservation->durationLabel() }} | Check-in {{ $reservation->package->check_in_time }} | {{ $reservation->guest_count }} orang</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs text-subtle">Penanggung jawab</p>
                    <p class="font-semibold mt-1">{{ $reservation->customer_name }}</p>
                    <p class="text-xs text-muted tabular mt-1">{{ $reservation->customer_phone }} | {{ $reservation->customer_email }}</p>
                </div>
                <div>
                    <p class="text-xs text-subtle">{{ $reservation->package->isOutbound() ? 'Kode tiket & akses kawasan' : 'Kode tiket & lahan tenda' }}</p>
                    <p class="mono font-semibold text-pine mt-1">{{ $reservation->ticket_code ?? 'Belum terbit' }}</p>
                    @if ($reservation->package->isOutbound())
                        <p class="text-xs text-muted mt-1">Kunjungan rombongan harian (tanpa lahan tenda)</p>
                    @else
                        <p class="text-xs text-muted mt-1">{{ $reservation->tent ? $reservation->tent->tent_number . ' - ' . $reservation->tent->name : 'Lahan tenda ditetapkan saat check-in' }}</p>
                    @endif
                </div>
            </div>
 
            @if ($reservation->notes)
                <div class="divider-top text-xs text-muted">
                    <strong class="text-body">Catatan:</strong> {{ $reservation->notes }}
                </div>
            @endif
        </div>
 
        <div class="card card-pad">
            <h3 class="heading-sm divider-bottom">Riwayat pembayaran</h3>
            <div class="stack-sm mt-3">
                @foreach ($reservation->payments as $payment)
                    <div class="row-between divider-bottom" style="padding-bottom: 12px;">
                        <div>
                            <p class="text-sm font-semibold">
                                {{ $payment->typeLabel() }}
                                <span class="text-xs font-medium text-muted">| {{ $payment->statusLabel() }}</span>
                            </p>
                            <p class="text-xs text-subtle tabular mt-1">
                                {{ $payment->methodLabel() }} | {{ optional($payment->paid_at)->translatedFormat('d M Y, H:i') }} WIB
                            </p>
                        </div>
                        <div class="row">
                            <span class="font-semibold text-sm tabular">{{ \App\Models\Reservation::formatRupiah($payment->amount) }}</span>
                            @if ($payment->proof_image)
                                <button type="button"
                                        onclick="openProofModal('{{ asset('storage/' . $payment->proof_image) }}', 'Bukti bayar {{ $reservation->booking_code }}', '{{ $payment->typeLabel() }} | {{ \App\Models\Reservation::formatRupiah($payment->amount) }}')"
                                        class="btn btn-outline btn-sm">
                                    Lihat bukti
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="card card-pad">
            <h3 class="heading-sm divider-bottom">Riwayat perubahan status</h3>
            <div class="stack-sm mt-3">
                @forelse ($reservation->statusLogs as $log)
                    <div class="row-between divider-bottom" style="padding-bottom: 10px;">
                        <div>
                            <p class="text-sm font-semibold">{{ $log->newStatusLabel() }}</p>
                            @if ($log->note)
                                <p class="text-xs text-muted mt-1">{{ $log->note }}</p>
                            @endif
                        </div>
                        <div class="text-right text-xs text-subtle tabular nowrap">
                            <p>{{ $log->created_at->translatedFormat('d M Y, H:i') }} WIB</p>
                            @if ($log->user)
                                <p>{{ $log->user->name }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-subtle">Belum ada catatan riwayat status.</p>
                @endforelse
            </div>
        </div>
    </div>
 
    <div>
        <div class="card card-pad stack-md">
            <h3 class="heading-sm divider-bottom">Ringkasan pembayaran</h3>
            <div class="stack-sm">
                <div class="summary-row">
                    <span class="text-muted">Skema</span>
                    <span class="font-semibold">{{ $reservation->schemeLabel() }}</span>
                </div>
                <div class="summary-row">
                    <span class="text-muted">Total tagihan</span>
                    <span class="font-semibold tabular">{{ \App\Models\Reservation::formatRupiah($reservation->total_price) }}</span>
                </div>
                <div class="summary-row">
                    <span class="text-muted">Terverifikasi dibayar</span>
                    <span class="font-semibold text-green tabular">{{ \App\Models\Reservation::formatRupiah($reservation->amount_paid) }}</span>
                </div>
                <div class="summary-row divider-top">
                    <span class="font-semibold">Sisa tagihan</span>
                    <span class="font-bold tabular {{ $reservation->remaining_balance > 0 ? 'text-amber' : 'text-green' }}">
                        {{ $reservation->remaining_balance > 0 ? \App\Models\Reservation::formatRupiah($reservation->remaining_balance) : 'Lunas 100%' }}
                    </span>
                </div>
            </div>
 
            @if ($reservation->remaining_balance > 0 && in_array($reservation->status, ['disetujui', 'check_in']))
                <div class="sub-box text-xs text-body">
                    Sisa tagihan sebesar <strong class="tabular">{{ \App\Models\Reservation::formatRupiah($reservation->remaining_balance) }}</strong> dapat dilunasi via QRIS, Tunai (Cash), atau Transfer Bank di front desk sebelum check-in.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
