<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $primaryKey = 'member_ID';

    protected $fillable = [
        'fullname',
        'email',
        'yr_lvl',
        'course',
        'contact',
    ];
}