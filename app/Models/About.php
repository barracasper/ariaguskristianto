<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $table = 'abouts'; // Tambahkan ini
    
    protected $fillable = [
        'full_name', 'job_title', 'description', 'email', 'phone', 
        'address', 'profile_image', 'cv_file'
    ];
}