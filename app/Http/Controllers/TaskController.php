<?php

namespace App\Http\Controllers;

use App\Events\TaskAssigned;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskAssignmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(
        protected TaskAssignmentService $assignmentService
    ) {}

    /**
     * Display a listing of tasks for a project.
     */
    public function index(Request $request, Project $project): JsonResponse
    {
        $tasks = Task::where('project_id', $project->id)
            ->with(['assignee', 'project'])
            ->filterByStatus($request->status)
            ->searchByTitle($request->search)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Tasks retrieved successfully',
            'data' => $tasks,
        ], 200);
    }

    /**
     * Store a newly created task (manager only).
     */
    public function store(StoreTaskRequest $request, Project $project): JsonResponse
    {
        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 'pending',
            'due_date' => $request->due_date,
            'project_id' => $project->id,
            'assigned_to' => $request->assigned_to,
        ]);

        $task->load(['assignee', 'project']);

        // Dispatch TaskAssigned event
        if ($task->assignee) {
            event(new TaskAssigned($task, $task->assignee, $request->user()));
        }

        return response()->json([
            'message' => 'Task created successfully',
            'data' => $task,
        ], 201);
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task): JsonResponse
    {
        $task->load(['project', 'assignee', 'comments.user']);

        return response()->json([
            'message' => 'Task retrieved successfully',
            'data' => $task,
        ], 200);
    }

    /**
     * Update the specified task (manager or assigned user only).
     */
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $oldAssigneeId = $task->assigned_to;
        
        $task->update($request->validated());
        $task->load(['assignee', 'project']);

        // Dispatch TaskAssigned event if assigned_to changed
        if ($request->has('assigned_to') && $oldAssigneeId !== $task->assigned_to && $task->assignee) {
            event(new TaskAssigned($task, $task->assignee, $request->user()));
        }

        return response()->json([
            'message' => 'Task updated successfully',
            'data' => $task,
        ], 200);
    }

    /**
     * Remove the specified task (manager only).
     */
    public function destroy(Task $task): JsonResponse
    {
        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully',
        ], 200);
    }
}

