<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    // Esto permite que Laravel guarde los datos en la tabla
    protected $fillable = ['user_id', 'course_id', 'progress'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}