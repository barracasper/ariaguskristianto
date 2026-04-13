<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    protected $table = 'certifications'; // Tambahkan ini
    
    protected $fillable = [
        'title', 'issuer', 'issued_date', 'expiry_date', 'credential_id', 'certificate_image'
    ];
    
    protected $casts = [
        'issued_date' => 'date',
        'expiry_date' => 'date',
    ];
}