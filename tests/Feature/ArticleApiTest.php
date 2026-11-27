<?php

namespace Tests\Feature;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Services\ArticleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Mockery\MockInterface;
use RuntimeException;
use Tests\TestCase;
use App\Enums\UserRole;
use App\Enums\UserStatus;

class ArticleApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_article_endpoints_only_return_published_articles(): void
    {
        [$user, $category] = $this->createArticleOwners();

        $published = $this->createArticle($user, $category, ArticleStatus::PUBLISHED);
        $pending = $this->createArticle($user, $category, ArticleStatus::PENDING);
        $rejected = $this->createArticle($user, $category, ArticleStatus::REJECTED);

        $this->getJson('/api/articles')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $published->id);

        $this->getJson("/api/articles/{$published->id}")->assertOk();
        $this->getJson("/api/articles/{$pending->id}")->assertNotFound();
        $this->getJson("/api/articles/{$rejected->id}")->assertNotFound();
    }

    public function test_article_creation_assigns_author_and_keeps_default_pending_status(): void
    {
        [$user, $category] = $this->createArticleOwners();

        $this->actingAs($user)
            ->postJson('/api/articles', [
                'category_id' => $category->id,
                'title' => 'Artikel baru',
                'content' => 'Isi artikel baru',
            ])
            ->assertCreated();

        $this->assertDatabaseHas('articles', [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Artikel baru',
            'status' => ArticleStatus::PENDING->value,
        ]);
    }

    public function test_cover_image_does_not_accept_a_string_path(): void
    {
        [$user, $category] = $this->createArticleOwners();

        $this->actingAs($user)
            ->postJson('/api/articles', [
                'category_id' => $category->id,
                'title' => 'Artikel baru',
                'content' => 'Isi artikel baru',
                'cover_image' => 'articles/cover.jpg',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('cover_image');
    }

    public function test_uploaded_cover_is_deleted_when_article_persistence_fails(): void
    {
        [$user, $category] = $this->createArticleOwners();
        Storage::fake('public');

        $this->mock(ArticleService::class, function (MockInterface $mock): void {
            $mock->shouldReceive('createArticle')
                ->once()
                ->andThrow(new RuntimeException('Database write failed.'));
        });

        $this->withoutExceptionHandling();

        try {
            $this->actingAs($user)->post('/api/articles', [
                'category_id' => $category->id,
                'title' => 'Artikel baru',
                'content' => 'Isi artikel baru',
                'cover_image' => UploadedFile::fake()->image('cover.jpg'),
            ]);

            $this->fail('Expected article persistence to fail.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Database write failed.', $exception->getMessage());
        }

        $this->assertSame([], Storage::disk('public')->allFiles('articles'));
    }

    /**
     * @return array{User, Category}
     */
    private function createArticleOwners(): array
    {
        $user = User::create([
            'username' => 'article-author',
            'email' => 'author@example.com',
            'password' => 'password',
        ]);

        $user->role = UserRole::USER;
        $user->status = UserStatus::ACTIVE;
        $user->save();

        $category = Category::create([
            'name' => 'Berita',
        ]);

        return [$user, $category];
    }

    private function createArticle(User $user, Category $category, ArticleStatus $status): Article
    {
        $article = new Article([
            'category_id' => $category->id,
            'title' => "Artikel {$status->value}",
            'content' => 'Konten artikel',
        ]);
        $article->user()->associate($user);
        $article->status = $status;
        $article->save();

        return $article;
    }
}
