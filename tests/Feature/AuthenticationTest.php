<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * The ERP database (SQL Server stored procedures) is not available in CI,
 * so these tests cover the web layer: access control, CSRF-safe logout, and brute-force protection.
 */
class AuthenticationTest extends TestCase
{
    public function test_login_page_is_reachable(): void
    {
        $this->get('/login')->assertOk()->assertSee('password', false);
    }

    public function test_guests_are_redirected_from_protected_pages(): void
    {
        foreach (['/dashboard', '/material/issued', '/material/received', '/material/stock'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_login_requires_username_and_password(): void
    {
        $this->from('/login')->post('/login', [])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'someone', 'password' => 'wrong'])->assertStatus(302);
        }

        $this->post('/login', ['email' => 'someone', 'password' => 'wrong'])->assertStatus(429);
    }

    public function test_logout_only_accepts_post(): void
    {
        $this->get('/logout')->assertStatus(405);
        $this->post('/logout')->assertRedirect(route('login'));
    }

    public function test_logged_in_user_is_sent_to_dashboard_from_login_page(): void
    {
        $this->withSession(['user' => ['UserId' => 1, 'NamaUser' => 'Demo']])
            ->get('/login')
            ->assertRedirect(route('dashboard'));
    }
}
