<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\ArticleStatus;

class ArticleStatusHistory extends Model
{
    protected $fillable = [
        'admin_id',
        'status',
        'rejection_reason',
    ];

    protected function casts(): array
        {
            return [
                'status' => ArticleStatus::class,
            ];
        }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
