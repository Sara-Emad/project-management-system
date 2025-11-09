<?php

namespace App\Http\Controllers;

use App\Http\Requests\Project\StoreProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Models\Project;
use App\Services\ProjectCacheService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(
        protected ProjectCacheService $cacheService
    ) {}

    /**
     * Display a listing of projects.
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['search', 'created_by', 'start_date_from', 'start_date_to']);

        $projects = $this->cacheService->getCachedProjects($filters);

        return response()->json([
            'message' => 'Projects retrieved successfully',
            'data' => $projects,
        ], 200);
    }

    /**
     * Store a newly created project (admin only).
     */
    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'created_by' => $request->user()->id,
        ]);

        $project->load('creator');

        // Clear cache
        $this->cacheService->clearAllCache();

        return response()->json([
            'message' => 'Project created successfully',
            'data' => $project,
        ], 201);
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project): JsonResponse
    {
        $project->load(['creator', 'tasks.assignee', 'comments.user']);

        return response()->json([
            'message' => 'Project retrieved successfully',
            'data' => $project,
        ], 200);
    }

    /**
     * Update the specified project (admin only).
     */
    public function update(UpdateProjectRequest $request, Project $project): JsonResponse
    {
        $project->update($request->validated());
        $project->load('creator');

        // Clear cache
        $this->cacheService->clearAllCache();

        return response()->json([
            'message' => 'Project updated successfully',
            'data' => $project,
        ], 200);
    }

    /**
     * Remove the specified project (admin only).
     */
    public function destroy(Project $project): JsonResponse
    {
        $project->delete();

        // Clear cache
        $this->cacheService->clearAllCache();

        return response()->json([
            'message' => 'Project deleted successfully',
        ], 200);
    }
}

