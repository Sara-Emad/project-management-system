<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'manager']);
        Role::create(['name' => 'user']);
    }

    /**
     * Test manager can create task.
     */
    public function test_manager_can_create_task(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('manager');
        $token = $manager->createToken('test-token')->plainTextToken;

        $project = Project::factory()->create();
        $assignee = User::factory()->create();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/projects/' . $project->id . '/tasks', [
                'title' => 'Test Task',
                'description' => 'Test Description',
                'due_date' => now()->addDays(7)->format('Y-m-d'),
                'assigned_to' => $assignee->id,
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'title',
                    'description',
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'project_id' => $project->id,
            'assigned_to' => $assignee->id,
        ]);
    }

    /**
     * Test non-manager cannot create task.
     */
    public function test_non_manager_cannot_create_task(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');
        $token = $user->createToken('test-token')->plainTextToken;

        $project = Project::factory()->create();
        $assignee = User::factory()->create();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/projects/' . $project->id . '/tasks', [
                'title' => 'Test Task',
                'description' => 'Test Description',
                'due_date' => now()->addDays(7)->format('Y-m-d'),
                'assigned_to' => $assignee->id,
            ]);

        $response->assertStatus(403);
    }

    /**
     * Test user can view tasks.
     */
    public function test_user_can_view_tasks(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');
        $token = $user->createToken('test-token')->plainTextToken;

        $project = Project::factory()->create();
        Task::factory()->count(3)->create(['project_id' => $project->id]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/projects/' . $project->id . '/tasks');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'description',
                    ],
                ],
            ]);
    }

    /**
     * Test user can view single task.
     */
    public function test_user_can_view_single_task(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');
        $token = $user->createToken('test-token')->plainTextToken;

        $task = Task::factory()->create();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/tasks/' . $task->id);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'title',
                    'description',
                ],
            ]);
    }

    /**
     * Test manager can update task.
     */
    public function test_manager_can_update_task(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('manager');
        $token = $manager->createToken('test-token')->plainTextToken;

        $task = Task::factory()->create();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/tasks/' . $task->id, [
                'title' => 'Updated Title',
                'status' => 'in-progress',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'title' => 'Updated Title',
                    'status' => 'in-progress',
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Title',
            'status' => 'in-progress',
        ]);
    }

    /**
     * Test manager can delete task.
     */
    public function test_manager_can_delete_task(): void
    {
        $manager = User::factory()->create();
        $manager->assignRole('manager');
        $token = $manager->createToken('test-token')->plainTextToken;

        $task = Task::factory()->create();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/tasks/' . $task->id);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Task deleted successfully',
            ]);

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }
}

