<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Kelas;
use App\Models\User;
use App\Models\DetailPenilaian;

class Penilaian extends Model
{
    use HasFactory;

    protected $table = 'penilaian';

    protected $fillable = [
        'kelas_id',
        'user_id',
        'minggu_ke',
        'tahun',
        'total_nilai'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    /**
     * 1 Penilaian milik 1 Kelas
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * 1 Penilaian dibuat oleh 1 User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * 1 Penilaian memiliki banyak DetailPenilaian
     */
    public function detailPenilaian()
    {
        return $this->hasMany(DetailPenilaian::class, 'penilaian_id');
    }

    /*
    |--------------------------------------------------------------------------
    | FUNCTION HITUNG TOTAL NILAI
    |--------------------------------------------------------------------------
    */

    /**
     * Menghitung total nilai berdasarkan bobot kriteria
     */
    public function hitungTotalNilai()
    {
        $total = 0;

        // ambil detail beserta relasi kriteria
        $details = $this->detailPenilaian()->with('kriteria')->get();

        foreach ($details as $detail) {

            // kalau relasi kriteria tidak ada, skip
            if (!$detail->kriteria) {
                continue;
            }

            $bobot = $detail->kriteria->bobot;
            $nilai = $detail->nilai;

            // rumus nilai berbobot
            $total += ($nilai * $bobot) / 100;
        }

        // update total_nilai
        $this->update([
            'total_nilai' => $total
        ]);

        return $total;
    }
}
