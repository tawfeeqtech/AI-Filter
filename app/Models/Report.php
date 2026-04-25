<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'submission_id',
        'verdict',
        'summary',
        'notes',
        'generated_at'
    ];

    protected $dates = ['generated_at'];

    protected $casts = [
        'generated_at' => 'datetime', // هذا السطر سيحول النص إلى تاريخ تلقائياً
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }
}
