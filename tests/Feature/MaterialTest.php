<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaterialTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_admin_can_create_a_material(): void
    {
        $admin = User::factory()->create(['role' => 2]);

        $response = $this->actingAs($admin)->post(route('materials.store'), [
            'name' => 'PLA',
        ]);

        $response->assertSessionHas('success', 'Materiaal aangemaakt.');
        $this->assertDatabaseHas('materials', ['name' => 'PLA']);
    }

    public function test_material_name_is_required(): void
    {
        $admin = User::factory()->create(['role' => 2]);

        $response = $this->actingAs($admin)->post(route('materials.store'), []);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('materials', 0);
    }

    public function test_material_name_must_not_exceed_255_characters(): void
    {
        $admin = User::factory()->create(['role' => 2]);

        $response = $this->actingAs($admin)->post(route('materials.store'), [
            'name' => str_repeat('a', 256),
        ]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseCount('materials', 0);
    }

    public function test_guest_cannot_create_a_material(): void
    {
        $response = $this->post(route('materials.store'), ['name' => 'PLA']);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('materials', 0);
    }

    public function test_non_admin_cannot_create_a_material(): void
    {
        $requester = User::factory()->create(['role' => 0]);

        $response = $this->actingAs($requester)->post(route('materials.store'), [
            'name' => 'PLA',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('materials', 0);
    }
}
