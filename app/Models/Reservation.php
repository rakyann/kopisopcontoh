<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'guest_name',
        'phone_or_email',
        'visit_date',
        'visit_time',
        'guest_count',
        'seating_area',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'guest_count' => 'integer',
        ];
    }
}
