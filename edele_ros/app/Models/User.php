<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'role',
        'first_name',
        'last_name',
        'email',
        'password',
        'phone_number',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function studentLessons()
    {
        return $this->belongsToMany(Lesson::class, 'lesson_student', 'student_id', 'lesson_id');
    }

    public function instructorLessons()
    {
        return $this->belongsToMany(Lesson::class, 'lesson_instructor', 'instructor_id', 'lesson_id');
    }

    public function instructorSickLeaves()
    {
        return $this->hasOne(SickLeave::class, 'instructor_id', 'id');
    }

    // user scopes
    public function scopeStudents($query)
    {
        return $query->where('role', 'student');
    }

    // instructor scope
    public function scopeInstructors($query)
    {
        return $query->where('role', 'instructor');
    }

    // owner scope
    public function scopeOwners($query)
    {
        return $query->where('role', 'owner');
    }

    // comments made by user
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class, 'student_id');
    }

    public function lessonsWithResults()
    {
        return $this->belongsToMany(Lesson::class, 'results', 'student_id', 'lesson_id')
                    ->withPivot('score', 'comment')
                    ->withTimestamps();
    }

    public function isInstructor()
    {
        return $this->role === 'instructor';
    }

    public function isOwner()
    {
        return $this->role === 'owner';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }

    public function passedExam()
    {
        return $this->hasMany(ExamResult::class, 'student_id');
    }
}
