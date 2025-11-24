<?php
// app/Models/Lesson.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'datetime',
        'duration',
        'lesson_goal',
        'location',
        'status',
        'is_exam',
    ];

    protected $casts = [
        'datetime' => 'datetime',
    ];

    // student in a lesson
    public function students()
    {
        return $this->belongsToMany(User::class, 'lesson_student', 'lesson_id', 'student_id')
                    ->where('role', 'student');
    }

    // instructor in a lesson
    public function instructors()
    {
        return $this->belongsToMany(User::class, 'lesson_instructor', 'lesson_id', 'instructor_id')
                    ->where('role', 'instructor');
    }

    // horses in a lesson
    public function horses()
    {
        return $this->belongsToMany(Horse::class, 'lesson_horse', 'lesson_id', 'horse_id');
    }

    // comments in a lesson
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }
    
    public function studentsWithResults()
    {
        return $this->belongsToMany(User::class, 'results', 'lesson_id', 'student_id')
        ->withPivot('score', 'comment')
        ->withTimestamps();
    }

    public function examResults()
    {
        return $this->hasMany(ExamResult::class);
    }
}