<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'cover_image' => $this->cover_image,
            'status' => $this->status?->value ?? $this->status,
            'published_at' => $this->published_at,
            'rejection_reason' => $this->whenLoaded('statusHistories', function () {
                $history = $this->statusHistories
                    ->sortByDesc('created_at')
                    ->firstWhere('status', 'rejected');

                return $history?->rejection_reason;
            }),
            'category' => $this->whenLoaded('category', function () {
                return [
                    'id' => $this->category->id,
                    'name' => $this->category->name,
                ];
            }),
            'author' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'username' => $this->user->username,
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
