<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resident extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'contact_number',
        'address',
        'status',
    ];

    /**
     * Relationship for Member 3's Transaction Module.
     * Once Member 3 creates their model (e.g., CertificateRequest),
     * uncomment this line and replace the class name if needed.
     */
    // public function certificateRequests()
    // {
    //     return $this->hasMany(CertificateRequest::class);
    // }
}