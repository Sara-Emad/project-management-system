<?php

namespace Tests\Unit;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Services\TaskAssignmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskAssignmentServiceTest extends TestCase
{
    use RefreshDatabase;

    protected TaskAssignmentService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new TaskAssignmentService();
    }

    /**
     * Test assign task successfully.
     */
    public function test_assign_task_successfully(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->create();
        $newUser = User::factory()->create();

        $result = $this->service->assignTask($task, $newUser);

        $this->assertTrue($result);
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'assigned_to' => $newUser->id,
        ]);
    }

    /**
     * Test assign task throws exception for invalid user.
     */
    public function test_assign_task_throws_exception_for_invalid_user(): void
    {
        $task = Task::factory()->create();
        $invalidUser = new User();

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('User does not exist.');

        $this->service->assignTask($task, $invalidUser);
    }

    /**
     * Test assign task throws exception for invalid task.
     */
    public function test_assign_task_throws_exception_for_invalid_task(): void
    {
        $user = User::factory()->create();
        $invalidTask = new Task();

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Task does not exist.');

        $this->service->assignTask($invalidTask, $user);
    }

    /**
     * Test assign task throws exception when user already assigned.
     */
    public function test_assign_task_throws_exception_when_user_already_assigned(): void
    {
        $user = User::factory()->create();
        $task = Task::factory()->create(['assigned_to' => $user->id]);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('User is already assigned to this task.');

        $this->service->assignTask($task, $user);
    }

    /**
     * Test validate assignment data successfully.
     */
    public function test_validate_assignment_data_successfully(): void
    {
        $task = Task::factory()->create();
        $user = User::factory()->create();

        $result = $this->service->validateAssignmentData([
            'task_id' => $task->id,
            'user_id' => $user->id,
        ]);

        $this->assertArrayHasKey('task', $result);
        $this->assertArrayHasKey('user', $result);
        $this->assertEquals($task->id, $result['task']->id);
        $this->assertEquals($user->id, $result['user']->id);
    }

    /**
     * Test validate assignment data throws exception for missing task_id.
     */
    public function test_validate_assignment_data_throws_exception_for_missing_task_id(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Task ID is required.');

        $this->service->validateAssignmentData([
            'user_id' => 1,
        ]);
    }

    /**
     * Test validate assignment data throws exception for missing user_id.
     */
    public function test_validate_assignment_data_throws_exception_for_missing_user_id(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('User ID is required.');

        $this->service->validateAssignmentData([
            'task_id' => 1,
        ]);
    }
}

