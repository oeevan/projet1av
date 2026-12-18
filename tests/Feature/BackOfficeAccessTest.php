<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BackOfficeAccessTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = ['/games/create', '/categories', '/platforms'];

    public function test_guest_is_redirected_to_login(): void
    {
        foreach (self::PAGES as $page) {
            $this->get($page)->assertRedirect('/login');
        }
    }

    public function test_player_is_forbidden(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (self::PAGES as $page) {
            $this->get($page)->assertForbidden();
        }

        $this->post('/games', [])->assertForbidden();
        $this->get('/')->assertOk()->assertDontSee('Nouveau jeu');
    }

    public function test_admin_has_access(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        foreach (self::PAGES as $page) {
            $this->get($page)->assertOk();
        }

        $this->get('/')->assertSee('Nouveau jeu');
    }

    public function test_is_admin_is_not_mass_assignable(): void
    {
        $this->assertFalse(in_array('is_admin', (new User)->getFillable(), true));
    }
}
