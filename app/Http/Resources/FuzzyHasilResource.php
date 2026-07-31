<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FuzzyHasilResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mahasiswa_id' => $this->mahasiswa_id,
            'persentase_kehadiran' => $this->persentase_kehadiran,
            'rata_rata_nilai' => $this->rata_rata_nilai,
            'kriteria_input' => $this->kriteria_input,
            'hasil_fuzzy' => $this->hasil_fuzzy,
            'status_kelulusan' => $this->status_kelulusan,
            'rekomendasi' => $this->rekomendasi,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}