<?php

namespace App\Http\Requests;

use App\Models\Tent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isRole('operasional');
    }

    public function rules(): array
    {
        return [
            'tent_number' => ['required', 'string', 'max:20', 'unique:tents,tent_number'],
            'name' => ['required', 'string', 'max:120'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'status' => ['required', Rule::in([
                Tent::STATUS_KOSONG,
                Tent::STATUS_PENUH,
                Tent::STATUS_MAINTENANCE
            ])],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'tent_number.required' => 'Nomor tenda wajib diisi (contoh: T-13).',
            'tent_number.unique' => 'Nomor tenda ini sudah terdaftar.',
            'name.required' => 'Nama/zona tenda wajib diisi.',
        ];
    }
}
    