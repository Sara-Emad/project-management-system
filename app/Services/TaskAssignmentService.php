<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TaskAssignmentService
{
    /**
     * Assign a task to a user with validation.
     *
     * @param  Task  $task
     * @param  User  $user
     * @return bool
     * @throws \Exception
     */
    public function assignTask(Task $task, User $user): bool
    {
        // Validate user exists
        if (!$user->exists) {
            throw new \InvalidArgumentException('User does not exist.');
        }

        // Validate task exists
        if (!$task->exists) {
            throw new \InvalidArgumentException('Task does not exist.');
        }

        // Validate user is not already assigned to this task
        if ($task->assigned_to === $user->id) {
            throw new \InvalidArgumentException('User is already assigned to this task.');
        }

        // Validate user has access to the project
        $project = $task->project;
        if (!$project) {
            throw new \InvalidArgumentException('Task project not found.');
        }

        // Check if user can be assigned (basic validation)
        // In a real scenario, you might check if user is part of the project team
        if (!$this->canAssignToUser($user, $project)) {
            throw new \InvalidArgumentException('User cannot be assigned to tasks in this project.');
        }

        try {
            DB::beginTransaction();

            $task->assigned_to = $user->id;
            $task->save();

            DB::commit();

            Log::info('Task assigned successfully', [
                'task_id' => $task->id,
                'user_id' => $user->id,
            ]);

            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to assign task', [
                'task_id' => $task->id,
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Validate if a user can be assigned to a task in a project.
     *
     * @param  User  $user
     * @param  Project  $project
     * @return bool
     */
    protected function canAssignToUser(User $user, Project $project): bool
    {
        // Basic validation: user must exist and be active
        // You can extend this to check project membership, roles, etc.
        return $user->exists;
    }

    /**
     * Validate task assignment data.
     *
     * @param  array  $data
     * @return array
     * @throws \InvalidArgumentException
     */
    public function validateAssignmentData(array $data): array
    {
        $validated = [];

        if (isset($data['task_id'])) {
            $task = Task::find($data['task_id']);
            if (!$task) {
                throw new \InvalidArgumentException('Task not found.');
            }
            $validated['task'] = $task;
        } else {
            throw new \InvalidArgumentException('Task ID is required.');
        }

        if (isset($data['user_id'])) {
            $user = User::find($data['user_id']);
            if (!$user) {
                throw new \InvalidArgumentException('User not found.');
            }
            $validated['user'] = $user;
        } else {
            throw new \InvalidArgumentException('User ID is required.');
        }

        return $validated;
    }
}

