<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tent_number' => $this->tent_number,
            'name' => $this->name,
            'capacity' => (int) $this->capacity,
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'notes' => $this->notes,
        ];
    }
}