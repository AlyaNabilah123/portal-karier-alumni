<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobVacancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'company' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(['Penuh Waktu', 'Magang', 'Paruh Waktu', 'Kontrak'])],
            'description' => ['required', 'string', 'max:5000'],
            'apply_url' => ['nullable', 'url', 'max:255'],
            'deadline' => ['nullable', 'date'],
            'is_published' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Posisi lowongan wajib diisi.',
            'title.max' => 'Posisi lowongan maksimal :max karakter.',
            'company.required' => 'Nama perusahaan wajib diisi.',
            'company.max' => 'Nama perusahaan maksimal :max karakter.',
            'location.required' => 'Lokasi kerja wajib diisi.',
            'location.max' => 'Lokasi kerja maksimal :max karakter.',
            'type.required' => 'Jenis pekerjaan wajib dipilih.',
            'type.in' => 'Jenis pekerjaan tidak valid.',
            'description.required' => 'Deskripsi dan kualifikasi wajib diisi.',
            'description.max' => 'Deskripsi dan kualifikasi maksimal :max karakter.',
            'apply_url.url' => 'Tautan lamar harus berupa URL yang valid.',
            'apply_url.max' => 'Tautan lamar maksimal :max karakter.',
            'deadline.date' => 'Batas lamaran harus berupa tanggal yang valid.',
            'is_published.required' => 'Status publikasi wajib dipilih.',
            'is_published.boolean' => 'Status publikasi tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'posisi lowongan',
            'company' => 'nama perusahaan',
            'location' => 'lokasi kerja',
            'type' => 'jenis pekerjaan',
            'description' => 'deskripsi dan kualifikasi',
            'apply_url' => 'tautan lamar',
            'deadline' => 'batas lamaran',
            'is_published' => 'status publikasi',
        ];
    }
}
