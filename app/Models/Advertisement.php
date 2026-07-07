<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    use HasFactory;

    protected $fillable = [
        'image_path',
        'text',
        'impressions_count',
        'clicks_count',
    ];

    protected $casts = [
        'impressions_count' => 'integer',
        'clicks_count' => 'integer',
    ];
}
