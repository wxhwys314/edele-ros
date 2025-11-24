<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;
use Illuminate\Support\Facades\Auth;

class AgendaController extends Controller
{
    public function index()
    {
        if (Auth::user()->role == 'instructor') {
            //for instructors, show only their lessons
            $lessons = Lesson::query()->whereHas('instructors', function ($query) {
                $query->where('instructor_id', Auth::id());
            })->with(['students', 'instructors'])->get();
        } else {
            $lessons = Lesson::with(['students', 'instructors'])->get();
        }

        return view('agenda', compact('lessons'));
    }
}
