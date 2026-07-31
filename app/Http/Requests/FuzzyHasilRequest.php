<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FuzzyHasilRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'persentase_kehadiran' => 'required|numeric|min:0|max:100',
            'rata_rata_nilai' => 'required|numeric|min:0|max:100',
            'kriteria_input' => 'nullable|array',
            'hasil_fuzzy' => 'required|numeric|min:0|max:100',
            'status_kelulusan' => 'required|string|max:255',
            'rekomendasi' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'mahasiswa_id.required' => 'Mahasiswa wajib dipilih.',
            'mahasiswa_id.exists' => 'Mahasiswa tidak ditemukan.',

            'persentase_kehadiran.required' => 'Persentase kehadiran wajib diisi.',
            'persentase_kehadiran.numeric' => 'Harus berupa angka.',

            'rata_rata_nilai.required' => 'Rata-rata nilai wajib diisi.',
            'rata_rata_nilai.numeric' => 'Harus berupa angka.',

            'hasil_fuzzy.required' => 'Hasil fuzzy wajib diisi.',
            'hasil_fuzzy.numeric' => 'Harus berupa angka.',

            'status_kelulusan.required' => 'Status kelulusan wajib diisi.',
        ];
    }
}