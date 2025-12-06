<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Likes extends Model
{
    protected $fillable = [
        'like',
        'article_id',
    ];

    ### Relations ###
    // Belongs To Only One Article
    public function article()
    {
        return $this->belongsTo(Article::class, 'article_id');
    }
}
