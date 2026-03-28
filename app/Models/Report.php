<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'generated_date',
        'data',
    ];

    protected $casts = [
        'generated_date' => 'datetime',
        'data' => 'array',
    ];
}
