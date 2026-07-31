<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NilaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'mata_kuliah' => 'required|string',
            'tugas' => 'nullable|numeric',
            'uts' => 'nullable|numeric',
            'uas' => 'nullable|numeric',
            'nilai_akhir' => 'nullable|numeric',
            'grade' => 'nullable|string|max:2',
        ];
    }
}