<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\DetailPenilaian;

class Kriteria extends Model
{
    use HasFactory;

    protected $table = 'kriteria';

    protected $fillable = [
        'nama_kriteria',
        'bobot',
        'deskripsi'
    ];

    /**
     * Relasi ke Detail Penilaian
     * 1 kriteria bisa muncul di banyak detail penilaian
     */
    public function detailPenilaian()
    {
        return $this->hasMany(DetailPenilaian::class);
    }
}
