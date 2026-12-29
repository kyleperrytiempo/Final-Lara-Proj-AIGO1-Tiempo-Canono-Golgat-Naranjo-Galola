<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evaluation extends Model
{
    protected $primaryKey = 'eval_ID';

    protected $fillable = [
        'member_ID',
        'event_ID',
        'rating',
        'eval_date',
    ];

    protected $casts = [
        'eval_date' => 'date',
        'rating' => 'integer',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_ID', 'member_ID');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_ID', 'event_ID');
    }
}
