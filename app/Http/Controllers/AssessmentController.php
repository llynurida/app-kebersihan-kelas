<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Assessment;
use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::all();
        $assessments = Assessment::with('classroom')->latest()->get();
        return view('penilaian', compact('classrooms', 'assessments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'classroom_id' => 'required',
            'score_floor' => 'required|numeric|min:0|max:100',
            'score_dust' => 'required|numeric|min:0|max:100',
            'score_trash' => 'required|numeric|min:0|max:100',
        ]);

        $total = ($request->score_floor + $request->score_dust + $request->score_trash) / 3;

        Assessment::create([
            'classroom_id' => $request->classroom_id,
            'score_floor' => $request->score_floor,
            'score_dust' => $request->score_dust,
            'score_trash' => $request->score_trash,
            'total_score' => $total,
            'assessment_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Data berhasil disimpan!');
    }
}
