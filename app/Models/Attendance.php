<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $primaryKey = 'attd_ID';

    protected $fillable = [
        'member_ID',
        'event_ID',
        'attd_date',
        'attd_status',
    ];

    protected $casts = [
        'attd_date' => 'date',
    ];

    public function member()
    {
        return $this->belongsTo(
            Member::class,
            'member_ID',
            'member_ID'
        );
    }

    public function event()
    {
        return $this->belongsTo(
            Event::class,
            'event_ID',
            'event_ID'
        );
    }
}
