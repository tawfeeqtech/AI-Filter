<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'type',
        'raw_text',
        'file_path',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function analysisResult()
    {
        return $this->hasOne(AiAnalysisResult::class);
    }

    public function report()
    {
        return $this->hasOne(Report::class);
    }
}
