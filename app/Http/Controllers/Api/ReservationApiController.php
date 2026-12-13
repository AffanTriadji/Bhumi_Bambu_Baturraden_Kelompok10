<?php
 
namespace App\Http\Controllers\Api;
 
use App\Http\Controllers\Controller;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
 
class ReservationApiController extends Controller
{
    /**
     * GET /api/v1/reservations (khusus visitor: daftar reservasi miliknya sendiri)
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $reservations = Reservation::with(['package', 'tent'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();
 
        return ReservationResource::collection($reservations);
    }
 
    /**
     * GET /api/v1/reservations/{reservation} (proteksi kepemilikan / anti-IDOR)
     */
    public function show(Request $request, Reservation $reservation): ReservationResource|JsonResponse
    {
        if ($reservation->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Akses ditolak. Reservasi ini bukan milik akun Anda.',
            ], 403);
        }
 
        $reservation->load(['package', 'tent']);
 
        return new ReservationResource($reservation);
    }
}
