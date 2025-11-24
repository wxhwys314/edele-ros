<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SickLeave extends Model
{
    protected $fillable = [
        'instructor_id',
        'start_date',
    ];
}
