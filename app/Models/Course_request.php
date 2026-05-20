<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class course_request extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'start_date',
        'payment_method',
        'status'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function course(){
        return $this->belongsTo(course::class);
    }
}