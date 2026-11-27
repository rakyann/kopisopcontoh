<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'author_name',
        'author_role',
        'quote',
        'rating',
        'photo',
        'accent_theme',
        'featured_order',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'featured_order' => 'integer',
        ];
    }
}
