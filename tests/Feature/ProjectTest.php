<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_requester_can_create_a_project(): void
    {
        $requester = User::factory()->create(['role' => 0]);
        $material = Material::factory()->create(['name' => 'PLA']);

        $response = $this->actingAs($requester)->post(route('projects.store'), [
            'name' => 'Cosplay armor',
            'measurements' => '200 x 100 x 40 cm',
            'material_id' => $material->id,
        ]);

        $response->assertSessionHas('success', 'Project aanvraag verstuurd.');
        $this->assertDatabaseHas('projects', [
            'name' => 'Cosplay armor',
            'measurements' => '200 x 100 x 40 cm',
            'material_id' => $material->id,
            'requester_id' => $requester->id,
        ]);
    }

    public function test_project_fields_are_required(): void
    {
        $requester = User::factory()->create(['role' => 0]);

        $response = $this->actingAs($requester)->post(route('projects.store'), []);
        $response->assertSessionHasErrors(['name', 'measurements', 'material_id']);
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_project_material_must_exist(): void
    {
        $requester = User::factory()->create(['role' => 0]);

        $response = $this->actingAs($requester)->post(route('projects.store'), [
            'name' => 'Cosplay Helm',
            'measurements' => '120 x 80 cm',
            'material_id' => 999,
        ]);

        $response->assertSessionHasErrors('material_id');
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_guest_cannot_create_a_project(): void
    {
        $material = Material::factory()->create(['name' => 'PLA']);

        $response = $this->post(route('projects.store'), [
            'name' => 'Cosplay Helm',
            'measurements' => '120 x 80 cm',
            'material_id' => $material->id,
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('projects', 0);
    }

    public function test_non_requester_cannot_create_a_project(): void
    {
        $admin = User::factory()->create(['role' => 2]);
        $material = Material::factory()->create(['name' => 'PLA']);

        $response = $this->actingAs($admin)->post(route('projects.store'), [
            'name' => 'Cosplay armor',
            'measurements' => '120 x 80 cm',
            'material_id' => $material->id,
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('projects', 0);
    }
}
