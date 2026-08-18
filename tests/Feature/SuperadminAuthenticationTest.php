<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperadminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_superadmin_login_page_is_available_on_a_central_domain(): void
    {
        $this->withoutVite()
            ->get('http://localhost/superadmin/login')
            ->assertOk()
            ->assertSee('Superadmin sign in');
    }

    public function test_superadmin_tenant_management_requires_authentication(): void
    {
        $this->get('http://localhost/superadmin/tenants')
            ->assertRedirect('http://localhost/superadmin/login');
    }

    public function test_a_central_user_can_sign_in_and_sign_out_of_the_superadmin_area(): void
    {
        $user = User::factory()->create([
            'email' => 'superadmin@example.test',
            'password' => 'password',
        ]);

        $this->post('http://localhost/superadmin/login', [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertRedirect('http://localhost/superadmin/tenants');

        $this->assertAuthenticatedAs($user);

        $this->post('http://localhost/superadmin/logout')
            ->assertRedirect('http://localhost/superadmin/login');

        $this->assertGuest();
    }
}
