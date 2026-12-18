<?php

namespace Tests\Feature;

use App\Models\Game;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_script_in_a_title_is_displayed_as_text(): void
    {
        $payload = "<script>alert('XSS')</script>";
        $game = Game::factory()->create(['title' => $payload, 'slug' => 'piege']);

        foreach (['/', "/game/{$game->slug}"] as $url) {
            $this->get($url)->assertDontSee($payload, false)->assertSee($payload);
        }
    }

    public function test_search_is_not_injectable(): void
    {
        Game::factory()->count(3)->create();

        $this->get('/?search='.urlencode("' OR 1=1 -- x"))
            ->assertOk()
            ->assertViewHas('games', fn ($games) => $games->total() === 0);
    }

    public function test_demo_route_is_gone(): void
    {
        $this->get('/debug/recherche')->assertNotFound();
    }
}
