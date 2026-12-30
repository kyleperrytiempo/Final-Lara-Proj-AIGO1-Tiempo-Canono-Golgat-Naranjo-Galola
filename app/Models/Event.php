<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $primaryKey = 'event_ID';

    protected $fillable = [
        'title',
        'description',
        'event_date',
        'location',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'event_ID', 'event_ID');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'event_ID', 'event_ID');
    }
}