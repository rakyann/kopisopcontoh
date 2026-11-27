<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'tasting_notes',
        'price',
        'image',
        'is_signature',
        'is_seasonal',
        'is_available',
        'tags',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_signature' => 'boolean',
            'is_seasonal' => 'boolean',
            'is_available' => 'boolean',
            'tags' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp'.number_format($this->price, 0, ',', '.');
    }
}
