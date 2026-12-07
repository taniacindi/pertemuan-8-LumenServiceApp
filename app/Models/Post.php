<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }
    protected $table = 'posts';

    protected $fillable = [
        'title',
        'content',
        'status',
        'user_id',
        'category',
        'author',
        'published_at'
    ];

    public $timestamps = true;

    public function comments()
    {
        return $this->hasMany('App\Models\Comment');
    }
}
