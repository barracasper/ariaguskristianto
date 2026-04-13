<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioImage extends Model
{
    protected $table = 'portfolio_images'; // Tambahkan ini
    
    protected $fillable = ['portfolio_id', 'image_path'];
    
    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class);
    }
}