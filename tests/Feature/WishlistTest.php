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
}
