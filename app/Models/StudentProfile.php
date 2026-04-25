<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    protected $fillable = [
        'user_id',
        'university_number',
        'daily_limit'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
