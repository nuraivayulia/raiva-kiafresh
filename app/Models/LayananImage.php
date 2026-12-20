<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LayananImage extends Model
{
    protected $fillable = ['image_path'];

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }
}
