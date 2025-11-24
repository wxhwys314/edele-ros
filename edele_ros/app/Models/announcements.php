<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class announcements extends Model
{
    protected $fillable = [
        'title',
        'content'
    ];
}
