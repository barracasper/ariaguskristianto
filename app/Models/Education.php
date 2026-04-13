<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations'; // Tambahkan ini untuk menentukan nama tabel
    
    protected $fillable = [
        'degree', 'institution', 'start_year', 'end_year', 'description', 'image'
    ];
}