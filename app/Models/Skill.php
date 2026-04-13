<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $table = 'skills'; // Tambahkan ini
    
    protected $fillable = [
        'name', 'percentage', 'icon', 'category'
    ];
}