<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $fillable = [
        'nidn',
        'nama',
        'email',
        'no_hp',
        'prodi',
        'fakultas',
        'alamat',
        'status'
    ];
}