<?php

namespace Tests\Feature;

use App\Models\CraftProject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProjectMaterialApiTest extends TestCase
{
    use RefreshDatabase;

    private function createProject(User $user): CraftProject
    {
        return $user->craftProjects()->create([
            'name' => 'Crochet Flower Bouquet',
            'category' => 'crochet',
            'status' => 'in_progress',
            'progress' => 35,
            'start_date' => '2026-10-23',
            'difficulty' => 'beginner',
        ]);
    }

    private function authenticate(User $user): void
    {
        $token = $user->createToken('test-token')->plainTextToken;

        $this->withToken($token);
    }

    private function insertMaterial(
        CraftProject $project,
        string $name
    ): int {
        return DB::table('project_materials')->insertGetId([
            'craft_project_id' => $project->id,
            'name' => $name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function insertFiveMaterials(CraftProject $project): void
    {
        $materials = [
            'Benang katun',
            'Hakpen',
            'Dakron',
            'Jarum',
            'Gunting',
        ];

        foreach ($materials as $name) {
            $this->insertMaterial($project, $name);
        }
    }

    // AC-02: A project cannot have more than five materials.
    public function test_owner_cannot_add_sixth_material(): void
    {
        $user = User::factory()->create();
        $project = $this->createProject($user);

        $this->authenticate($user);
        $this->insertFiveMaterials($project);

        $this->assertDatabaseCount('project_materials', 5);

        $response = $this->postJson(
            "/api/projects/{$project->id}/materials",
            ['name' => 'Safety eyes']
        );

        $response->assertStatus(422)
            ->assertJsonPath(
                'message',
                'Maksimal 5 bahan prioritas per proyek.'
            )
            ->assertJsonValidationErrors('name');

        $this->assertDatabaseCount('project_materials', 5);

        $this->assertDatabaseMissing('project_materials', [
            'craft_project_id' => $project->id,
            'name' => 'Safety eyes',
        ]);
    }

    // AC-01: An owner can add a valid material.
    public function test_owner_can_add_material(): void
    {
        $user = User::factory()->create();
        $project = $this->createProject($user);
        $otherProject = $this->createProject($user);

        $this->authenticate($user);

        // The five-material limit applies to each project.
        $this->insertFiveMaterials($otherProject);

        $response = $this->postJson(
            "/api/projects/{$project->id}/materials",
            ['name' => '  Benang katun  ']
        );

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => ['id', 'name'],
            ])
            ->assertJsonPath('data.name', 'Benang katun');

        $this->assertDatabaseHas('project_materials', [
            'craft_project_id' => $project->id,
            'name' => 'Benang katun',
        ]);

        $this->assertDatabaseCount('project_materials', 6);
    }

    // AC-03: Invalid material names are rejected.
    public function test_invalid_material_name_is_rejected(): void
    {
        $user = User::factory()->create();
        $project = $this->createProject($user);

        $this->authenticate($user);

        $invalidInputs = [
            [],
            ['name' => ''],
            ['name' => '   '],
            ['name' => str_repeat('a', 101)],
            ['name' => 123],
        ];

        foreach ($invalidInputs as $input) {
            $this->postJson(
                "/api/projects/{$project->id}/materials",
                $input
            )->assertStatus(422)
                ->assertJsonValidationErrors('name');
        }

        $this->assertDatabaseCount('project_materials', 0);
    }

    // AC-04: Duplicate names are rejected within a project.
    public function test_duplicate_material_is_rejected(): void
    {
        $user = User::factory()->create();
        $project = $this->createProject($user);

        $this->authenticate($user);
        $this->insertFiveMaterials($project);

        $response = $this->postJson(
            "/api/projects/{$project->id}/materials",
            ['name' => '  Benang katun  ']
        );

        $response->assertStatus(409)
            ->assertJsonPath(
                'message',
                'Bahan sudah ada pada proyek ini.'
            );

        $this->assertDatabaseCount('project_materials', 5);
    }

    // AC-05: Another user's project cannot be accessed.
    public function test_user_cannot_access_another_users_materials(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $project = $this->createProject($owner);

        $this->insertMaterial($project, 'Benang katun');

        $this->authenticate($otherUser);

        $this->getJson(
            "/api/projects/{$project->id}/materials"
        )->assertStatus(404);

        $this->postJson(
            "/api/projects/{$project->id}/materials",
            ['name' => 'Hakpen']
        )->assertStatus(404);

        $this->assertDatabaseCount('project_materials', 1);
    }

    // AC-06: Materials are listed in ascending ID order.
    public function test_owner_can_list_project_materials(): void
    {
        $user = User::factory()->create();

        $project = $this->createProject($user);
        $otherProject = $this->createProject($user);

        $firstId = $this->insertMaterial($project, 'Benang katun');
        $secondId = $this->insertMaterial($project, 'Hakpen');

        $this->insertMaterial($otherProject, 'Gunting');

        $this->authenticate($user);

        $response = $this->getJson(
            "/api/projects/{$project->id}/materials"
        );

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $firstId)
            ->assertJsonPath('data.0.name', 'Benang katun')
            ->assertJsonPath('data.1.id', $secondId)
            ->assertJsonPath('data.1.name', 'Hakpen');
    }

    // AC-07: Authentication is required.
    public function test_guest_cannot_access_materials(): void
    {
        $user = User::factory()->create();
        $project = $this->createProject($user);

        $this->getJson(
            "/api/projects/{$project->id}/materials"
        )->assertStatus(401);

        $this->postJson(
            "/api/projects/{$project->id}/materials",
            ['name' => 'Benang katun']
        )->assertStatus(401);

        $this->assertDatabaseCount('project_materials', 0);
    }
}
