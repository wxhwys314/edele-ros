<?php

namespace App\Http\Controllers;

use App\Models\SickLeave;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

//use App\Models\Lessons;

class SickLeaveController extends Controller
{
    public function markAsSick()
    {
        $user = Auth::user();

        // Delete all to prevent any mistakes from occurring in the future
        $user->instructorSickLeaves()->delete();

        SickLeave::create(
            [
                'instructor_id' => $user->id,
                'start_date' => date('Y-m-d'),
            ]);

        foreach ($user->instructorLessons->filter(function ($lesson) {
            $start = Carbon::parse($lesson->datetime);
            $end = $start->copy()->addMinutes($lesson->duration);

            return $start->isSameDay(Carbon::today()) &&
                ($start->isAfter(Carbon::now()) || Carbon::now()->between($start, $end));
        }) as $lesson) {
            $lesson->update(['status' => 'canceled']);
        }

        return redirect()->back();
    }

    public function markAsPresent()
    {
        $user = Auth::user();

        SickLeave::where('instructor_id', $user->id)->delete();

        foreach ($user->instructorLessons->filter(function ($lesson) {
            $start = Carbon::parse($lesson->datetime);
            $end = $start->copy()->addMinutes($lesson->duration);

            return $start->isSameDay(Carbon::today()) &&
                ($start->isAfter(Carbon::now()) || Carbon::now()->between($start, $end));
        }) as $lesson) {
            $lesson->update(['status' => 'scheduled']);
        }

        return redirect()->back();
    }
}
