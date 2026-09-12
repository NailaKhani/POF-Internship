<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'email', 'age', 'course_id', 'profile_image'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
