<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_add_a_game(): void
    {
        $game = Game::factory()->create();

        $this->post("/wishlist/{$game->id}")->assertRedirect('/login');
        $this->assertDatabaseEmpty('game_user');
    }

    public function test_player_adds_a_game_only_once(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        $this->actingAs($user)->post("/wishlist/{$game->id}")->assertSessionHas('success');
        $this->actingAs($user)->post("/wishlist/{$game->id}")->assertSessionHas('success');

        $this->assertSame([$game->id], $user->wishlist()->pluck('games.id')->all());
        $this->actingAs($user)->get("/game/{$game->slug}")->assertSee('Dans votre wishlist');
    }

    public function test_a_game_in_a_wishlist_can_be_deleted(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $game = Game::factory()->create();
        $admin->wishlist()->attach($game);

        $this->actingAs($admin)->delete("/games/{$game->id}")->assertRedirect('/');
        $this->assertDatabaseEmpty('game_user');
    }

    public function test_wishlist_page_shows_only_my_games_and_removes_them(): void
    {
        $user = User::factory()->create();
        [$mine, $other] = Game::factory()->count(2)->create();
        $user->wishlist()->attach($mine);

        $this->get('/wishlist')->assertRedirect('/login');
        $this->actingAs($user)->get('/wishlist')->assertOk()->assertSee($mine->title)->assertDontSee($other->title);

        $this->actingAs($user)->delete("/wishlist/{$mine->id}")->assertSessionHas('success');
        $this->actingAs($user)->get('/wishlist')->assertSee('Votre wishlist est vide.');
    }

    public function test_catalog_shows_wishlist_state_only_when_connected(): void
    {
        $user = User::factory()->create();
        $game = Game::factory()->create();

        $this->get('/')->assertDontSee('Dans ma wishlist')->assertDontSee("/wishlist/{$game->id}", false);

        $user->wishlist()->attach($game);
        $this->actingAs($user)->get('/')->assertSee('Dans ma wishlist');
    }
}
