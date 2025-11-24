<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\User;
use App\Models\Horse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LessonController extends Controller
{
    public function index()
    {
        $lessons = Lesson::with(['students', 'instructors', 'horses'])->get();
        return view('lessons.index', compact('lessons'));
    }

    public function create()
    {
        $students = User::students()->get();
        $instructors = User::instructors()->get();
        $horses = Horse::all();
        return view('lessons.create', compact('students', 'instructors', 'horses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'datetime' => 'required|date',
            'duration' => 'required|integer|min:30',
            'lesson_goal' => 'nullable|string',
            'location' => 'required|string|max:50',
            'status' => 'required|in:scheduled,completed,canceled',
            'is_exam' => 'sometimes|boolean',
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:users,id',
            'instructor_ids' => 'required|array',
            'instructor_ids.*' => 'exists:users,id',
            'horse_ids' => 'required|array',
            'horse_ids.*' => 'exists:horses,id',
        ]);

        $lesson = Lesson::create($validated);

        $lesson->students()->attach($validated['student_ids']);
        $lesson->instructors()->attach($validated['instructor_ids']);
        $lesson->horses()->attach($validated['horse_ids']);

        return redirect()->route('lessons.index')->with('success', 'Les aangemaakt!');
    }

    public function show(Lesson $lesson)
    {
        $lesson->load(['students', 'instructors', 'horses']);
        return view('lessons.show', compact('lesson'));
    }

    public function edit(Lesson $lesson)
    {
        $lesson->load(['students', 'instructors', 'horses']);
        $students = User::students()->get();
        $instructors = User::instructors()->get();
        $horses = Horse::all();

        return view('lessons.edit', compact('lesson', 'students', 'instructors', 'horses'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'datetime' => 'required|date',
            'duration' => 'required|integer|min:30',
            'lesson_goal' => 'nullable|string',
            'location' => 'required|string|max:50',
            'status' => 'required|in:scheduled,completed,canceled',
            'is_exam' => 'sometimes|boolean',
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:users,id',
            'instructor_ids' => 'required|array',
            'instructor_ids.*' => 'exists:users,id',
            'horse_ids' => 'required|array',
            'horse_ids.*' => 'exists:horses,id',
        ]);

        $lesson->update($validated);

        $lesson->students()->sync($validated['student_ids']);
        $lesson->instructors()->sync($validated['instructor_ids']);
        $lesson->horses()->sync($validated['horse_ids']);

        return redirect()->to(session('previous_url_before_lessons_edit', route('lessons.index')))->with('success', 'Les bijgewerkt!');
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();

        // if agenda.index -> lessons.show -> lessons.destroy, return to agenda.index
        if (session('came_from_agenda')) {
            return redirect()->to(session('previous_url_before_lessons_show'))->with('success', 'Les verwijderd!');
        } // if lessons.index -> lessons.destroy, return to lessons.index
        else {
            return redirect()->to(session('previous_url_from_lessons_index'))->with('success', 'Les verwijderd!');
        }
    }

    public function join(Lesson $lesson)
    {
        $user = Auth::user();

        // Check if the user already joined the lesson
        if (!$lesson->students->contains($user->id)) {
            $lesson->students()->attach($user->id);

            // get all horses not already assigned to this lesson
            $availableHorses = Horse::whereDoesntHave('lessons', function ($query) use ($lesson) {
                $query->where('lesson_id', $lesson->id);
            })->get();

            // Assign a random available horse to the student for this lesson
            if ($availableHorses->isNotEmpty()) {
                $randomHorse = $availableHorses->random();
                $lesson->horses()->attach($randomHorse->id);
            }
        }

        return redirect()->back()->with('success', 'Je bent succesvol ingeschreven voor de les.');
    }

    public function leave(Lesson $lesson)
    {
        $user = Auth::user();

        // Check if the user is part of the lesson
        if ($lesson->students->contains($user->id)) {
            $lesson->students()->detach($user->id);

            // get all horses assigned to this lesson
            $selectedHorses = $lesson->horses;

            // Remove one of the assigned horses from the lesson
            if ($selectedHorses->isNotEmpty()) {
                $randomHorse = $selectedHorses->random();
                $lesson->horses()->detach($randomHorse->id);
            }
        }

        return redirect()->back()->with('success', 'Je bent succesvol uitgeschreven voor de les.');
    }

    public function cancel(Lesson $lesson)
    {
        $user = Auth::user();

        if ($lesson->instructors->contains($user->id)) {
            $lesson->status = 'canceled';
            $lesson->save();
        }

        return redirect()->back();
    }

    public function unCancel(Lesson $lesson)
    {
        $user = Auth::user();
        if ($lesson->instructors->contains($user->id)) {
            $lesson->status = 'scheduled';
            $lesson->save();
        }

        return redirect()->back();
    }
}
