<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kriteria;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        Kriteria::create([
            'nama_kriteria' => 'Kebersihan Lantai',
            'bobot' => 20,
            'deskripsi' => 'Lantai bersih tanpa sampah dan debu'
        ]);

        Kriteria::create([
            'nama_kriteria' => 'Kerapihan Meja dan Kursi',
            'bobot' => 20,
            'deskripsi' => 'Meja dan kursi tersusun rapi'
        ]);

        Kriteria::create([
            'nama_kriteria' => 'Kebersihan Papan Tulis',
            'bobot' => 20,
            'deskripsi' => 'Papan tulis bersih setelah digunakan'
        ]);

        Kriteria::create([
            'nama_kriteria' => 'Tempat Sampah',
            'bobot' => 20,
            'deskripsi' => 'Tempat sampah tersedia dan tidak penuh'
        ]);

        Kriteria::create([
            'nama_kriteria' => 'Ventilasi dan Jendela',
            'bobot' => 20,
            'deskripsi' => 'Jendela bersih dan ventilasi baik'
        ]);
    }
}
