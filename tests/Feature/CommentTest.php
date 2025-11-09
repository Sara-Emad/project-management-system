<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CommentTest extends TestCase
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
     * Test user can create comment on task.
     */
    public function test_user_can_create_comment_on_task(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');
        $token = $user->createToken('test-token')->plainTextToken;

        $task = Task::factory()->create();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/tasks/' . $task->id . '/comments', [
                'body' => 'This is a test comment',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'body',
                    'user_id',
                ],
            ]);

        $this->assertDatabaseHas('comments', [
            'commentable_type' => Task::class,
            'commentable_id' => $task->id,
            'user_id' => $user->id,
            'body' => 'This is a test comment',
        ]);
    }

    /**
     * Test user can create comment on project.
     */
    public function test_user_can_create_comment_on_project(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');
        $token = $user->createToken('test-token')->plainTextToken;

        $project = Project::factory()->create();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/projects/' . $project->id . '/comments', [
                'body' => 'This is a test comment on project',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'body',
                    'user_id',
                ],
            ]);

        $this->assertDatabaseHas('comments', [
            'commentable_type' => Project::class,
            'commentable_id' => $project->id,
            'user_id' => $user->id,
            'body' => 'This is a test comment on project',
        ]);
    }

    /**
     * Test user can view comments on task.
     */
    public function test_user_can_view_comments_on_task(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');
        $token = $user->createToken('test-token')->plainTextToken;

        $task = Task::factory()->create();
        Comment::factory()->count(3)->create([
            'commentable_type' => Task::class,
            'commentable_id' => $task->id,
        ]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/tasks/' . $task->id . '/comments');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'body',
                        'user_id',
                    ],
                ],
            ]);
    }
}

