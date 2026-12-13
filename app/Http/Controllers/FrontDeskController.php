<?php
 
namespace App\Http\Controllers;
 
use App\Http\Requests\CheckInReservationRequest;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\StatusLog;
use App\Models\Tent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
 
class FrontDeskController extends Controller
{
    /**
     * Front Desk Kasir: Kedatangan Tamu, Pelunasan Onsite QRIS, Check-In Tenda & Check-Out
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'active');
        $search = $request->query('q');
 
        $query = Reservation::with(['package', 'tent', 'user', 'payments'])
            ->whereIn('status', [
                Reservation::STATUS_DISETUJUI,
                Reservation::STATUS_CHECK_IN,
                Reservation::STATUS_CHECK_OUT,
            ])
            ->orderByRaw("CASE status WHEN 'disetujui' THEN 1 WHEN 'check_in' THEN 2 ELSE 3 END")
            ->orderBy('check_in_date');
 
        if ($status === 'active') {
            $query->whereIn('status', [Reservation::STATUS_DISETUJUI, Reservation::STATUS_CHECK_IN]);
        } elseif (in_array($status, [
            Reservation::STATUS_DISETUJUI,
            Reservation::STATUS_CHECK_IN,
            Reservation::STATUS_CHECK_OUT,
        ], true)) {
            $query->where('status', $status);
        }
 
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhere('ticket_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }
 
        $reservations = $query->get();
        $availableTents = Tent::where('status', Tent::STATUS_KOSONG)
            ->orderBy('tent_number')
            ->get();
 
        $summary = [
            'ready_checkin' => Reservation::where('status', Reservation::STATUS_DISETUJUI)->count(),
            'checked_in' => Reservation::where('status', Reservation::STATUS_CHECK_IN)->count(),
            'unpaid_balance' => Reservation::whereIn('status', [Reservation::STATUS_DISETUJUI, Reservation::STATUS_CHECK_IN])
                ->where('remaining_balance', '>', 0)
                ->count(),
            'empty_tents' => $availableTents->count(),
        ];
 
        return view('frontdesk.index', compact('reservations', 'availableTents', 'status', 'search', 'summary'));
    }
 
    /**
     * Pelunasan Sisa Tagihan 50% di Lokasi (Front Desk: QRIS / Tunai Cash / Transfer Bank)
     */
    public function settle(Request $request, Reservation $reservation): RedirectResponse
    {
        if (! in_array($reservation->status, [Reservation::STATUS_DISETUJUI, Reservation::STATUS_CHECK_IN], true)) {
            return back()->with('error', 'Pelunasan onsite hanya berlaku untuk pesanan berstatus Disetujui atau Check-In.');
        }
 
        if ($reservation->remaining_balance <= 0) {
            return back()->with('warning', 'Reservasi ini sudah lunas 100%.');
        }
 
        $validated = $request->validate([
            'payment_method' => ['nullable', Rule::in([
                Payment::METHOD_QRIS,
                Payment::METHOD_CASH,
                Payment::METHOD_TRANSFER,
            ])],
        ], [
            'payment_method.in' => 'Metode pelunasan harus QRIS, Tunai (Cash), atau Transfer Bank.',
        ]);
 
        $method = $validated['payment_method'] ?? Payment::METHOD_QRIS;
        $remaining = $reservation->remaining_balance;
 
        $payment = DB::transaction(function () use ($request, $reservation, $remaining, $method) {
            $payment = Payment::create([
                'reservation_id' => $reservation->id,
                'payment_type' => Payment::TYPE_PELUNASAN_ONSITE,
                'payment_method' => $method,
                'amount' => $remaining,
                'proof_image' => null,
                'status' => Payment::STATUS_VERIFIED,
                'verified_by' => $request->user()->id,
                'paid_at' => now(),
            ]);
 
            $reservation->update([
                'amount_paid' => $reservation->total_price,
                'remaining_balance' => 0,
            ]);
 
            StatusLog::record(
                $reservation,
                $reservation->status,
                'lunas',
                $request->user()->id,
                'Pelunasan sisa tagihan onsite via ' . $payment->methodLabel()
            );
 
            return $payment;
        });
 
        return back()->with(
            'success',
            'Pelunasan via ' . $payment->methodLabel() . ' sebesar ' . Reservation::formatRupiah($remaining) . " untuk {$reservation->booking_code} berhasil dicatat. Status kini LUNAS 100%, tamu siap Check-In."
        );
    }
 
