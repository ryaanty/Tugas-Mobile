<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class HakAkses extends Model
{
   protected $fillable = [
    'nama_role',
    'deskripsi',
    'view',
    'create',
    'update',
    'delete',
    'manage_user',
    'status'
]; //
}
