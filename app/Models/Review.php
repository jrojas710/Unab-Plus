<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{

public function user() {
    return $this->belongsTo(User::class);
}
    protected $fillable = ['user_id', 'course_id', 'rating', 'comment'];
}
