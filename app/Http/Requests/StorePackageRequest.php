<?php
 
namespace App\Http\Requests;
 
use App\Models\Package;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
 
class StorePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isRole('admin', 'management');
    }
 
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in([Package::CATEGORY_CAMPING, Package::CATEGORY_OUTBOUND])],
            'description' => ['required', 'string'],
            'facilities_text' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:10000'],
            'duration' => ['required', 'string', 'max:100'],
            'min_capacity' => ['required', 'integer', 'min:1'],
            'max_capacity' => ['required', 'integer', 'gte:min_capacity'],
            'check_in_time' => ['required', 'string', 'max:30'],
            'check_out_time' => ['required', 'string', 'max:30'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
 
    public function messages(): array
    {
        return [
            'name.required' => 'Nama paket wajib diisi.',
            'category.required' => 'Kategori paket wajib dipilih.',
            'price.required' => 'Harga paket wajib diisi.',
            'price.integer' => 'Harga paket harus berupa angka bulat (Rupiah).',
            'max_capacity.gte' => 'Kapasitas maksimal harus lebih besar atau sama dengan kapasitas minimal.',
            'image_file.image' => 'File gambar harus berupa JPG, PNG, atau WEBP.',
        ];
    }
}
