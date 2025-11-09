<?php

namespace App\Http\Controllers;

use App\Http\Requests\Comment\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of comments for a task.
     */
    public function index(Request $request, Task $task): JsonResponse
    {
        $comments = $task->comments()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Comments retrieved successfully',
            'data' => $comments,
        ], 200);
    }

    /**
     * Store a newly created comment on a task.
     */
    public function store(StoreCommentRequest $request, Task $task): JsonResponse
    {
        $comment = $task->comments()->create([
            'body' => $request->body,
            'user_id' => $request->user()->id,
        ]);

        $comment->load('user');

        return response()->json([
            'message' => 'Comment created successfully',
            'data' => $comment,
        ], 201);
    }

    /**
     * Store a newly created comment on a project.
     */
    public function storeOnProject(StoreCommentRequest $request, Project $project): JsonResponse
    {
        $comment = $project->comments()->create([
            'body' => $request->body,
            'user_id' => $request->user()->id,
        ]);

        $comment->load('user');

        return response()->json([
            'message' => 'Comment created successfully',
            'data' => $comment,
        ], 201);
    }
}

