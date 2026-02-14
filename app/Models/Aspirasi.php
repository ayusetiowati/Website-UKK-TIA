<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    protected $table = 'aspirasi';
    protected $primaryKey = 'id_aspirasi';

    protected $fillable = [
        'id_user',
        'id_input',
        'id_kategori',
        'tanggal_aspirasi',
        'status'
    ];

    /**
     * ================= RELASI =================
     */

    // Aspirasi → Input
    public function input()
    {
        // FK di aspirasi = id_input, PK di input = id
        return $this->belongsTo(Input::class, 'id_input', 'id');
    }

    // Aspirasi → Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id');
    }

    // Aspirasi → Banyak Feedback (admin bisa balas berkali-kali)
    public function feedback()
    {
        // Pastikan orderBy untuk menampilkan jawaban terbaru di atas
        return $this->hasMany(Feedback::class, 'id_aspirasi', 'id_aspirasi')
                    ->orderBy('created_at', 'desc');
    }

    /**
     * ================= ALIAS USER =================
     * Struktur lama banyak view memanggil $aspirasi->user
     * Aspirasi → Input → Siswa
     */
    public function user()
    {
        return $this->hasOneThrough(
            Siswa::class,   // target akhir
            Input::class,   // perantara
            'id',           // PK input
            'nisn',         // PK siswa
            'id_input',     // FK di aspirasi
            'nisn'          // FK di input
        );
    }

    /**
     * ================= SAFETY CHECK UNTUK FEEDBACK =================
     * Membuat relasi feedback selalu collection (tidak null)
     */
    public function getFeedbackSafeAttribute()
    {
        return $this->feedback ?? collect();
    }
}
