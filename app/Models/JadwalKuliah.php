<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKuliah extends Model
{
    protected $table = 'jadwal_kuliah';

    protected $fillable = [
        'hari',
        'jam_mulai',
        'jam_selesai',
        'mata_kuliah',
        'dosen',
        'ruangan'
    ];
}