<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'delivery_type' => 'required|in:delivery,pickup',
            'first_name' => 'exclude_if:delivery_type,pickup|required|string|max:100',
            'last_name' => 'exclude_if:delivery_type,pickup|nullable|string|max:100',
            'shipping_address' => 'exclude_if:delivery_type,pickup|required|string|min:10',
            'city' => 'exclude_if:delivery_type,pickup|required|string|max:100',
            'postal_code' => 'exclude_if:delivery_type,pickup|required|digits:5',
            'phone' => ['exclude_if:delivery_type,pickup', 'required', 'string', 'regex:/^\+?[0-9][0-9 \-]{7,18}$/'],
            'notes' => 'nullable|string|max:500'
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'Nama depan penerima wajib diisi.',
            'shipping_address.required' => 'Alamat lengkap wajib diisi.',
            'shipping_address.min' => 'Alamat terlalu pendek. Tulis nama jalan dan nomor rumah.',
            'city.required' => 'Kota / kabupaten wajib diisi.',
            'postal_code.required' => 'Kode pos wajib diisi.',
            'postal_code.digits' => 'Kode pos harus 5 angka.',
            'phone.required' => 'Nomor telepon penerima wajib diisi.',
            'phone.regex' => 'Nomor telepon tidak valid. Contoh: 081234567890.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
        ];
    }

    // null = ambil di toko
    public function fullShippingAddress(): ?string
    {
        if ($this->delivery_type === 'pickup') {
            return null;
        }

        $name = trim("{$this->first_name} {$this->last_name}");

        return "{$name} ({$this->phone}), {$this->shipping_address}, {$this->city} {$this->postal_code}";
    }
}
