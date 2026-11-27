<?php

namespace Database\Seeders;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleModerationSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'user')->first();
        $category = Category::first();

        if (!$user || !$category) {
            $this->command->warn(
                'Seeder dibatalkan: user atau kategori belum tersedia.'
            );
            return;
        }

        $articles = [
            [
                'title' => 'Cara Merawat Pakaian agar Tidak Mudah Rusak',
                'content' => 'Simpan pakaian dalam keadaan bersih dan kering. Gunakan tempat penyimpanan yang sesuai agar pakaian tidak mudah rusak.',
            ],
            [
                'title' => 'Tips Menyimpan Barang Elektronik',
                'content' => 'Simpan barang elektronik di tempat kering, hindari paparan sinar matahari langsung, dan gunakan pelindung yang sesuai.',
            ],
            [
                'title' => 'Cara Menjaga Peralatan Dapur',
                'content' => 'Bersihkan peralatan dapur setelah digunakan dan pastikan semuanya kering sebelum disimpan.',
            ],
        ];

        $created = 0;
        $skipped = 0;

        foreach ($articles as $data) {
            $article = Article::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'title' => $data['title'],
                ],
                [
                    'category_id' => $category->id,
                    'content' => $data['content'],
                    'status' => ArticleStatus::PENDING,
                    'published_at' => null,
                    'cover_image' => null,
                ]
            );

            if ($article->wasRecentlyCreated) {
                $created++;
            } else {
                $skipped++;
            }
        }

        $this->command->info(
            "Seeder selesai. {$created} artikel ditambahkan, {$skipped} artikel dilewati."
        );
    }
}
