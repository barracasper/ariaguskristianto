<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $table = 'experiences'; // Tambahkan ini
    
    protected $fillable = [
        'position', 'company', 'start_date', 'end_date', 'description', 'logo'
    ];
    
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
}