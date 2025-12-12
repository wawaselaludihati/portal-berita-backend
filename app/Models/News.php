<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function comments()
    {
        // Relasi: 1 Berita punya banyak Komentar
        return $this->hasMany(Comment::class)->orderBy('created_at', 'desc');
    }
}