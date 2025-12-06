<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'name',
        'article_id',
        'content',
    ];

    ### Relations ###
    // Belongs To Only One Article
    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
}
