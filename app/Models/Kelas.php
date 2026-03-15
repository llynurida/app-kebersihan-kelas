<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Penilaian;

class Kelas extends Model
{
    use HasFactory;

    // Nama tabel (opsional karena sudah sesuai)
    protected $table = 'kelas';

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama_kelas',
        'jurusan',
        'wali_kelas'
    ];

    /**
     * Relasi ke tabel penilaian
     * 1 kelas memiliki banyak penilaian
     */
    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }
}
