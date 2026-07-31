<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NilaiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mahasiswa_id' => $this->mahasiswa_id,
            'mata_kuliah' => $this->mata_kuliah,
            'tugas' => $this->tugas,
            'uts' => $this->uts,
            'uas' => $this->uas,
            'nilai_akhir' => $this->nilai_akhir,
            'grade' => $this->grade,
        ];
    }
}