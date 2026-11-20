<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleStatusHistory extends Model
{
     protected $fillable = [
        'article_id',
        'admin_id',
        'status',
        'rejection_reason',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
