<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Auth\Login;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_uses_the_site_template(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Connectez-vous à l’administration')
            ->assertSee('assets/css/style.css', false)
            ->assertSee('class="vs-header', false);
    }

    public function test_staff_can_sign_in_and_wrong_password_is_rejected(): void
    {
        $admin = User::factory()->create(['email' => 'admin@ocdlive.tg', 'role' => UserRole::Admin]);

        Livewire::test(Login::class)
            ->set('data.email', 'admin@ocdlive.tg')
            ->set('data.password', 'mauvais')
            ->call('authenticate')
            ->assertHasErrors(['data.email']);
        $this->assertGuest();

        Livewire::test(Login::class)
            ->set('data.email', 'admin@ocdlive.tg')
            ->set('data.password', 'password')
            ->call('authenticate')
            ->assertHasNoErrors()
            ->assertRedirect();
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_dashboard_renders_for_staff(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);

        // Vérifie aussi que les assets compilés du thème (public/build) sont bien livrés.
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_a_vendor_cannot_enter_the_back_office(): void
    {
        User::factory()->create(['email' => 'ama@example.com', 'role' => UserRole::Vendor]);

        Livewire::test(Login::class)
            ->set('data.email', 'ama@example.com')
            ->set('data.password', 'password')
            ->call('authenticate')
            ->assertHasErrors(['data.email']);
        $this->assertGuest();
    }
}
