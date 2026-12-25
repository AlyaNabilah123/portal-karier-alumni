<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AlumniRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'study_program_id' => ['required', 'integer', 'exists:study_programs,id'],
            'graduation_year' => ['required', 'integer', 'between:1950,'.(now()->year + 1)],
            'occupation' => ['nullable', 'string', 'max:150'],
            'company' => ['nullable', 'string', 'max:150'],
            'photo' => ['nullable', 'url', 'max:255'],
            'is_visible' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap alumni wajib diisi.',
            'name.max' => 'Nama lengkap alumni maksimal :max karakter.',
            'study_program_id.required' => 'Program studi wajib dipilih.',
            'study_program_id.integer' => 'Program studi tidak valid.',
            'study_program_id.exists' => 'Program studi tidak ditemukan.',
            'graduation_year.required' => 'Tahun lulus wajib diisi.',
            'graduation_year.integer' => 'Tahun lulus harus berupa angka.',
            'graduation_year.between' => 'Tahun lulus harus antara :min sampai :max.',
            'occupation.max' => 'Pekerjaan saat ini maksimal :max karakter.',
            'company.max' => 'Instansi atau perusahaan maksimal :max karakter.',
            'photo.url' => 'URL foto harus berupa tautan yang valid.',
            'photo.max' => 'URL foto maksimal :max karakter.',
            'is_visible.required' => 'Visibilitas profil wajib dipilih.',
            'is_visible.boolean' => 'Visibilitas profil tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap alumni',
            'study_program_id' => 'program studi',
            'graduation_year' => 'tahun lulus',
            'occupation' => 'pekerjaan saat ini',
            'company' => 'instansi atau perusahaan',
            'photo' => 'URL foto',
            'is_visible' => 'visibilitas profil',
        ];
    }
}
