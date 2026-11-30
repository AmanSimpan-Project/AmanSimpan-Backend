<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'statistics' => $this['statistics'],

            'monthly_articles' => $this['monthly_articles'] ?? null,

            'recent_pending_articles' => $this['recent_pending_articles'] ?? null,

            'article_status' => $this['article_status'] ?? null,

            'recent_articles' => $this['recent_articles'] ?? null,
        ];
    }
}
