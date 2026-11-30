<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_index_lists_only_visible_posts(): void
    {
        Post::factory()->create(['title' => 'Жарияланған мақала']);
        Post::factory()->draft()->create(['title' => 'Черновик мақала']);
        Post::factory()->scheduled()->create(['title' => 'Болашақ мақала']);

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('Жарияланған мақала')
            ->assertDontSee('Черновик мақала')
            ->assertDontSee('Болашақ мақала');
    }

    public function test_published_post_is_shown_by_slug(): void
    {
        $post = Post::factory()->create(['body' => '<p>Мақала мәтіні</p>']);

        $this->get(route('blog.show', $post))
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee('Мақала мәтіні');
    }

    public function test_post_body_is_sanitized(): void
    {
        $post = Post::factory()->create(['body' => '<p>Қауіпсіз</p><script>alert(1)</script>']);

        $this->get(route('blog.show', $post))
            ->assertOk()
            ->assertSee('Қауіпсіз')
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_draft_and_scheduled_posts_are_not_found(): void
    {
        $draft = Post::factory()->draft()->create();
        $scheduled = Post::factory()->scheduled()->create();

        $this->get(route('blog.show', $draft))->assertNotFound();
        $this->get(route('blog.show', $scheduled))->assertNotFound();
    }
}
