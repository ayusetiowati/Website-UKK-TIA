<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswas extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'nisn';

    public $incrementing = false;      // ⬅️ WAJIB
    protected $keyType = 'string';     // ⬅️ WAJIB (NISN string)

    public $timestamps = false;

    protected $fillable = [
        'nisn',
        'nama',
        'kelas',
        'jurusan',
    ];
}
