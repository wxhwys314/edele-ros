<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    protected $fillable = [
        'name',
        'user_id',
        'status',
    ];

//    public function horse() {
//        return $this->belongsTo(Horse::class);
//    }
}
