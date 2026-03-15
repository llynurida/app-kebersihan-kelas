<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\DetailPenilaian;

class PenilaianController extends Controller
{
    public function dashboard()
    {
        $totalKelas = Kelas::count();
        $totalPenilaian = Penilaian::count();
        $rataRata = Penilaian::avg('total_nilai');

        $topKelas = Penilaian::with('kelas')
            ->orderByDesc('total_nilai')
            ->first();

        return view('dashboard', compact(
            'totalKelas',
            'totalPenilaian',
            'rataRata',
            'topKelas'
        ));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $kriteria = Kriteria::all();
        return view('penilaian.create', compact('kelas', 'kriteria'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'minggu_ke' => 'required|numeric',
            'tahun' => 'required|numeric',
            'nilai' => 'required|array'
        ]);

        $penilaian = Penilaian::create([
            'kelas_id' => $request->kelas_id,
            'user_id' => 1,
            'minggu_ke' => $request->minggu_ke,
            'tahun' => $request->tahun,
            'total_nilai' => 0
        ]);

        foreach ($request->nilai as $kriteria_id => $nilai) {
            DetailPenilaian::create([
                'penilaian_id' => $penilaian->id,
                'kriteria_id' => $kriteria_id,
                'nilai' => $nilai
            ]);
        }

        $penilaian->hitungTotalNilai();

        return redirect()->route('dashboard')
            ->with('success', 'Penilaian berhasil disimpan!');
    }

    public function ranking()
    {
        $data = Penilaian::with('kelas')
            ->orderByDesc('total_nilai')
            ->get();

        return view('penilaian.ranking', compact('data'));
    }
}