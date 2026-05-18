<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'club_id', 'title', 'content', 'image', 'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function club()
    {
        return $this->belongsTo(Club::class);
    }
}
