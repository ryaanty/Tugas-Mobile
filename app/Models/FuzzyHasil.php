<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuzzyHasil extends Model
{
    protected $table = 'fuzzy_hasils';

    protected $fillable = [
        'mahasiswa_id',
        'persentase_kehadiran',
        'rata_rata_nilai',
        'kriteria_input',
        'hasil_fuzzy',
        'status_kelulusan',
        'rekomendasi',
    ];

    protected $casts = [
        'kriteria_input'       => 'array',
        'persentase_kehadiran' => 'float',
        'rata_rata_nilai'      => 'float',
        'hasil_fuzzy'          => 'float',
    ];

    /**
     * RELASI: satu hasil fuzzy dimiliki oleh satu mahasiswa.
     */
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }
}
