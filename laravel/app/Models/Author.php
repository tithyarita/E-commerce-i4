<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Author extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'bio' // example fields
    ];

    // An author has one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // An author writes multiple articles
    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    // An author has many comments (polymorphic)
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    // An author has many audiences through articles
    public function audiences()
    {
        return $this->hasManyThrough(Audience::class, Article::class);
    }
}
