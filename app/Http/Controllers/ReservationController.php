<?php
 
namespace App\Http\Controllers;
 
use App\Http\Requests\ResubmitPaymentRequest;
use App\Http\Requests\StoreReservationRequest;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\StatusLog;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
 
class ReservationController extends Controller
{
    /**
     * Halaman "Reservasi Saya / Riwayat Pesanan" milik Pengunjung login
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $statusFilter = $request->query('status', 'all');
 
        $query = Reservation::with(['package', 'tent', 'latestPayment'])
            ->where('user_id', $user->id)
            ->latest();
 
        if (in_array($statusFilter, [
            Reservation::STATUS_MENUNGGU_VERIFIKASI,
            Reservation::STATUS_DISETUJUI,
            Reservation::STATUS_DITOLAK,
            Reservation::STATUS_CHECK_IN,
            Reservation::STATUS_CHECK_OUT,
        ], true)) {
            $query->where('status', $statusFilter);
        }
 
        $reservations = $query->get();
 
        $stats = [
            'total' => Reservation::where('user_id', $user->id)->count(),
            'pending' => Reservation::where('user_id', $user->id)->where('status', Reservation::STATUS_MENUNGGU_VERIFIKASI)->count(),
            'approved' => Reservation::where('user_id', $user->id)->whereIn('status', [Reservation::STATUS_DISETUJUI, Reservation::STATUS_CHECK_IN])->count(),
            'rejected' => Reservation::where('user_id', $user->id)->where('status', Reservation::STATUS_DITOLAK)->count(),
        ];
 
        return view('reservations.index', compact('reservations', 'stats', 'statusFilter'));
    }
 
    /**
     * Form Pemesanan Paket Baru
     */
    public function create(Request $request): View
    {
        $packages = Package::where('is_active', true)
            ->orderBy('category')
            ->orderBy('price')
            ->get();
 
        $selectedPackageId = (int) $request->query('package', $packages->first()?->id);
        $selectedDate = $request->query('date', now()->addDay()->toDateString());
        $user = $request->user();
 
        return view('reservations.create', compact('packages', 'selectedPackageId', 'selectedDate', 'user'));
    }
 
    /**
     * Simpan Reservasi Baru + Upload Bukti Pembayaran Awal
     */
    public function store(StoreReservationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $package = Package::findOrFail($data['package_id']);
 
        $nights = $package->isOutbound() ? 1 : max(1, (int) ($data['duration_nights'] ?? 1));
        $checkInDate = Carbon::parse($data['check_in_date']);
        $checkOutDate = $package->isOutbound()
            ? $checkInDate->copy()
            : $checkInDate->copy()->addDays($nights);
 
        $totalPrice = $package->calculateTotalPrice((int) $data['guest_count'], $nights);
        $paymentAmount = $data['payment_scheme'] === Reservation::SCHEME_LUNAS_100
            ? $totalPrice
            : (int) ceil($totalPrice / 2);
 
        $paymentType = $data['payment_scheme'] === Reservation::SCHEME_LUNAS_100
            ? Payment::TYPE_PELUNASAN_ONLINE
            : Payment::TYPE_DP;
 
        $proofPath = $request->file('proof_image')->store('proofs', 'public');
 
        $reservation = DB::transaction(function () use ($request, $data, $package, $nights, $checkOutDate, $totalPrice, $paymentAmount, $paymentType, $proofPath) {
            $reservation = Reservation::create([
                'booking_code' => Reservation::generateBookingCode(),
                'ticket_code' => null,
                'user_id' => $request->user()->id,
                'package_id' => $package->id,
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'check_in_date' => $data['check_in_date'],
                'duration_nights' => $nights,
                'check_out_date' => $checkOutDate->toDateString(),
                'guest_count' => (int) $data['guest_count'],
                'total_price' => $totalPrice,
                'payment_scheme' => $data['payment_scheme'],
                'amount_paid' => 0,
                'remaining_balance' => $totalPrice,
                'status' => Reservation::STATUS_MENUNGGU_VERIFIKASI,
                'notes' => $data['notes'] ?? null,
            ]);
 
            Payment::create([
                'reservation_id' => $reservation->id,
                'payment_type' => $paymentType,
                'payment_method' => $data['payment_method'],
                'amount' => $paymentAmount,
                'proof_image' => $proofPath,
                'status' => Payment::STATUS_PENDING,
                'paid_at' => now(),
            ]);
 
            StatusLog::record(
                $reservation,
                null,
                Reservation::STATUS_MENUNGGU_VERIFIKASI,
                $request->user()->id,
                'Pengajuan reservasi baru (' . $reservation->schemeLabel() . ')'
            );
 
            return $reservation;
        });
 
        return redirect()->route('visitor.reservations.show', $reservation)
            ->with('success', "Reservasi {$reservation->booking_code} berhasil dikirim! Admin sedang memverifikasi bukti pembayaran Anda.");
    }
 
    /**
     * Detail Reservasi Pengunjung
     */
    public function show(Request $request, Reservation $reservation): View
    {
        abort_if($reservation->user_id !== $request->user()->id, 403);
 
        $reservation->load(['package', 'tent', 'payments.verifier', 'statusLogs.user']);
 
        return view('reservations.show', compact('reservation'));
    }
 
