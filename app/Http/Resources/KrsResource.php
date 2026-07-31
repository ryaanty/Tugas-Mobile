<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KrsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mahasiswa_id' => $this->mahasiswa_id,
            'mata_kuliah' => $this->mata_kuliah,
            'sks' => $this->sks,
            'semester' => $this->semester,
            'tahun_ajaran' => $this->tahun_ajaran,
        ];
    }
}