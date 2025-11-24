<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Result;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // check if lesson_id is provided
        if ($request->has('lesson_id')) {
            $lesson = Lesson::with(['students', 'results'])->findOrFail($request->lesson_id);
            $students = $lesson->students;
            
            return view('results.index', compact('lesson', 'students'));
        }

        // if no lesson_id, show all results
        $results = Result::with(['lesson', 'student'])->get();
        return view('results.index', compact('results'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $lessonId = $request->lesson_id;
        $studentId = $request->student_id;

        $lesson = Lesson::findOrFail($lessonId);
        $student = User::findOrFail($studentId);

        return view('results.create', compact('lesson', 'student'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'student_id' => 'required|exists:users,id',
            'score' => 'required|numeric|min:0|max:10',
            'comment' => 'nullable|string|max:1000',
        ]);

        Result::create($validated);

        // Check if lesson is exam and score > 5.5, then insert into exam_results
        $lesson = \App\Models\Lesson::find($validated['lesson_id']);
        if ($lesson && $lesson->is_exam && $validated['score'] > 5.5) {
            DB::table('exam_results')->updateOrInsert(
                [
                    'lesson_id' => $validated['lesson_id'],
                    'student_id' => $validated['student_id'],
                ],
                [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        return redirect()->route('results.index', ['lesson_id' => $validated['lesson_id']])->with('success', 'Resultaat succesvol toegevoegd!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Result $result)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Result $result)
    {
        $result->load(['lesson', 'student']);
        return view('results.edit', compact('result'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Result $result)
    {
        $validated = $request->validate([
            'score' => 'required|numeric|min:0|max:10',
            'comment' => 'nullable|string|max:1000',
        ]);

        $result->update($validated);

        // Check if lesson is exam and score > 5.5, then insert into exam_results
        $lesson = $result->lesson;
        if ($lesson && $lesson->is_exam && $validated['score'] > 5.5) {
            DB::table('exam_results')->updateOrInsert(
                [
                    'lesson_id' => $result->lesson_id,
                    'student_id' => $result->student_id,
                ],
                [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        return redirect()->route('results.index', ['lesson_id' => $result->lesson_id])->with('success', 'Resultaat succesvol bijgewerkt!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Result $result)
    {
        $lessonId = $result->lesson_id;
        $result->delete();

        return redirect()->route('results.index', ['lesson_id' => $lessonId])->with('success', 'Resultaat succesvol verwijderd!');
    }
}
