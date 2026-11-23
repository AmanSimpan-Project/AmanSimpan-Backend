<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\ArticleStatus;

class Article extends Model
{
    protected $fillable = [
        'title',
        'content',
        'cover_image',
    ];

    protected function casts()
    {
        return [
            'published_at' => 'datetime',
            'status' => ArticleStatus::class,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(ArticleStatusHistory::class);
    }
}
