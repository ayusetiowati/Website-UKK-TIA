<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Input extends Model
{
    use HasFactory;

    protected $table = 'input';

    // ⬇️ WAJIB ADA keterangan
    protected $fillable = [
        'nisn',
        'id_kategori',
        'lokasi',
        'keterangan',
        'tanggal_input'
    ];

    // relasi ke siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nisn', 'nisn');
    }

    // relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id');
    }

    // relasi ke aspirasi (opsional)
    public function aspirasi()
    {
        return $this->hasOne(Aspirasi::class, 'id_input', 'id');
    }

    
}
