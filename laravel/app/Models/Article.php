<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'author_id', 'title', 'content'
    ];

    // An article belongs to an author
    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    // An article can have many audiences (if needed via pivot table)
    public function audiences()
    {
        return $this->belongsToMany(Audience::class, 'article_audience');
    }

    // An article has many comments (polymorphic)
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}
