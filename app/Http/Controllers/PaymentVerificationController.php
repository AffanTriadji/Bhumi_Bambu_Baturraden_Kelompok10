<?php
 
namespace App\Http\Controllers;
 
use App\Http\Requests\RejectPaymentRequest;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\StatusLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
 
class PaymentVerificationController extends Controller
{
    /**
     * Antrean Verifikasi Pembayaran (Admin)
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', Reservation::STATUS_MENUNGGU_VERIFIKASI);
        $search = $request->query('q');
 
        $query = Reservation::with(['user', 'package', 'latestPayment', 'payments.verifier'])
            ->latest();
 
        if (in_array($status, [
            Reservation::STATUS_MENUNGGU_VERIFIKASI,
            Reservation::STATUS_DISETUJUI,
            Reservation::STATUS_DITOLAK,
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
 
        $counts = [
            'pending' => Reservation::where('status', Reservation::STATUS_MENUNGGU_VERIFIKASI)->count(),
            'approved' => Reservation::whereIn('status', [Reservation::STATUS_DISETUJUI, Reservation::STATUS_CHECK_IN, Reservation::STATUS_CHECK_OUT])->count(),
            'rejected' => Reservation::where('status', Reservation::STATUS_DITOLAK)->count(),
        ];
 
        return view('verifications.index', compact('reservations', 'status', 'search', 'counts'));
    }
 
    /**
     * Approve Pembayaran & Terbitkan Kode Tiket Otomatis
     */
    public function approve(Request $request, Reservation $reservation): RedirectResponse
    {
        if ($reservation->status !== Reservation::STATUS_MENUNGGU_VERIFIKASI) {
            return back()->with('warning', 'Reservasi ini tidak dalam status Menunggu Verifikasi.');
        }
 
        $pendingPayment = $reservation->payments()
            ->where('status', Payment::STATUS_PENDING)
            ->first();
 
        if (! $pendingPayment) {
            return back()->with('error', 'Data pembayaran pending tidak ditemukan untuk reservasi ini.');
        }
 
        DB::transaction(function () use ($request, $reservation, $pendingPayment) {
            $pendingPayment->update([
                'status' => Payment::STATUS_VERIFIED,
                'verified_by' => $request->user()->id,
            ]);
 
            $verifiedSum = (int) $reservation->payments()
                ->where('status', Payment::STATUS_VERIFIED)
                ->sum('amount');
 
            $remaining = max(0, $reservation->total_price - $verifiedSum);
 
            $reservation->update([
                'ticket_code' => $reservation->ticket_code ?: Reservation::generateTicketCode(),
                'amount_paid' => $verifiedSum,
                'remaining_balance' => $remaining,
                'status' => Reservation::STATUS_DISETUJUI,
                'rejection_reason' => null,
            ]);
 
            StatusLog::record(
                $reservation,
                Reservation::STATUS_MENUNGGU_VERIFIKASI,
                Reservation::STATUS_DISETUJUI,
                $request->user()->id,
                'Pembayaran diverifikasi dan kode tiket diterbitkan'
            );
        });
 
        $reservation->refresh();
 
        return back()->with(
            'success',
            "Pembayaran {$reservation->booking_code} disetujui! Kode Tiket {$reservation->ticket_code} telah diterbitkan otomatis ke akun pengunjung."
        );
    }
 
    /**
     * Reject Pembayaran dengan Alasan Penolakan
     */
    public function reject(RejectPaymentRequest $request, Reservation $reservation): RedirectResponse
    {
        if ($reservation->status !== Reservation::STATUS_MENUNGGU_VERIFIKASI) {
            return back()->with('warning', 'Reservasi ini tidak dalam status Menunggu Verifikasi.');
        }
 
        $reason = $request->validated('rejection_reason');
 
        DB::transaction(function () use ($request, $reservation, $reason) {
            $reservation->payments()
                ->where('status', Payment::STATUS_PENDING)
                ->update([
                    'status' => Payment::STATUS_REJECTED,
                    'verified_by' => $request->user()->id,
                ]);
 
            $reservation->update([
                'status' => Reservation::STATUS_DITOLAK,
                'rejection_reason' => $reason,
            ]);
 
            StatusLog::record(
                $reservation,
                Reservation::STATUS_MENUNGGU_VERIFIKASI,
                Reservation::STATUS_DITOLAK,
                $request->user()->id,
                'Pembayaran ditolak: ' . $reason
            );
        });
 
        return back()->with(
            'warning',
            "Pembayaran {$reservation->booking_code} ditolak. Catatan penolakan telah dikirim ke akun pengunjung untuk pengajuan ulang."
        );
    }
 
    /**
     * Hapus Reservasi Berstatus Ditolak (Admin - melengkapi CRUD Verifikasi)
     */
    public function destroy(Reservation $reservation): RedirectResponse
    {
        if ($reservation->status !== Reservation::STATUS_DITOLAK) {
            return back()->with('error', 'Hanya data reservasi berstatus Ditolak yang dapat dihapus oleh Admin.');
        }
 
        $code = $reservation->booking_code;
        $reservation->delete();
 
        return back()->with('success', "Data reservasi ditolak ({$code}) berhasil dihapus dari antrean.");
    }
}
