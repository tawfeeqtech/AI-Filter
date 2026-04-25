<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiAnalysisResult extends Model
{
    protected $fillable = [
        'submission_id',
        'ai_percentage',
        'human_percentage',
        'model_used',
        'confidence_level',
        'raw_response'
    ];

    protected $casts = [
        'raw_response' => 'array'
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }
}
