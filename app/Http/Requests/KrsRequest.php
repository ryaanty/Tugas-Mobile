<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KrsRequest extends FormRequest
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
            'sks' => 'required|integer',
            'semester' => 'required|string',
            'tahun_ajaran' => 'required|string',
        ];
    }
}