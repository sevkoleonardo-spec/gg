<?php

namespace App\Models;

use App\Http\Controllers\CourseRequestController;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'duration'
    ];

    public function request()
    {
        return $this->hasMany(Course_Request::class);
    }
}
