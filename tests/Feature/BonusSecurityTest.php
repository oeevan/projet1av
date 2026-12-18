<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BonusSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_account_is_never_admin(): void
    {
        $this->get('/register')->assertOk()->assertSee('Créer mon compte');

        $this->post('/register', [
            'name' => 'Bob',
            'email' => 'bob@wishflix.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_admin' => 1,
        ])->assertRedirect('/');

        $this->assertFalse((bool) User::where('email', 'bob@wishflix.com')->first()->is_admin);
    }

    public function test_game_policy_and_403_page(): void
    {
        $game = Game::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->get("/games/{$game->id}/edit")->assertForbidden()->assertSee('Retourner au catalogue');
        $this->put("/games/{$game->id}", [])->assertForbidden();
        $this->delete("/games/{$game->id}")->assertForbidden();
        $this->assertModelExists($game);
    }
}
