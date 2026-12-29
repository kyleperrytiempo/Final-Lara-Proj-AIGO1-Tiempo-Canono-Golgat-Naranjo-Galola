<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    use HasFactory;

    protected $primaryKey = 'evaluation_ID';

    protected $fillable = [
        'event_ID', 'respondent_name',
        'q1', 'q2', 'q3', 'q4', 'q5', 'q6',
        'q7', 'q8', 'q9', 'q10', 'q11', 'q12', 'comments',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class, 'member_ID', 'member_ID');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_ID', 'event_ID');
    }
}
