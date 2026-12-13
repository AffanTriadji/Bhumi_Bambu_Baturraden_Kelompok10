@extends('layouts.public')
 
@section('title', 'Ajukan Ulang Bukti Pembayaran')
@section('page_title', 'Ajukan ulang bukti pembayaran')
@section('page_subtitle', 'Unggah bukti pembayaran terbaru untuk reservasi ' . $reservation->booking_code)
 
@section('header_actions')
    <a href="{{ route('visitor.reservations.show', $reservation) }}" class="btn btn-outline btn-sm">Kembali ke detail</a>
@endsection
 
@section('content')
<div class="card card-pad stack-md" style="max-width: 680px;">
    <div class="alert alert-danger">
        <div class="stack-xs text-xs">
            <p class="font-semibold">Alasan penolakan sebelumnya</p>
            <p>{{ $reservation->rejection_reason ?? 'Bukti pembayaran tidak sesuai.' }}</p>
        </div>
    </div>
 
    <div class="sub-box stack-xs text-sm">
        <p class="font-semibold">{{ $reservation->package->name }}</p>
        <p class="text-xs text-muted tabular">
            @if ($reservation->package->isOutbound())
                Kunjungan {{ $reservation->check_in_date->translatedFormat('d F Y') }} | {{ $reservation->guest_count }} orang
            @else
                {{ $reservation->check_in_date->translatedFormat('d M') }} – {{ $reservation->computedCheckOutDate()->translatedFormat('d M Y') }} ({{ $reservation->durationLabel() }}) | {{ $reservation->guest_count }} orang
            @endif
        </p>
        <p class="font-semibold tabular mt-1">Total tagihan: {{ \App\Models\Reservation::formatRupiah($reservation->total_price) }}</p>
    </div>
 
    <form method="POST" action="{{ route('visitor.reservations.update', $reservation) }}" enctype="multipart/form-data" class="stack-md">
        @csrf
        @method('PUT')
 
        <div class="form-group">
            <label class="form-label">Skema pembayaran</label>
            <div class="choice-grid">
                <label class="choice-option">
                    <input type="radio" name="payment_scheme" value="dp_50" @checked(old('payment_scheme', $reservation->payment_scheme) === 'dp_50')>
                    <div class="choice-box">
                        <p class="font-semibold text-sm">DP 50%</p>
                        <p class="text-xs text-muted tabular mt-1">{{ \App\Models\Reservation::formatRupiah((int) ceil($reservation->total_price / 2)) }}</p>
                    </div>
                </label>
                <label class="choice-option">
                    <input type="radio" name="payment_scheme" value="lunas_100" @checked(old('payment_scheme', $reservation->payment_scheme) === 'lunas_100')>
                    <div class="choice-box">
                        <p class="font-semibold text-sm">Lunas 100%</p>
                        <p class="text-xs text-muted tabular mt-1">{{ \App\Models\Reservation::formatRupiah($reservation->total_price) }}</p>
                    </div>
                </label>
            </div>
        </div>
 
        <div class="form-group">
            <label class="form-label">Metode pembayaran</label>
            <input type="hidden" name="payment_method" id="resubmitPaymentMethod" value="{{ old('payment_method', 'qris') }}">
            <div class="pay-tabs" role="tablist">
                <button type="button" id="resubmitTabQris" class="pay-tab is-active" onclick="setResubmitPayment('qris')">QRIS</button>
                <button type="button" id="resubmitTabTransfer" class="pay-tab" onclick="setResubmitPayment('transfer_manual')">Transfer Bank BRI</button>
            </div>
        </div>
 
        <div id="resubmitQrisPanel" class="qris-panel">
            <div class="stack-xs text-center">
                <img src="{{ asset('images/qris-bhumi-bambu.jpg') }}" alt="QRIS Wisata Bhumi Bambu Baturraden" class="qris-card-img">
                <a href="{{ asset('images/qris-bhumi-bambu.jpg') }}" download="QRIS-Wisata-Bhumi-Bambu.jpg" class="text-xs font-semibold text-pine mt-1">&darr; Unduh QR</a>
            </div>
            <div class="stack-xs text-xs text-body">
                <p class="heading-sm text-ink">Scan QRIS Wisata Bhumi Bambu</p>
                <p>NMID: <span class="mono font-semibold text-ink">ID1026008891234</span></p>
                <p class="text-subtle">Scan lewat GoPay, OVO, DANA, ShopeePay, atau Mobile Banking lalu unggah bukti bayar terbaru di bawah ini.</p>
            </div>
        </div>
 
        <div id="resubmitTransferPanel" class="sub-box stack-xs text-xs text-body hidden">
            <p class="font-semibold text-ink">Transfer Bank BRI</p>
            <p>No. Rekening: <span class="mono font-semibold text-ink">0077-01-009881-50-4</span> a.n. Pengelola Wisata Bhumi Bambu</p>
        </div>
 
        <div class="form-group">
            <label class="form-label">Unggah bukti pembayaran baru</label>
            <div class="upload-dropzone">
                <input type="file" name="proof_image" required accept="image/*,.pdf" class="form-control">
            </div>
        </div>
 
        <div class="form-group">
            <label class="form-label">Catatan untuk admin (opsional)</label>
            <textarea name="notes" rows="2" class="form-control">{{ old('notes', $reservation->notes) }}</textarea>
        </div>
 
        <div class="row-end divider-top">
            <a href="{{ route('visitor.reservations.show', $reservation) }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">Kirim ulang verifikasi</button>
        </div>
    </form>
</div>
@endsection
 
@push('scripts')
<script>
    const resubmitMethod = document.getElementById('resubmitPaymentMethod');
    const resubmitQris = document.getElementById('resubmitQrisPanel');
    const resubmitTransfer = document.getElementById('resubmitTransferPanel');
    const resubmitTabQris = document.getElementById('resubmitTabQris');
    const resubmitTabTransfer = document.getElementById('resubmitTabTransfer');
 
    function setResubmitPayment(method) {
        resubmitMethod.value = method;
        const isQris = method === 'qris';
        resubmitQris.classList.toggle('hidden', !isQris);
        resubmitTransfer.classList.toggle('hidden', isQris);
        resubmitTabQris.classList.toggle('is-active', isQris);
        resubmitTabTransfer.classList.toggle('is-active', !isQris);
    }
 
    setResubmitPayment(resubmitMethod.value || 'qris');
</script>
@endpush