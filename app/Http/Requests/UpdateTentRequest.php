<?php

namespace App\Http\Requests;

use App\Models\Tent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isRole('operasional');
    }

    public function rules(): array
    {
        $tentId = $this->route('tent')?->id;

        return [
            'tent_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('tents', 'tent_number')->ignore($tentId)
            ],
            'name' => ['required', 'string', 'max:120'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'status' => [
                'required',
                Rule::in([
                    Tent::STATUS_KOSONG,
                    Tent::STATUS_PENUH,
                    Tent::STATUS_MAINTENANCE
                ])
            ],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
