<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sambutan' => ['required', 'string', 'max:10000'],
            'visi' => ['required', 'string', 'max:5000'],
            'misi' => ['required', 'string', 'max:10000'],
        ];
    }

    public function messages(): array
    {
        return [
            'sambutan.required' => 'Sambutan wajib diisi.',
            'sambutan.max' => 'Sambutan maksimal :max karakter.',
            'visi.required' => 'Visi wajib diisi.',
            'visi.max' => 'Visi maksimal :max karakter.',
            'misi.required' => 'Misi wajib diisi.',
            'misi.max' => 'Misi maksimal :max karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'sambutan' => 'sambutan',
            'visi' => 'visi',
            'misi' => 'misi',
        ];
    }
}
