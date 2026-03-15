<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Assessment;
use Illuminate\Http\Request;

class Controller extends \Illuminate\Routing\Controller
{
    public function index()
    {
        $assessments = Assessment::with('classroom')->latest()->get();
        $classrooms = Classroom::all();
        return view('kelas.index', compact('assessments', 'classrooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'classroom_id' => 'required',
            'score_floor'  => 'required|numeric|min:0|max:100',
            'score_dust'   => 'required|numeric|min:0|max:100',
            'score_trash'  => 'required|numeric|min:0|max:100',
        ]);

        $total = ($request->score_floor + $request->score_dust + $request->score_trash) / 3;

        Assessment::create([
            'classroom_id'    => $request->classroom_id,
            'score_floor'     => $request->score_floor,
            'score_dust'      => $request->score_dust,
            'score_trash'     => $request->score_trash,
            'total_score'     => $total,
            'assessment_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Penilaian berhasil disimpan!');
    }

    public function storeClassroom(Request $request)
    {
        $request->validate([
            'name'    => 'required',
            'jurusan' => 'required'
        ]);

        Classroom::create([
            'nama_kelas' => $request->name,
            'jurusan'    => $request->jurusan,
        ]);

        return redirect()->back()->with('success', 'Kelas baru berhasil ditambahkan!');
    }

    public function print()
    {
        $assessments = Assessment::with('classroom')->latest()->get();
        return view('kelas.print', compact('assessments'));
    }
}