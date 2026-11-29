<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LmsFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_login_success()
    {
        $response = $this->postJson('/api/auth/login', [
            'login' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('success', true)
                 ->assertJsonStructure(['data' => ['token', 'user']]);
    }

    public function test_parent_cannot_modify_grades()
    {
        $parentUser = User::where('role', 'parent')->first();

        $response = $this->actingAs($parentUser, 'sanctum')->postJson('/api/grades', [
            'student_id' => 1,
            'class_id' => 1,
            'subject_id' => 1,
            'category' => 'tugas',
            'score' => 100,
        ]);

        $response->assertStatus(403);
    }

    public function test_teacher_can_fetch_materials()
    {
        $teacherUser = User::where('role', 'teacher')->first();

        $response = $this->actingAs($teacherUser, 'sanctum')->getJson('/api/materials');
        $response->assertStatus(200)
                 ->assertJsonPath('success', true);
    }
}
