
@extends('layouts.dashboard')

@section('title', 'Okupansi Tenda')
@section('page_title', 'Okupansi Tenda')
@section('page_subtitle', 'Pemantauan dan pengelolaan 10 unit lahan tenda Bhumi Bambu')

@section('header_actions')
    <a href="{{ route('operasional.tents.create') }}" class="btn btn-primary btn-sm">
        + Tambah Tenda
    </a>
@endsection

@push('styles')
<style>
    .tent-dashboard {
        display: grid;
        gap: 22px;
    }

    .tent-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .tent-stat {
        background: white;
        border: 1px solid #e5e9e4;
        border-radius: 13px;
        padding: 20px;
    }

    .tent-stat-label {
        font-size: 13px;
        color: #68756b;
        margin-bottom: 9px;
    }

    .tent-stat-value {
        font-size: 30px;
        font-weight: 750;
        color: #244d35;
    }

    .tent-stat-note {
        font-size: 12px;
        color: #849087;
        margin-top: 5px;
    }

    .tent-panel {
        background: white;
        border: 1px solid #e5e9e4;
        border-radius: 14px;
        padding: 21px;
        min-width: 0;
    }

    .tent-panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .tent-panel-heading h2 {
        font-size: 18px;
        font-weight: 700;
        color: #244d35;
    }

    .tent-panel-heading p {
        font-size: 13px;
        color: #778078;
        margin-top: 4px;
    }

    .tent-alert {
        background: #fff7e5;
        border: 1px solid #f0d69b;
        color: #805b16;
        border-radius: 9px;
        padding: 13px 16px;
        margin-bottom: 15px;
        font-size: 13px;
    }

    .tent-schedule {
        display: grid;
        grid-template-columns: repeat(7, minmax(110px, 1fr));
        gap: 10px;
        overflow-x: auto;
        padding-bottom: 8px;
    }

    .schedule-item {
        display: block;
        text-decoration: none;
        color: #344a39;
        background: #f6f8f5;
        border: 1px solid #e2e9df;
        border-radius: 10px;
        padding: 13px;
        min-width: 110px;
    }

    .schedule-item.active {
        border: 2px solid #34734a;
        background: #edf6ef;
    }

    .schedule-item strong {
        display: block;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .schedule-item span {
        display: block;
        font-size: 12px;
        color: #647368;
        margin-top: 4px;
    }

    .tent-table-wrap {
        overflow-x: auto;
    }

    .tent-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        min-width: 650px;
    }

    .tent-table th,
    .tent-table td {
        text-align: left;
        padding: 12px;
        border-bottom: 1px solid #edf0ec;
        vertical-align: middle;
    }

    .tent-table th {
        background: #f7f9f6;
        color: #536456;
        font-weight: 650;
    }

    .tent-table td {
        color: #354438;
    }

    .tent-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 18px;
    }

    .tent-filter a {
        text-decoration: none;
        padding: 9px 15px;
        border: 1px solid #dfe6de;
        border-radius: 30px;
        color: #526052;
        font-size: 13px;
        background: white;
    }

    .tent-filter a.active {
        color: white;
        background: #28613e;
        border-color: #28613e;
    }

    .tent-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .tent-card {
        border: 1px solid #e1e8df;
        border-radius: 13px;
        padding: 18px;
        background: white;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .tent-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
    }

    .tent-number {
        font-size: 12px;
        color: #778379;
        margin-bottom: 5px;
    }

    .tent-name {
        font-size: 17px;
        font-weight: 700;
        color: #294d35;
    }

    .tent-capacity {
        font-size: 12px;
        color: #7b867d;
        margin-top: 5px;
    }

    .tent-badge {
        display: inline-block;
        border: 1px solid;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .tent-empty {
        background: #e9f7ed;
        color: #207044;
        border-color: #b9e2c5;
    }

    .tent-full {
        background: #eaf2ff;
        color: #285b9a;
        border-color: #c7dafa;
    }

    .tent-maintenance {
        background: #fff0ed;
        color: #a33e32;
        border-color: #f0c9c1;
    }

    .tent-notes {
        background: #f7f8f6;
        padding: 10px;
        border-radius: 8px;
        color: #647064;
        font-size: 12px;
    }

    .tent-actions {
        border-top: 1px solid #edf0ec;
        padding-top: 13px;
        display: grid;
        gap: 9px;
    }

    .tent-actions form {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .tent-actions select {
        min-width: 0;
        flex: 1;
        padding: 8px;
        border: 1px solid #dce3da;
        border-radius: 7px;
        background: white;
    }

    .tent-action-links {
        display: flex;
        gap: 15px;
        font-size: 12px;
        align-items: center;
    }

    .tent-action-links a {
        color: #28613e;
        text-decoration: none;
        font-weight: 650;
    }

    .tent-action-links button {
        color: #b23e35;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 12px;
        font-weight: 650;
    }

    .tent-empty-state {
        padding: 35px 15px;
        text-align: center;
        color: #829084;
        background: #fafbf9;
        border-radius: 10px;
        grid-column: 1 / -1;
    }

    @media(max-width: 1000px) {
        .tent-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .tent-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .tent-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .tent-stat {
            padding: 14px;
        }

        .tent-stat-value {
            font-size: 24px;
        }

        .tent-grid {
            grid-template-columns: 1fr;
        }

        .tent-panel {
            padding: 14px;
        }
    }
</style>
@endpush

@section('content')
<div class="tent-dashboard">

    {{-- RINGKASAN OKUPANSI --}}
    <section class="tent-stats">
        <div class="tent-stat">
            <div class="tent-stat-label">Total Lahan Tenda</div>
            <div class="tent-stat-value">{{ $summary['total'] }}</div>
            <div class="tent-stat-note">Seluruh unit terdaftar</div>
        </div>

        <div class="tent-stat">
            <div class="tent-stat-label">Tenda Kosong</div>
            <div class="tent-stat-value" style="color:#25804b">
                {{ $summary['kosong'] }}
            </div>
            <div class="tent-stat-note">Siap digunakan</div>
        </div>

        <div class="tent-stat">
            <div class="tent-stat-label">Tenda Penuh</div>
            <div class="tent-stat-value" style="color:#3470b2">
                {{ $summary['penuh'] }}
            </div>
            <div class="tent-stat-note">Terisi tamu</div>
        </div>

        <div class="tent-stat">
            <div class="tent-stat-label">Maintenance</div>
            <div class="tent-stat-value" style="color:#bd5145">
                {{ $summary['maintenance'] }}
            </div>
            <div class="tent-stat-note">Dalam perawatan</div>
        </div>
    </section>

    {{-- JADWAL KEDATANGAN --}}
    <section class="tent-panel">
        <div class="tent-panel-heading">
            <div>
                <h2>Jadwal Kedatangan Camping</h2>
                <p>Pantau reservasi camping selama tujuh hari ke depan.</p>
            </div>

            <form method="GET"
                  action="{{ route('operasional.tents.index') }}"
                  class="row-wrap">
                <input type="hidden" name="status" value="{{ $statusFilter }}">

                <input type="date"
                       name="schedule_date"
                       value="{{ $scheduleDate }}"
                       class="form-control form-control-sm">

                <button type="submit" class="btn btn-primary btn-sm">
                    Cari
                </button>
            </form>
        </div>

        @if ($shortageDays->isNotEmpty())
            <div class="tent-alert">
                <strong>Perhatian kapasitas!</strong>
                @foreach ($shortageDays as $day)
                    <div>
                        {{ $day['label'] }}:
                        {{ $day['confirmed_count'] }} reservasi disetujui,
                        sementara tersedia {{ $summary['kosong'] }} tenda kosong.
                    </div>
                @endforeach
            </div>
        @endif

        <div class="tent-schedule">
            @forelse ($dailySchedule as $day)
                <a href="{{ route('operasional.tents.index', [
                    'status' => $statusFilter,
                    'schedule_date' => $day['date']
                ]) }}"
                   class="schedule-item {{ $scheduleDate === $day['date'] ? 'active' : '' }}">

                    <strong>{{ $day['label'] }}</strong>
                    <span>{{ $day['confirmed_count'] }} disetujui</span>
                    <span>{{ $day['pending_count'] }} menunggu</span>
                    <span>{{ $day['total_guests'] }} orang</span>
                </a>
            @empty
                <div class="tent-empty-state">
                    Belum ada jadwal kedatangan untuk tujuh hari ke depan.
                </div>
            @endforelse
        </div>

        <div style="margin-top:20px">
            <h3 class="heading-sm" style="margin-bottom:12px">
                Daftar Kedatangan
            </h3>

            <div class="tent-table-wrap">
                <table class="tent-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kode Booking</th>
                            <th>Nama Tamu</th>
                            <th>Paket</th>
                            <th>Peserta</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($upcomingArrivals as $arrival)
                            <tr>
                                <td>
                                    {{ \Carbon\Carbon::parse($arrival->check_in_date)->translatedFormat('d M Y') }}
                                </td>
                                <td>{{ $arrival->booking_code }}</td>
                                <td>{{ $arrival->customer_name }}</td>
                                <td>{{ $arrival->package?->name ?? '-' }}</td>
                                <td>{{ $arrival->guest_count }} orang</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $arrival->status)) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center;padding:25px">
                                    Tidak ada kedatangan pada tanggal yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- DENAH TENDA --}}
    <section class="tent-panel">
        <div class="tent-panel-heading">
            <div>
                <h2>Denah Visual Lahan Tenda</h2>
                <p>Kelola kondisi dan informasi setiap unit tenda.</p>
            </div>
        </div>

        <div class="tent-filter">
            @foreach ([
                'all' => 'Semua Tenda',
                'kosong' => 'Kosong',
                'penuh' => 'Penuh',
                'maintenance' => 'Maintenance'
            ] as $key => $label)
                <a href="{{ route('operasional.tents.index', [
                    'status' => $key,
                    'schedule_date' => $scheduleDate
                ]) }}"
                   class="{{ $statusFilter === $key ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="tent-grid">
            @forelse ($tents as $tent)
                @php
                    $badgeClass = match ($tent->status) {
                        'kosong' => 'tent-empty',
                        'penuh' => 'tent-full',
                        'maintenance' => 'tent-maintenance',
                        default => ''
                    };
                @endphp

                <article class="tent-card">
                    <div class="tent-card-top">
                        <div>
                            <div class="tent-number">
                                UNIT {{ $tent->tent_number }}
                            </div>

                            <div class="tent-name">
                                {{ $tent->name }}
                            </div>

                            <div class="tent-capacity">
                                Kapasitas {{ $tent->capacity }} orang
                            </div>
                        </div>

                        <span class="tent-badge {{ $badgeClass }}">
                            {{ $tent->statusLabel() }}
                        </span>
                    </div>

                    @if ($tent->activeReservation)
                        <div class="tent-notes">
                            <strong>Sedang ditempati</strong><br>
                            {{ $tent->activeReservation->customer_name ?? 'Tamu aktif' }}
                        </div>
                    @endif

                    @if ($tent->notes)
                        <div class="tent-notes">
                            {{ $tent->notes }}
                        </div>
                    @endif

                    <div class="tent-actions">
                        <form method="POST"
                              action="{{ route('operasional.tents.status', $tent) }}">
                            @csrf
                            @method('PATCH')

                            <select name="status" aria-label="Status tenda">
                                <option value="kosong" @selected($tent->status === 'kosong')>
                                    Kosong
                                </option>
                                <option value="penuh" @selected($tent->status === 'penuh')>
                                    Penuh
                                </option>
                                <option value="maintenance" @selected($tent->status === 'maintenance')>
                                    Maintenance
                                </option>
                            </select>

                            <button type="submit" class="btn btn-primary btn-sm">
                                Simpan
                            </button>
                        </form>

                        <div class="tent-action-links">
                            <a href="{{ route('operasional.tents.edit', $tent) }}">
                                Edit Tenda
                            </a>

                            <form method="POST"
                                  action="{{ route('operasional.tents.destroy', $tent) }}"
                                  onsubmit="return confirm('Apakah kamu yakin ingin menghapus tenda ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="tent-empty-state">
                    Tidak ada data tenda untuk filter ini.
                </div>
            @endforelse
        </div>
    </section>

</div>
@endsection
