<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Portfolio extends Model
{
    protected $table = 'portfolios'; // Tambahkan ini
    
    protected $fillable = [
        'title', 'description', 'technologies', 'project_url', 'github_url', 'featured_image'
    ];
    
    public function images(): HasMany
    {
        return $this->hasMany(PortfolioImage::class);
    }
}