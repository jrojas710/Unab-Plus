<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Course extends Model {

public function reviews() {
    return $this->hasMany(Review::class);
}
    protected $fillable = ['title', 'description', 'price', 'professor_id', 'category_id', 'image'];

    public function lessons() {
        return $this->hasMany(Lesson::class);
    }

    public function professor() {
        return $this->belongsTo(User::class, 'professor_id');
    }


public function category()
{
    return $this->belongsTo(Category::class);
}
}

