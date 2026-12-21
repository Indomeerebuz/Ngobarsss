<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiswaUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nis' => ['required', 'numeric', 'digits_between:4,20', 'unique:siswa,nis,' . $this->route('siswa')->id],
            'nama' => ['required', 'string', 'max:255'],
            'rombel' => ['required', 'string', 'max:100'],
            'rayon' => ['required', 'string', 'max:100'],
            'no_telp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
        ];
    }
}
