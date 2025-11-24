<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\statistic;
use App\Models\ExamResult;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StatisticController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $studentCount = 0;
        $instructorCount = 0;

        $costPerLessonStudent = 400;
        $costPerLessonInstructor = 100;

        $completedLessons = Lesson::where('status', 'completed')->get();

        foreach ($completedLessons as $lesson) {
            $studentCount += $lesson->students->count();
            $instructorCount += $lesson->instructors->count();
        }

        //calculating the revenue
        $grossRevenue = $studentCount * $costPerLessonStudent;
        $totalInstructorCost = $instructorCount * $costPerLessonInstructor;
        $netRevenue = $grossRevenue - $totalInstructorCost;

        $upcomingLessons = Lesson::where('dateTime', '>=', Carbon::now())->get();
        $activeStudents = collect();

        foreach ($upcomingLessons as $lesson) {
            $activeStudents = $activeStudents->merge($lesson->students);
        }
        //this makes sure that there won't be a duplicate of each student
        $activeStudents = $activeStudents->unique('id');

        //calculate exam pass rate

        $totalExamCount = Lesson::where('is_exam', true)->count();
        $passedCount = ExamResult::all()->count();

        //if total exam count is bigger then 0 than it will do a calculation or else it will be 0
        $passRate = $totalExamCount > 0 ? ($passedCount / $totalExamCount) * 100 : 0;

        return view('statistics.index', [
            'totalInstructorCost' => $totalInstructorCost,
            'netRevenue' => $netRevenue,
            'grossRevenue' => $grossRevenue,
            'activeStudents' => $activeStudents,
            'totalExamCount' => $totalExamCount,
            'passedCount' => $passedCount,
            'passRate' => $passRate,
        ]);
    }
}
