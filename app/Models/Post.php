<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public const CATEGORIES = [
        'Question',
        'Study Tips',
        'Announcement',
        'Resources',
        'Looking for Group',
        'Lost and Found Item',
    ];

    protected $fillable = ['user_id', 'category', 'title', 'body', 'image'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
