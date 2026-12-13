<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TentResource;
use App\Models\Tent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class TentApiController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $tents = Tent::orderBy('tent_number')->get();

        return TentResource::collection($tents);
    }

    public function updateStatus(Request $request, Tent $tent): JsonResponse
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    Tent::STATUS_KOSONG,
                    Tent::STATUS_PENUH,
                    Tent::STATUS_MAINTENANCE,
                ]),
            ],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $tent->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $tent->notes,
        ]);

        return response()->json([
            'message' => "Status Tenda {$tent->tent_number} berhasil diperbarui.",
            'data' => new TentResource($tent->fresh()),
        ], 200);
    }
}
