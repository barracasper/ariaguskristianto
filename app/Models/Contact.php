<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'contacts'; // Tambahkan ini
    
    protected $fillable = ['name', 'email', 'subject', 'message', 'is_read'];
}