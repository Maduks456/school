<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ThemeModeTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_home_uses_slopstrap_dark_theme(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('class="slop-body"', false)
            ->assertSee('slopstrap/slopstrap.css')
            ->assertSee('class="slop-card welcome-card"', false);
    }

    public function test_login_page_uses_dark_slopstrap_theme(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('class="slop-body"', false)
            ->assertSee('slopstrap/slopstrap.css')
            ->assertSee('slop-grid-bg')
            ->assertSee('class="slop-pill"', false)
            ->assertSee('class="slop-card auth-card"', false);
    }

    public function test_authenticated_home_page_uses_slopstrap_dark_theme(): void
    {
        $this->seed();

        $admin = User::where('email', 'A_Ozola@gmail.com')->firstOrFail();

        $this->actingAs($admin)
            ->get('/')
            ->assertOk()
            ->assertSee('class="slop-body"', false)
            ->assertSee('slopstrap/slopstrap.css')
            ->assertSee('class="slop-btn slop-btn-primary"', false)
            ->assertSee('class="slop-card welcome-card"', false);
    }
}
