<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreComplaintRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isPelapor() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    /**
     * Custom validation messages in Indonesian.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori aduan wajib dipilih.',
            'category_id.exists' => 'Kategori aduan yang dipilih tidak valid.',
            'title.required' => 'Judul pengaduan wajib diisi.',
            'title.max' => 'Judul pengaduan maksimal 255 karakter.',
            'location.required' => 'Lokasi kejadian wajib diisi.',
            'location.max' => 'Lokasi kejadian maksimal 255 karakter.',
            'description.required' => 'Deskripsi detail pengaduan wajib diisi.',
            'description.min' => 'Deskripsi pengaduan minimal 10 karakter agar petugas dapat memahami kendala dengan jelas.',
            'attachment.file' => 'Lampiran harus berupa berkas yang valid.',
            'attachment.mimes' => 'Format foto lampiran hanya mendukung JPG, JPEG, atau PNG.',
            'attachment.max' => 'Ukuran foto lampiran maksimal 2 MB.',
        ];
    }
}
