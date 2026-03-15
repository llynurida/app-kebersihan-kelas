<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    protected $table = 'kelas'; // Nama tabel di database kamu
    protected $fillable = ['nama_kelas', 'jurusan']; // Kolom yang wajib diisi

    public function assessments()
    {
        return $this->hasMany(Assessment::class, 'classroom_id');
    }
}