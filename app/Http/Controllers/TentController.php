<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTentRequest;
use App\Http\Requests\UpdateTentRequest;
use App\Models\Package;
use App\Models\Reservation;
use App\Models\Tent;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TentController extends Controller
{
    /**
     * Denah Visual & Daftar Okupansi Tenda
     * + Jadwal Kedatangan Camping Read-Only
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status', 'all');
        $scheduleDate = $request->query('schedule_date');

        $query = Tent::with('activeReservation.package')
            ->orderBy('tent_number');

        if (in_array($statusFilter, [
            Tent::STATUS_KOSONG,
            Tent::STATUS_PENUH,
            Tent::STATUS_MAINTENANCE
        ], true)) {
            $query->where('status', $statusFilter);
        }

        $tents = $query->get();

        $summary = [
            'total' => Tent::count(),
            'kosong' => Tent::where('status', Tent::STATUS_KOSONG)->count(),
            'penuh' => Tent::where('status', Tent::STATUS_PENUH)->count(),
            'maintenance' => Tent::where('status', Tent::STATUS_MAINTENANCE)->count(),
        ];

        // Jadwal Kedatangan Camping Ground
        $startRange = now()->startOfDay();
        $endRange = now()->addDays(6)->endOfDay();

        $upcomingQuery = Reservation::query()
            ->select([
                'id',
                'booking_code',
                'package_id',
                'customer_name',
                'customer_phone',
                'check_in_date',
                'duration_nights',
                'check_out_date',
                'guest_count',
                'status',
                'notes',
            ])
            ->with('package:id,name,category,check_in_time')
            ->whereHas('package', fn ($q) =>
                $q->where('category', Package::CATEGORY_CAMPING)
            )
            ->whereIn('status', [
                Reservation::STATUS_DISETUJUI,
                Reservation::STATUS_MENUNGGU_VERIFIKASI,
            ])
            ->orderBy('check_in_date')
            ->orderByRaw(
                "CASE status WHEN 'disetujui' THEN 1 ELSE 2 END"
            );

        if ($scheduleDate) {
            try {
                $parsedDate = Carbon::parse($scheduleDate)->toDateString();
                $upcomingQuery->whereDate('check_in_date', $parsedDate);
                $scheduleDate = $parsedDate;
            } catch (\Throwable) {
                $scheduleDate = null;
                $upcomingQuery->whereBetween('check_in_date', [
                    $startRange->toDateString(),
                    $endRange->toDateString()
                ]);
            }
        } else {
            $upcomingQuery->whereBetween('check_in_date', [
                $startRange->toDateString(),
                $endRange->toDateString()
            ]);
        }

        $upcomingArrivals = $upcomingQuery->get();

        // Ringkasan per tanggal untuk 7 hari ke depan
        $nextSevenDaysRaw = Reservation::query()
            ->select(['check_in_date', 'guest_count', 'status'])
            ->whereHas('package', fn ($q) =>
                $q->where('category', Package::CATEGORY_CAMPING)
            )
            ->whereIn('status', [
                Reservation::STATUS_DISETUJUI,
                Reservation::STATUS_MENUNGGU_VERIFIKASI
            ])
            ->whereBetween('check_in_date', [
                $startRange->toDateString(),
                $endRange->toDateString()
            ])
            ->orderBy('check_in_date')
            ->get();

        $dailySchedule = $nextSevenDaysRaw
            ->groupBy(fn ($item) => $item->check_in_date->toDateString())
            ->map(function ($items, $dateStr) use ($summary) {
                $confirmedCount = $items
                    ->where('status', Reservation::STATUS_DISETUJUI)
                    ->count();

                $pendingCount = $items
                    ->where('status', Reservation::STATUS_MENUNGGU_VERIFIKASI)
                    ->count();

                $guestsTotal = (int) $items->sum('guest_count');
                $carbonDate = Carbon::parse($dateStr);

                return [
                    'date' => $dateStr,
                    'label' => $carbonDate->isToday()
                        ? 'Hari ini'
                        : ($carbonDate->isTomorrow()
                            ? 'Besok'
                            : $carbonDate->translatedFormat('D, d M')),
                    'confirmed_count' => $confirmedCount,
                    'pending_count' => $pendingCount,
                    'total_bookings' => $confirmedCount + $pendingCount,
                    'total_guests' => $guestsTotal,
                    'exceeds_empty' => $confirmedCount > $summary['kosong'],
                ];
            })
            ->values();

        $shortageDays = $dailySchedule
            ->where('exceeds_empty', true)
            ->values();

        return view('tents.index', compact(
            'tents',
            'summary',
            'statusFilter',
            'scheduleDate',
            'upcomingArrivals',
            'dailySchedule',
            'shortageDays'
        ));
    }

    public function create(): View
    {
        return view('tents.create');
    }

    public function store(StoreTentRequest $request): RedirectResponse
    {
        Tent::create($request->validated());

        return redirect()->route('operasional.tents.index')
            ->with('success', 'Unit tenda baru berhasil ditambahkan ke denah okupansi.');
    }

    public function edit(Tent $tent): View
    {
        return view('tents.edit', compact('tent'));
    }

    public function update(
        UpdateTentRequest $request,
        Tent $tent
    ): RedirectResponse {
        $tent->update($request->validated());

        return redirect()->route('operasional.tents.index')
            ->with('success', "Data Tenda {$tent->tent_number} berhasil diperbarui.");
    }

    /**
     * Update Status Tenda Real-Time (Quick Action)
     */
    public function updateStatus(
        Request $request,
        Tent $tent
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    Tent::STATUS_KOSONG,
                    Tent::STATUS_PENUH,
                    Tent::STATUS_MAINTENANCE
                ])
            ],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $tent->update([
            'status' => $validated['status'],
            'notes' => array_key_exists('notes', $validated)
                ? $validated['notes']
                : $tent->notes,
        ]);

        return back()->with(
            'success',
            "Status Tenda {$tent->tent_number} diperbarui menjadi {$tent->statusLabel()}."
        );
    }

    public function destroy(Tent $tent): RedirectResponse
    {
        if ($tent->activeReservation()->exists()) {
            return back()->with(
                'error',
                "Tenda {$tent->tent_number} sedang ditempati tamu Check-In dan tidak dapat dihapus."
            );
        }

        $number = $tent->tent_number;
        $tent->delete();

        return redirect()->route('operasional.tents.index')
            ->with('success', "Tenda {$number} berhasil dihapus.");
    }
}
