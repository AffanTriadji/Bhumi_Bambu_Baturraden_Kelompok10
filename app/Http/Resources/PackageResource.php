<?php
 
namespace App\Http\Resources;
 
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
 
class PackageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category' => $this->category,
            'category_label' => $this->categoryLabel(),
            'price' => (int) $this->price,
            'price_unit' => $this->priceUnitLabel(),
            'duration' => $this->duration,
            'min_capacity' => (int) $this->min_capacity,
            'max_capacity' => (int) $this->max_capacity,
            'check_in_time' => $this->check_in_time,
            'check_out_time' => $this->check_out_time,
            'facilities' => $this->facilities ?? [],
            'is_active' => (bool) $this->is_active,
        ];
    }
}
