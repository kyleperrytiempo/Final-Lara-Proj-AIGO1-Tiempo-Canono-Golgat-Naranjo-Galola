<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use HasFactory;

    protected $primaryKey = 'member_ID';

    protected $fillable = [
        'fullname',
        'email',
        'yr_lvl',
        'course',
        'contact',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'member_ID', 'member_ID');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'member_ID', 'member_ID');
    }
}