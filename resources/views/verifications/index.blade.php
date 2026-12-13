@extends('layouts.dashboard')
 
@section('title', 'Verifikasi Pembayaran')
@section('page_title', 'Verifikasi pembayaran')
@section('page_subtitle', 'Tinjau bukti transfer pengunjung dan terbitkan e-tiket secara otomatis')
 
@section('content')
<div class="stack-lg">
    <div class="stat-strip cols-3">
        <div class="stat-item">
            <p class="stat-label">Menunggu verifikasi</p>
            <p class="stat-value text-amber">{{ $counts['pending'] }}</p>
        </div>
        <div class="stat-item">
            <p class="stat-label">Disetujui / tiket terbit</p>
            <p class="stat-value text-green">{{ $counts['approved'] }}</p>
        </div>
        <div class="stat-item">
            <p class="stat-label">Ditolak</p>
            <p class="stat-value text-red">{{ $counts['rejected'] }}</p>
        </div>
    </div>
 
    <div class="tabs-bar">
        <div class="tabs">
            @php
                $tabs = [
                    'menunggu_verifikasi' => 'Menunggu verifikasi',
                    'disetujui' => 'Disetujui',
                    'ditolak' => 'Ditolak',
                    'all' => 'Semua pesanan',
                ];
            @endphp
            @foreach ($tabs as $key => $label)
                <a href="{{ route('admin.verifications.index', ['status' => $key, 'q' => $search]) }}" class="tab-link {{ $status === $key ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
 
        <form method="GET" action="{{ route('admin.verifications.index') }}" class="row">
            <input type="hidden" name="status" value="{{ $status }}">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode booking atau nama" class="form-control form-control-sm" style="width: 220px;">
            <button type="submit" class="btn btn-primary btn-sm">Cari</button>
        </form>
    </div>
 
    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Booking &amp; pemesan</th>
                        <th>Paket &amp; jadwal</th>
                        <th class="text-right">Nominal bayar</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservations as $res)
                        @php $payment = $res->latestPayment; @endphp
                        <tr>
                            <td>
                                <p class="mono text-xs font-semibold">{{ $res->booking_code }}</p>
                                <p class="font-semibold text-sm mt-1">{{ $res->customer_name }}</p>
                                <p class="text-xs text-subtle tabular">{{ $res->customer_phone }}</p>
                                @if ($res->ticket_code)
                                    <p class="mono text-xs text-pine mt-1">{{ $res->ticket_code }}</p>
                                @endif
                            </td>
                            <td>
                                <p class="text-xs text-subtle">{{ $res->package->categoryLabel() }}</p>
                                <p class="font-semibold text-sm mt-1">{{ $res->package->name }}</p>
                                <p class="text-xs text-muted tabular mt-1">
                                    @if ($res->package->isOutbound())
                                        {{ $res->check_in_date->translatedFormat('d M Y') }} | {{ $res->guest_count }} org
                                    @else
                                        {{ $res->check_in_date->translatedFormat('d M') }} – {{ $res->computedCheckOutDate()->translatedFormat('d M Y') }} ({{ $res->durationLabel() }}) | {{ $res->guest_count }} org
                                    @endif
                                </p>
                            </td>
                            <td class="text-right nowrap">
                                <p class="font-semibold tabular">
                                    {{ $payment ? \App\Models\Reservation::formatRupiah($payment->amount) : \App\Models\Reservation::formatRupiah($res->total_price) }}
                                </p>
                                <p class="text-xs text-muted">{{ $res->schemeLabel() }} | {{ $payment ? $payment->methodLabel() : '-' }}</p>
                                <p class="text-xs text-subtle tabular">Total: {{ \App\Models\Reservation::formatRupiah($res->total_price) }}</p>
                            </td>
                            <td class="nowrap">
                                @if ($payment && $payment->proof_image)
                                    <button type="button"
                                            onclick="openProofModal('{{ asset('storage/' . $payment->proof_image) }}', 'Bukti bayar {{ $res->booking_code }}', '{{ $res->customer_name }} | {{ $payment->typeLabel() }} {{ \App\Models\Reservation::formatRupiah($payment->amount) }}')"
                                            class="btn btn-outline btn-sm">
                                        Lihat bukti
                                    </button>
                                @else
                                    <span class="text-xs text-subtle">-</span>
                                @endif
                            </td>
                            <td class="nowrap">
                                <span class="badge {{ $res->statusBadgeClass() }}">{{ $res->statusLabel() }}</span>
                                @if ($res->status === 'ditolak' && $res->rejection_reason)
                                    <p class="text-xs text-red mt-1" style="max-width: 180px; white-space: normal;">{{ $res->rejection_reason }}</p>
                                @endif
                            </td>
                            <td class="text-right nowrap">
                                @if ($res->status === 'menunggu_verifikasi')
                                    <div class="row-end">
                                        <form method="POST" action="{{ route('admin.verifications.approve', $res) }}"
                                              onsubmit="return confirmFormSubmit(this, 'Setujui pembayaran?', 'Kode tiket akan diterbitkan otomatis ke akun {{ addslashes($res->customer_name) }}.', 'Approve & terbitkan tiket', 'primary')">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-sm">Approve</button>
                                        </form>
                                        <button type="button"
                                                onclick="openRejectModal('{{ route('admin.verifications.reject', $res) }}', '{{ $res->booking_code }} | {{ addslashes($res->customer_name) }}')"
                                                class="btn btn-danger-outline btn-sm">
                                            Reject
                                        </button>
                                    </div>
                                @elseif ($res->status === 'ditolak')
                                    <form method="POST" action="{{ route('admin.verifications.destroy', $res) }}"
                                          onsubmit="return confirmFormSubmit(this, 'Hapus reservasi ditolak?', 'Data reservasi {{ $res->booking_code }} yang ditolak akan dihapus permanen.', 'Hapus', 'danger')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost-danger btn-sm">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-xs text-subtle">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">Tidak ada data pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
 
<div id="rejectModal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-header">
            <div>
                <h3 class="heading-md">Tolak pembayaran</h3>
                <p id="rejectModalSub" class="text-xs text-muted mt-1"></p>
            </div>
            <button type="button" class="modal-close" onclick="closeRejectModal()" aria-label="Tutup">&times;</button>
        </div>
        <form id="rejectForm" method="POST" action="" class="stack-md mt-4">
            @csrf
            <div class="form-group">
                <label class="form-label">Catatan alasan penolakan</label>
                <textarea name="rejection_reason" rows="3" required minlength="5"
                          placeholder="Nominal transfer tidak sesuai atau gambar bukti transfer tidak terbaca jelas"
                          class="form-control"></textarea>
            </div>
            <div class="row-end">
                <button type="button" onclick="closeRejectModal()" class="btn btn-outline btn-sm">Batal</button>
                <button type="submit" class="btn btn-danger btn-sm">Tolak &amp; kirim catatan</button>
            </div>
        </form>
    </div>
</div>
@endsection
 
@push('scripts')
<script>
    function openRejectModal(actionUrl, subtitle) {
        document.getElementById('rejectForm').action = actionUrl;
        document.getElementById('rejectModalSub').textContent = subtitle;
        document.getElementById('rejectModal').classList.add('is-open');
    }
 
    function closeRejectModal() {
        document.getElementById('rejectModal').classList.remove('is-open');
    }
</script>
@endpush
