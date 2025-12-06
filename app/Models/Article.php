<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title',
        'content',
        'image_path',
        'is_active',
    ];

    public function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    ### Relations ###
    // Has Many Comments
    public function comments()
    {
        return $this->hasMany(Comment::class, 'article_id');
    }
}
