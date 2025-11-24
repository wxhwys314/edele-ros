<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horse extends Model
{
    protected $fillable = [
        'name',
        'image',
        'description',
        'gender',
        'temperament',
        'age',
    ];

    public function lessons()
    {
        return $this->belongsToMany(Lesson::class, 'lesson_horse', 'horse_id', 'lesson_id');
    }
}
