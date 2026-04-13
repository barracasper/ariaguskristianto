<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMedia extends Model
{
    protected $table = 'social_media'; // Tambahkan ini
    
    protected $fillable = ['platform', 'url', 'icon_class'];
}