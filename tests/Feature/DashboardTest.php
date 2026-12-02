<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_admins_can_visit_the_dashboard()
    {
        $user = User::factory()->create([
            'role' => 2,
        ]);
        $this->actingAs($user);

        $response = $this->get(route('admin'));
        $response->assertOk();
    }
    public function test_authenticated_contractors_can_visit_the_dashboard()
    {
        $user = User::factory()->create([
            'role' => 1,
        ]);
        $this->actingAs($user);

        $response = $this->get(route('contractor'));
        $response->assertOk();
    }
    public function test_authenticated_requesters_can_visit_the_dashboard()
    {
        $user = User::factory()->create([
            'role' => 0,
        ]);
        $this->actingAs($user);

        $response = $this->get(route('requester'));
        $response->assertOk();
    }

    public function test_authenticated_admins_cannot_visit_the_contractor_dashboard()
    {
        $user = User::factory()->create([
            'role' => 2, // Assuming role 2 is admin
        ]);
        $this->actingAs($user);

        $response = $this->get(route('contractor'));
        $response->assertForbidden();
    }
    public function test_authenticated_admins_cannot_visit_the_requester_dashboard()
    {
        $user = User::factory()->create([
            'role' => 2,
        ]);
        $this->actingAs($user);

        $response = $this->get(route('requester'));
        $response->assertForbidden();
    }
    public function test_authenticated_contractors_cannot_visit_the_admin_dashboard()
    {
        $user = User::factory()->create([
            'role' => 1,
        ]);
        $this->actingAs($user);

        $response = $this->get(route('admin'));
        $response->assertForbidden();
    }
    public function test_authenticated_contractors_cannot_visit_the_requester_dashboard()
    {
        $user = User::factory()->create([
            'role' => 1,
        ]);
        $this->actingAs($user);

        $response = $this->get(route('requester'));
        $response->assertForbidden();
    }

    public function test_authenticated_requesters_cannot_visit_the_admin_dashboard()
    {
        $user = User::factory()->create([
            'role' => 0,
        ]);
        $this->actingAs($user);

        $response = $this->get(route('admin'));
        $response->assertForbidden();
    }
    public function test_authenticated_requesters_cannot_visit_the_contractor_dashboard()
    {
        $user = User::factory()->create([
            'role' => 0,
        ]);
        $this->actingAs($user);

        $response = $this->get(route('contractor'));
        $response->assertForbidden();
    }
}
