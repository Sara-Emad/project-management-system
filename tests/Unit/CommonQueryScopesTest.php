<?php

namespace Tests\Unit;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommonQueryScopesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test filterByStatus scope for tasks.
     */
    public function test_filter_by_status_scope_for_tasks(): void
    {
        Task::factory()->create(['status' => 'pending']);
        Task::factory()->create(['status' => 'in-progress']);
        Task::factory()->create(['status' => 'done']);

        $pendingTasks = Task::filterByStatus('pending')->get();
        $this->assertCount(1, $pendingTasks);
        $this->assertEquals('pending', $pendingTasks->first()->status);

        $inProgressTasks = Task::filterByStatus('in-progress')->get();
        $this->assertCount(1, $inProgressTasks);
        $this->assertEquals('in-progress', $inProgressTasks->first()->status);
    }

    /**
     * Test filterByStatus scope with null returns all.
     */
    public function test_filter_by_status_scope_with_null_returns_all(): void
    {
        Task::factory()->count(3)->create();

        $allTasks = Task::filterByStatus(null)->get();
        $this->assertCount(3, $allTasks);
    }

    /**
     * Test searchByTitle scope for tasks.
     */
    public function test_search_by_title_scope_for_tasks(): void
    {
        Task::factory()->create(['title' => 'Test Task One']);
        Task::factory()->create(['title' => 'Test Task Two']);
        Task::factory()->create(['title' => 'Another Task']);

        $results = Task::searchByTitle('Test')->get();
        $this->assertCount(2, $results);
        $this->assertTrue($results->every(fn ($task) => str_contains($task->title, 'Test')));
    }

    /**
     * Test searchByTitle scope for projects.
     */
    public function test_search_by_title_scope_for_projects(): void
    {
        Project::factory()->create(['title' => 'Test Project One']);
        Project::factory()->create(['title' => 'Test Project Two']);
        Project::factory()->create(['title' => 'Another Project']);

        $results = Project::searchByTitle('Test')->get();
        $this->assertCount(2, $results);
        $this->assertTrue($results->every(fn ($project) => str_contains($project->title, 'Test')));
    }

    /**
     * Test searchByTitle scope with null returns all.
     */
    public function test_search_by_title_scope_with_null_returns_all(): void
    {
        Task::factory()->count(3)->create();

        $allTasks = Task::searchByTitle(null)->get();
        $this->assertCount(3, $allTasks);
    }

    /**
     * Test combined scopes.
     */
    public function test_combined_scopes(): void
    {
        Task::factory()->create([
            'title' => 'Test Task One',
            'status' => 'pending',
        ]);
        Task::factory()->create([
            'title' => 'Test Task Two',
            'status' => 'in-progress',
        ]);
        Task::factory()->create([
            'title' => 'Another Task',
            'status' => 'pending',
        ]);

        $results = Task::searchByTitle('Test')
            ->filterByStatus('pending')
            ->get();

        $this->assertCount(1, $results);
        $this->assertEquals('Test Task One', $results->first()->title);
        $this->assertEquals('pending', $results->first()->status);
    }
}

