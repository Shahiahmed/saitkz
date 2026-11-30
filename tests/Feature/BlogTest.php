<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_index_lists_only_visible_posts(): void
    {
        Post::factory()->create(['title' => ['kk' => 'Жарияланған мақала']]);
        Post::factory()->draft()->create(['title' => ['kk' => 'Черновик мақала']]);
        Post::factory()->scheduled()->create(['title' => ['kk' => 'Болашақ мақала']]);

        $this->get(route('kk.blog.index'))
            ->assertOk()
            ->assertSee('Жарияланған мақала')
            ->assertDontSee('Черновик мақала')
            ->assertDontSee('Болашақ мақала');
    }

    public function test_published_post_is_shown_by_slug(): void
    {
        $post = Post::factory()->create([
            'title' => ['kk' => 'Мақала тақырыбы'],
            'body' => ['kk' => '<p>Мақала мәтіні</p>'],
        ]);

        $this->get(route('kk.blog.show', $post))
            ->assertOk()
            ->assertSee('Мақала тақырыбы')
            ->assertSee('Мақала мәтіні');
    }

    public function test_post_is_shown_in_the_requested_language(): void
    {
        $post = Post::factory()->create([
            'title' => ['kk' => 'Қазақша тақырып', 'ru' => 'Русский заголовок'],
            'body' => ['kk' => '<p>Қазақша мәтін</p>', 'ru' => '<p>Русский текст</p>'],
        ]);

        $this->get(route('ru.blog.show', $post))
            ->assertOk()
            ->assertSee('<html lang="ru"', false)
            ->assertSee('Русский заголовок')
            ->assertSee('Русский текст')
            ->assertDontSee('Қазақша мәтін');
    }

    public function test_missing_translation_falls_back_to_kazakh(): void
    {
        $post = Post::factory()->create([
            'title' => ['kk' => 'Тек қазақша'],
            'body' => ['kk' => '<p>Тек қазақша мәтін</p>'],
        ]);

        $this->get(route('en.blog.show', $post))
            ->assertOk()
            ->assertSee('Тек қазақша мәтін');
    }

    public function test_category_page_lists_only_its_posts(): void
    {
        $codes = PostCategory::factory()->create(['slug' => 'codes']);
        Post::factory()->create(['post_category_id' => $codes->id, 'title' => ['kk' => 'Код туралы']]);
        Post::factory()->create(['title' => ['kk' => 'Басқа мақала']]);

        $this->get(route('kk.blog.category', $codes))
            ->assertOk()
            ->assertSee('Код туралы')
            ->assertDontSee('Басқа мақала');
    }

    public function test_post_body_is_sanitized(): void
    {
        $post = Post::factory()->create(['body' => ['kk' => '<p>Қауіпсіз</p><script>alert(1)</script>']]);

        $this->get(route('kk.blog.show', $post))
            ->assertOk()
            ->assertSee('Қауіпсіз')
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_draft_and_scheduled_posts_are_not_found(): void
    {
        $draft = Post::factory()->draft()->create();
        $scheduled = Post::factory()->scheduled()->create();

        $this->get(route('kk.blog.show', $draft))->assertNotFound();
        $this->get(route('kk.blog.show', $scheduled))->assertNotFound();
    }

    public function test_old_blog_address_redirects_to_the_list(): void
    {
        $this->get('/blog')->assertMovedPermanently()->assertRedirect('/blogs');
        $this->get('/ru/blog')->assertMovedPermanently()->assertRedirect('/ru/blogs');
    }
}
