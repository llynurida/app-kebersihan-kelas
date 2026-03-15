<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    // Ini adalah daftar kolom yang BOLEH diisi. 
    // Jika 'classroom_id' tidak ada di sini, maka akan muncul error "Field doesn't have a default value"
    protected $fillable = [
        'classroom_id', 
        'score_floor', 
        'score_dust', 
        'score_trash', 
        'total_score', 
        'assessment_date'
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class, 'classroom_id', 'id');
    }
}