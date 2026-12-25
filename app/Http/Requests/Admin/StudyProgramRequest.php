<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $studyProgramId = $this->route('studyProgram')?->id;

        return [
            'name' => ['required', 'string', 'max:150', Rule::unique('study_programs', 'name')->ignore($studyProgramId)],
            'degree' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'name.max' => 'Nama program studi maksimal :max karakter.',
            'name.unique' => 'Nama program studi sudah digunakan.',
            'degree.required' => 'Jenjang wajib diisi.',
            'degree.max' => 'Jenjang maksimal :max karakter.',
            'description.max' => 'Deskripsi maksimal :max karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama program studi',
            'degree' => 'jenjang',
            'description' => 'deskripsi',
        ];
    }
}
