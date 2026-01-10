<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Audience extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'preferences' // example fields
    ];

    // An audience has one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // An audience can comment on articles, authors, or other audiences (polymorphic)
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}