    /**
     * Proses Check-In Tamu (WAJIB LUNAS 100%!)
     * - Camping Ground: wajib pilih nomor lahan tenda kosong (status tenda menjadi penuh)
     * - Outbound & Gathering: kunjungan rombongan harian (tanpa tenda, tent_id selalu null)
     */
    public function checkIn(CheckInReservationRequest $request, Reservation $reservation): RedirectResponse
    {
        if ($reservation->status !== Reservation::STATUS_DISETUJUI) {
            return back()->with('error', 'Hanya tamu berstatus Disetujui yang dapat melakukan Check-In.');
        }
 
        if (! $reservation->isPaidOff()) {
            return back()->with(
                'error',
                'Check-In ditolak! Tamu masih memiliki sisa tagihan sebesar ' . Reservation::formatRupiah($reservation->remaining_balance) . '. Selesaikan pelunasan QRIS terlebih dahulu sebelum Check-In.'
            );
        }
 
        $isOutbound = $reservation->package->isOutbound();
        $tent = null;
 
        if (! $isOutbound) {
            $tentId = $request->validated('tent_id');
            $tent = Tent::findOrFail($tentId);
            if ($tent->status !== Tent::STATUS_KOSONG) {
                return back()->with('error', "Lahan tenda {$tent->tent_number} sedang tidak kosong ({$tent->statusLabel()}). Pilih lahan tenda lain.");
            }
        }
 
        DB::transaction(function () use ($request, $reservation, $tent) {
            if ($tent) {
                $tent->update(['status' => Tent::STATUS_PENUH]);
            }
 
            $reservation->update([
                'tent_id' => $tent?->id,
                'status' => Reservation::STATUS_CHECK_IN,
            ]);
 
            StatusLog::record(
                $reservation,
                Reservation::STATUS_DISETUJUI,
                Reservation::STATUS_CHECK_IN,
                $request->user()->id,
                $tent ? "Tamu check-in di Lahan Tenda {$tent->tent_number}" : 'Rombongan outbound check-in di kawasan wisata'
            );
        });
 
        if ($isOutbound) {
            return back()->with('success', "Rombongan {$reservation->customer_name} ({$reservation->booking_code}) berhasil Check-In di kawasan wisata (tanpa lahan tenda).");
        }
 
        return back()->with('success', "Tamu {$reservation->customer_name} ({$reservation->booking_code}) berhasil Check-In di Lahan Tenda {$tent->tent_number}.");
    }
 
    /**
     * Proses Check-Out Tamu (WAJIB LUNAS 100%!)
     */
    public function checkOut(Request $request, Reservation $reservation): RedirectResponse
    {
        if ($reservation->status !== Reservation::STATUS_CHECK_IN) {
            return back()->with('error', 'Hanya tamu berstatus Check-In yang dapat melakukan Check-Out.');
        }
 
        if (! $reservation->isPaidOff()) {
            return back()->with(
                'error',
                'Check-Out ditolak! Tamu masih memiliki sisa tagihan sebesar ' . Reservation::formatRupiah($reservation->remaining_balance) . '. Selesaikan pelunasan QRIS terlebih dahulu.'
            );
        }
 
        $hadTent = (bool) $reservation->tent;
 
        DB::transaction(function () use ($request, $reservation) {
            if ($reservation->tent) {
                $reservation->tent->update(['status' => Tent::STATUS_KOSONG]);
            }
 
            $reservation->update([
                'status' => Reservation::STATUS_CHECK_OUT,
            ]);
 
            StatusLog::record(
                $reservation,
                Reservation::STATUS_CHECK_IN,
                Reservation::STATUS_CHECK_OUT,
                $request->user()->id,
                'Tamu check-out selesai'
            );
        });
 
        $msg = $hadTent
            ? "Check-Out {$reservation->customer_name} ({$reservation->booking_code}) selesai! Lahan tenda telah dikembalikan ke status Kosong."
            : "Check-Out rombongan {$reservation->customer_name} ({$reservation->booking_code}) selesai.";
 
        return back()->with('success', $msg);
    }
 
    /**
     * Monitoring Khusus Pesanan Outbound & Gathering (Admin & Kasir)
     */
    public function outbound(Request $request): View
    {
        $status = $request->query('status', 'all');
 
        $query = Reservation::with(['package', 'user', 'latestPayment'])
            ->whereHas('package', fn ($q) => $q->where('category', Package::CATEGORY_OUTBOUND))
            ->orderBy('check_in_date');
 
        if (in_array($status, [
            Reservation::STATUS_MENUNGGU_VERIFIKASI,
            Reservation::STATUS_DISETUJUI,
            Reservation::STATUS_DITOLAK,
            Reservation::STATUS_CHECK_IN,
            Reservation::STATUS_CHECK_OUT,
        ], true)) {
            $query->where('status', $status);
        }
 
        $reservations = $query->get();
 
        $stats = [
            'total_groups' => Reservation::whereHas('package', fn ($q) => $q->where('category', Package::CATEGORY_OUTBOUND))->count(),
            'total_participants' => Reservation::whereHas('package', fn ($q) => $q->where('category', Package::CATEGORY_OUTBOUND))
                ->whereIn('status', [Reservation::STATUS_DISETUJUI, Reservation::STATUS_CHECK_IN])
                ->sum('guest_count'),
            'unpaid_dp' => Reservation::whereHas('package', fn ($q) => $q->where('category', Package::CATEGORY_OUTBOUND))
                ->whereIn('status', [Reservation::STATUS_DISETUJUI, Reservation::STATUS_CHECK_IN])
                ->where('remaining_balance', '>', 0)
                ->count(),
        ];
 
        return view('frontdesk.outbound', compact('reservations', 'status', 'stats'));
    }
}
