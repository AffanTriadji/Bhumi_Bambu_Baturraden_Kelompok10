@extends('layouts.public')
 
@section('title', 'Buat Reservasi Baru')
@section('page_title', 'Buat reservasi baru')
@section('page_subtitle', 'Pilih jadwal, sesuaikan data penanggung jawab, dan unggah bukti pembayaran')
 
@section('header_actions')
    <a href="{{ route('visitor.reservations.index') }}" class="btn btn-outline btn-sm">Reservasi saya</a>
@endsection
 
@section('content')
<form method="POST" action="{{ route('visitor.reservations.store') }}" enctype="multipart/form-data" id="bookingForm" class="two-col-main">
    @csrf
 
    <div class="stack-lg">
        <div class="card card-pad stack-md">
            <h2 class="heading-sm divider-bottom">Paket dan jadwal kunjungan</h2>
 
            <div class="form-group">
                <label class="form-label">Paket wisata</label>
                <select name="package_id" id="packageSelect" required class="form-control">
                    @foreach ($packages as $pkg)
                        <option value="{{ $pkg->id }}"
                                data-price="{{ $pkg->price }}"
                                data-category="{{ $pkg->category }}"
                                data-min="{{ $pkg->min_capacity }}"
                                data-max="{{ $pkg->max_capacity }}"
                                @selected(old('package_id', $selectedPackageId) == $pkg->id)>
                            {{ $pkg->name }} ({{ $pkg->formattedPrice() }} {{ $pkg->priceUnitLabel() }})
                        </option>
                    @endforeach
                </select>
            </div>
 
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Tanggal check-in</label>
                    <input type="date" name="check_in_date" id="checkInDateInput" value="{{ old('check_in_date', $selectedDate) }}" min="{{ now()->toDateString() }}" required class="form-control tabular">
                </div>
                <div class="form-group" id="nightsWrapper">
                    <label class="form-label">Lama menginap (malam)</label>
                    <select name="duration_nights" id="durationNightsInput" class="form-control tabular">
                        @for ($n = 1; $n <= 7; $n++)
                            <option value="{{ $n }}" @selected((int) old('duration_nights', 1) === $n)>{{ $n }} malam</option>
                        @endfor
                    </select>
                    <p id="checkOutHint" class="form-hint tabular">Check-out: -</p>
                </div>
                <div class="form-group span-2">
                    <label class="form-label">Jumlah peserta</label>
                    <input type="number" name="guest_count" id="guestCountInput" value="{{ old('guest_count', 2) }}" min="1" required class="form-control tabular">
                    <p id="capacityHint" class="form-hint tabular">Kapasitas paket: 2–6 orang</p>
                </div>
            </div>
        </div>
 
        <div class="card card-pad stack-md">
            <div class="divider-bottom">
                <h2 class="heading-sm">Data pemesan</h2>
                <p class="text-xs text-subtle mt-1">Terisi otomatis dari profil akun Anda dan dapat disesuaikan untuk nama rombongan.</p>
            </div>
 
            <div class="form-grid-2">
                <div class="form-group span-2">
                    <label class="form-label">Nama lengkap atau instansi</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name', $user->name) }}" required class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat email</label>
                    <input type="email" name="customer_email" value="{{ old('customer_email', $user->email) }}" required class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor WhatsApp</label>
                    <input type="text" name="customer_phone" value="{{ old('customer_phone', $user->phone_number) }}" required class="form-control tabular">
                </div>
                <div class="form-group span-2">
                    <label class="form-label">Catatan tambahan (opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Permintaan khusus tenda atau jadwal kedatangan" class="form-control">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>
 
        <div class="card card-pad stack-md">
            <h2 class="heading-sm divider-bottom">Skema dan bukti pembayaran</h2>
 
            <div class="choice-grid">
                <label class="choice-option">
                    <input type="radio" name="payment_scheme" value="dp_50" @checked(old('payment_scheme', 'dp_50') === 'dp_50') onchange="recalcPrice()">
                    <div class="choice-box">
                        <p class="font-semibold text-sm">DP 50%</p>
                        <p class="text-xs text-muted mt-1">Bayar 50% sekarang, pelunasan via QRIS, Tunai, atau Transfer di front desk saat check-in.</p>
                    </div>
                </label>
                <label class="choice-option">
                    <input type="radio" name="payment_scheme" value="lunas_100" @checked(old('payment_scheme') === 'lunas_100') onchange="recalcPrice()">
                    <div class="choice-box">
                        <p class="font-semibold text-sm">Lunas 100%</p>
                        <p class="text-xs text-muted mt-1">Bayar penuh sekarang tanpa sisa tagihan di lokasi.</p>
                    </div>
                </label>
            </div>
 
            <div class="form-group">
                <label class="form-label">Rekening Tujuan Bhumi Bambu (Pilih Metode)</label>
                <input type="hidden" name="payment_method" id="paymentMethodSelect" value="{{ old('payment_method', 'qris') }}">
                <div class="pay-tabs" role="tablist" aria-label="Pilih metode pembayaran">
                    <button type="button" id="tabBtnQris" class="pay-tab is-active" onclick="setPaymentMethod('qris')">QRIS</button>
                    <button type="button" id="tabBtnTransfer" class="pay-tab" onclick="setPaymentMethod('transfer_manual')">Transfer Bank BRI</button>
                </div>
            </div>
 
            <div id="qrisPanel" class="qris-panel">
                <div class="stack-xs text-center">
                    <img src="{{ asset('images/qris-bhumi-bambu.jpg') }}" alt="QRIS Wisata Bhumi Bambu Baturraden" class="qris-card-img">
                    <a href="{{ asset('images/qris-bhumi-bambu.jpg') }}" download="QRIS-Wisata-Bhumi-Bambu.jpg" class="text-xs font-semibold text-pine mt-1">
                        &darr; Unduh QR
                    </a>
                </div>
                <div class="stack-xs text-xs text-body">
                    <p class="heading-sm text-ink">Scan Melalui Semua Aplikasi E-Wallet</p>
                    <p>BCA Mobile, Livin, GoPay, OVO, DANA, &amp; ShopeePay bebas biaya admin transfer.</p>
                    <div class="sub-box mt-2 stack-xs">
                        <div class="row-between">
                            <span class="text-muted">NMID Resmi</span>
                            <span class="mono font-semibold text-ink">ID1026008891234</span>
                        </div>
                        <div class="row-between">
                            <span class="text-muted">Nominal Transfer</span>
                            <span id="qrisAmountDisplay" class="font-bold text-pine tabular">Rp 0</span>
                        </div>
                    </div>
                    <p class="text-subtle mt-1">&check; Pindai barcode QRIS &nbsp; &check; Pastikan nominal sesuai &nbsp; &check; Simpan bukti untuk diunggah.</p>
                </div>
            </div>
 
            <div id="transferPanel" class="sub-box stack-xs text-xs text-body hidden">
                <p class="font-semibold text-ink">Tujuan Transfer Bank Resmi</p>
                <div class="row-between mt-1">
                    <span class="text-muted">Bank</span>
                    <span class="font-semibold text-ink">Bank Rakyat Indonesia (BRI)</span>
                </div>
                <div class="row-between">
                    <span class="text-muted">No. Rekening</span>
                    <span class="mono font-semibold text-ink">0077-01-009881-50-4</span>
                </div>
                <div class="row-between">
                    <span class="text-muted">Atas Nama</span>
                    <span class="font-semibold text-ink">Pengelola Wisata Bhumi Bambu</span>
                </div>
                <div class="row-between divider-top mt-1" style="padding-top: 8px;">
                    <span class="text-muted">Nominal Transfer</span>
                    <span id="transferAmountDisplay" class="font-bold text-pine tabular">Rp 0</span>
                </div>
            </div>
 
            <div class="form-group">
                <label class="form-label">Unggah bukti transfer (JPG, PNG, WEBP, PDF - maks 3 MB)</label>
                <div class="upload-dropzone">
                    <input type="file" name="proof_image" required accept="image/*,.pdf" class="form-control">
                    <p class="form-hint mt-2">Pilih berkas struk atau screenshot pembayaran yang terbaca jelas.</p>
                </div>
            </div>
        </div>
    </div>
 
    <div class="sticky-box">
        <div class="card card-pad stack-md">
            <h3 class="heading-sm divider-bottom">Ringkasan tagihan</h3>
 
            <div class="stack-sm">
                <div class="summary-row">
                    <span class="text-muted">Tarif dasar</span>
                    <span id="summaryBasePrice" class="font-semibold tabular">Rp 0</span>
                </div>
                <div class="summary-row">
                    <span class="text-muted">Rincian</span>
                    <span id="summaryFormula" class="font-semibold tabular">-</span>
                </div>
                <div class="summary-row divider-top">
                    <span class="font-semibold">Total paket</span>
                    <span id="summaryTotalPrice" class="font-bold tabular">Rp 0</span>
                </div>
            </div>
 
            <div class="card-dark stack-xs">
                <div class="row-between text-xs" style="color: rgba(236,231,220,0.75);">
                    <span>Nominal bayar sekarang</span>
                    <span id="summarySchemeBadge" style="color: var(--teak-400); font-weight: 600;">DP 50%</span>
                </div>
                <p id="summaryPayNow" class="text-2xl font-bold tabular">Rp 0</p>
                <p id="summaryRemaining" class="text-xs tabular" style="color: rgba(236,231,220,0.72);">Sisa pelunasan di lokasi: Rp 0</p>
            </div>
 
            <button type="submit" id="submitBookingBtn" class="btn btn-primary btn-lg btn-block">
                Kirim reservasi dan bukti bayar
            </button>
 
            <p class="text-xs text-subtle">
                Kode tiket diterbitkan otomatis di halaman Reservasi saya segera setelah admin menyetujui bukti pembayaran.
            </p>
        </div>
    </div>
</form>
@endsection
 
@push('scripts')
<script>
    const pkgSelect = document.getElementById('packageSelect');
    const checkInInput = document.getElementById('checkInDateInput');
    const nightsWrapper = document.getElementById('nightsWrapper');
    const nightsInput = document.getElementById('durationNightsInput');
    const checkOutHint = document.getElementById('checkOutHint');
    const guestInput = document.getElementById('guestCountInput');
    const capacityHint = document.getElementById('capacityHint');
 
    function formatDateIndo(dateStr, addDays) {
        if (!dateStr) return '-';
        const parts = dateStr.split('-').map(Number);
        const dt = new Date(parts[0], parts[1] - 1, parts[2] + addDays);
        return dt.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
    }
 
    function recalcPrice() {
        const opt = pkgSelect.options[pkgSelect.selectedIndex];
        const price = parseInt(opt.dataset.price || 0, 10);
        const category = opt.dataset.category;
        const minCap = parseInt(opt.dataset.min || 1, 10);
        const maxCap = parseInt(opt.dataset.max || 100, 10);
 
        guestInput.min = minCap;
        guestInput.max = maxCap;
        if (parseInt(guestInput.value || 0, 10) < minCap) guestInput.value = minCap;
        if (parseInt(guestInput.value || 0, 10) > maxCap) guestInput.value = maxCap;
 
        const guests = parseInt(guestInput.value || minCap, 10);
        capacityHint.textContent = `Kapasitas paket: ${minCap}–${maxCap} orang`;
 
        let total = price;
        let formula = '1 malam × ' + formatRupiah(price);
        if (category === 'outbound_gathering') {
            nightsWrapper.classList.add('hidden');
            nightsInput.value = '1';
            total = price * guests;
            formula = `${guests} peserta × ${formatRupiah(price)}`;
        } else {
            nightsWrapper.classList.remove('hidden');
            const nights = Math.max(1, parseInt(nightsInput.value || 1, 10));
            total = price * nights;
            formula = `${nights} malam × ${formatRupiah(price)}`;
            checkOutHint.textContent = `Check-out: ${formatDateIndo(checkInInput.value, nights)} (12:00 WIB)`;
        }
 
        const scheme = document.querySelector('input[name="payment_scheme"]:checked')?.value || 'dp_50';
        const payNow = scheme === 'lunas_100' ? total : Math.ceil(total / 2);
        const remaining = total - payNow;
 
        document.getElementById('summaryBasePrice').textContent = formatRupiah(price);
        document.getElementById('summaryFormula').textContent = formula;
        document.getElementById('summaryTotalPrice').textContent = formatRupiah(total);
        document.getElementById('summarySchemeBadge').textContent = scheme === 'lunas_100' ? 'Lunas 100%' : 'DP 50%';
        document.getElementById('summaryPayNow').textContent = formatRupiah(payNow);
        document.getElementById('qrisAmountDisplay').textContent = formatRupiah(payNow);
        document.getElementById('transferAmountDisplay').textContent = formatRupiah(payNow);
        document.getElementById('summaryRemaining').textContent = remaining > 0
            ? `Sisa pelunasan di lokasi: ${formatRupiah(remaining)}`
            : 'Tidak ada sisa tagihan';
    }
 
    const paymentMethodInput = document.getElementById('paymentMethodSelect');
    const qrisPanel = document.getElementById('qrisPanel');
    const transferPanel = document.getElementById('transferPanel');
    const tabBtnQris = document.getElementById('tabBtnQris');
    const tabBtnTransfer = document.getElementById('tabBtnTransfer');
 
    function setPaymentMethod(method) {
        paymentMethodInput.value = method;
        const isQris = method === 'qris';
        qrisPanel.classList.toggle('hidden', !isQris);
        transferPanel.classList.toggle('hidden', isQris);
        tabBtnQris.classList.toggle('is-active', isQris);
        tabBtnTransfer.classList.toggle('is-active', !isQris);
    }
 
    setPaymentMethod(paymentMethodInput.value || 'qris');
 
    pkgSelect.addEventListener('change', function () {
        const opt = pkgSelect.options[pkgSelect.selectedIndex];
        guestInput.value = opt.dataset.min || 2;
        recalcPrice();
    });
    checkInInput.addEventListener('change', recalcPrice);
    nightsInput.addEventListener('change', recalcPrice);
    guestInput.addEventListener('input', recalcPrice);
    recalcPrice();
 
    const submitBookingBtn = document.getElementById('submitBookingBtn');
    document.getElementById('bookingForm').addEventListener('submit', function () {
        submitBookingBtn.disabled = true;
        submitBookingBtn.classList.add('is-disabled');
        submitBookingBtn.textContent = 'Mengirim reservasi...';
    });
 
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
            return;
        }
        submitBookingBtn.disabled = false;
        submitBookingBtn.classList.remove('is-disabled');
        submitBookingBtn.textContent = 'Kirim reservasi dan bukti bayar';
    });
</script>
@endpush
