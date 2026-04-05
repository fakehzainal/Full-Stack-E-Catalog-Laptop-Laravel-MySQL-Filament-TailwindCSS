<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laptop extends Model
{
    protected $fillable = [
        'merk_id',
        'kategori_id',
        'name',
        'slug',
        'processor',
        'ram',
        'storage',
        'display',
        'graphics',
        'price',
        'stock',
        'description',
        'image',
        'is_active',
    ];

    public function merk(): BelongsTo
    {
        return $this->belongsTo(Merk::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }
}
