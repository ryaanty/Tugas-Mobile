<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'nim',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'alamat',
        'no_hp',
        'email',
        'prodi',
        'fakultas',
        'angkatan',
        'semester',
        'kelas',
        'status_mahasiswa'
    ];

    /**
     * RELASI: satu mahasiswa dapat memiliki banyak KRS (per semester).
     */
    public function krs()
    {
        return $this->hasMany(Krs::class, 'mahasiswa_id');
    }

    /**
     * RELASI: satu mahasiswa dapat memiliki banyak baris nilai (per mata kuliah).
     */
    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'mahasiswa_id');
    }

    /**
     * RELASI: satu mahasiswa dapat memiliki banyak catatan absensi.
     */
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'mahasiswa_id');
    }

    /**
     * RELASI: riwayat hasil perhitungan fuzzy Mamdani milik mahasiswa ini.
     */
    public function fuzzyHasil()
    {
        return $this->hasMany(FuzzyHasil::class, 'mahasiswa_id');
    }

    /**
     * Hasil fuzzy paling baru milik mahasiswa (mempermudah tampilan ringkas).
     */
    public function fuzzyHasilTerbaru()
    {
        return $this->hasOne(FuzzyHasil::class, 'mahasiswa_id')->latestOfMany();
    }
}