    /**
     * UC-04 Publik: Cek Status Reservasi dengan Kode Booking & Nomor WhatsApp (tanpa login)
     */
    public function checkStatus(Request $request): View
    {
        $bookingCode = strtoupper(trim((string) $request->query('booking_code', '')));
        $phone = trim((string) $request->query('phone', ''));
        $searched = $request->hasAny(['booking_code', 'phone']) && ($bookingCode !== '' || $phone !== '');
        $reservation = null;
        $notFound = false;
 
        if ($searched) {
            $request->validate([
                'booking_code' => ['required', 'string', 'max:30'],
                'phone' => ['required', 'string', 'min:8', 'max:25'],
            ], [
                'booking_code.required' => 'Kode booking wajib diisi.',
                'phone.required' => 'Nomor WhatsApp wajib diisi.',
            ]);
 
            $normalizedInputPhone = preg_replace('/\D+/', '', $phone);
 
            $candidate = Reservation::with(['package', 'tent', 'statusLogs'])
                ->where('booking_code', $bookingCode)
                ->first();
 
            if ($candidate && preg_replace('/\D+/', '', $candidate->customer_phone) === $normalizedInputPhone) {
                $reservation = $candidate;
            } else {
                $notFound = true;
            }
        }
 
        return view('reservations.check', compact('bookingCode', 'phone', 'searched', 'reservation', 'notFound'));
    }
 
    /**
     * Tampilan E-Tiket / Voucher Digital Permanen
     */
    public function eticket(Request $request, Reservation $reservation): View|RedirectResponse
    {
        abort_if($reservation->user_id !== $request->user()->id, 403);
 
        if (! $reservation->ticket_code || ! in_array($reservation->status, [
            Reservation::STATUS_DISETUJUI,
            Reservation::STATUS_CHECK_IN,
            Reservation::STATUS_CHECK_OUT,
        ], true)) {
            return redirect()->route('visitor.reservations.show', $reservation)
                ->with('warning', 'E-Tiket belum tersedia. Menunggu verifikasi pembayaran disetujui oleh Admin.');
        }
 
        $reservation->load(['package', 'tent', 'payments']);
 
        return view('reservations.eticket', compact('reservation'));
    }
 
    /**
     * Form Ajukan Ulang Bukti Pembayaran (khusus status ditolak)
     */
    public function edit(Request $request, Reservation $reservation): View|RedirectResponse
    {
        abort_if($reservation->user_id !== $request->user()->id, 403);
 
        if ($reservation->status !== Reservation::STATUS_DITOLAK) {
            return redirect()->route('visitor.reservations.show', $reservation)
                ->with('warning', 'Hanya pesanan berstatus Ditolak yang dapat diajukan ulang.');
        }
 
        $reservation->load(['package', 'payments']);
 
        return view('reservations.resubmit', compact('reservation'));
    }
 
    /**
     * Proses Pengajuan Ulang Bukti Pembayaran
     */
    public function update(ResubmitPaymentRequest $request, Reservation $reservation): RedirectResponse
    {
        $data = $request->validated();
 
        $paymentAmount = $data['payment_scheme'] === Reservation::SCHEME_LUNAS_100
            ? $reservation->total_price
            : (int) ceil($reservation->total_price / 2);
 
        $paymentType = $data['payment_scheme'] === Reservation::SCHEME_LUNAS_100
            ? Payment::TYPE_PELUNASAN_ONLINE
            : Payment::TYPE_DP;
 
        $proofPath = $request->file('proof_image')->store('proofs', 'public');
 
        DB::transaction(function () use ($reservation, $data, $paymentAmount, $paymentType, $proofPath) {
            $reservation->update([
                'payment_scheme' => $data['payment_scheme'],
                'status' => Reservation::STATUS_MENUNGGU_VERIFIKASI,
                'rejection_reason' => null,
                'notes' => $data['notes'] ?? $reservation->notes,
            ]);
 
            Payment::create([
                'reservation_id' => $reservation->id,
                'payment_type' => $paymentType,
                'payment_method' => $data['payment_method'],
                'amount' => $paymentAmount,
                'proof_image' => $proofPath,
                'status' => Payment::STATUS_PENDING,
                'paid_at' => now(),
            ]);
 
            StatusLog::record(
                $reservation,
                Reservation::STATUS_DITOLAK,
                Reservation::STATUS_MENUNGGU_VERIFIKASI,
                auth()->id(),
                'Pengajuan ulang bukti pembayaran'
            );
        });
 
        return redirect()->route('visitor.reservations.show', $reservation)
            ->with('success', 'Bukti pembayaran baru berhasil dikirim ulang! Menunggu verifikasi ulang dari Admin.');
    }
 
    /**
     * Batalkan Pesanan (hanya jika belum diverifikasi atau ditolak)
     */
    public function destroy(Request $request, Reservation $reservation): RedirectResponse
    {
        abort_if($reservation->user_id !== $request->user()->id, 403);
 
        if (! in_array($reservation->status, [
            Reservation::STATUS_MENUNGGU_VERIFIKASI,
            Reservation::STATUS_DITOLAK,
        ], true)) {
            return redirect()->route('visitor.reservations.index')
                ->with('error', 'Pesanan yang sudah disetujui atau sedang berlangsung tidak dapat dibatalkan.');
        }
 
        $code = $reservation->booking_code;
        $reservation->delete();
 
        return redirect()->route('visitor.reservations.index')
            ->with('success', "Reservasi {$code} telah berhasil dibatalkan.");
    }
}
