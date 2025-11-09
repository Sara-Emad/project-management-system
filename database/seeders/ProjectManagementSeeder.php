<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 3 admins
        $admins = User::factory(3)->create([
            'role' => 'admin',
        ]);
        foreach ($admins as $admin) {
            $admin->assignRole('admin');
        }

        // Create 3 managers
        $managers = User::factory(3)->create([
            'role' => 'manager',
        ]);
        foreach ($managers as $manager) {
            $manager->assignRole('manager');
        }

        // Create 5 regular users
        $users = User::factory(5)->create([
            'role' => 'user',
        ]);
        foreach ($users as $user) {
            $user->assignRole('user');
        }

        // Combine all users for project creation
        $allUsers = $admins->merge($managers)->merge($users);

        // Create 5 projects (created by admins)
        $projects = collect();
        for ($i = 0; $i < 5; $i++) {
            $projects->push(Project::factory()->create([
                'created_by' => $admins->random()->id,
            ]));
        }

        // Create 10 tasks (assigned to various users)
        $tasks = collect();
        foreach ($projects as $project) {
            $projectTasks = Task::factory(2)->create([
                'project_id' => $project->id,
                'assigned_to' => $allUsers->random()->id,
            ]);
            $tasks = $tasks->merge($projectTasks);
        }

        // Create 10 comments (on projects and tasks)
        $commentables = $projects->merge($tasks);
        for ($i = 0; $i < 10; $i++) {
            $commentable = $commentables->random();
            Comment::factory()->create([
                'commentable_type' => get_class($commentable),
                'commentable_id' => $commentable->id,
                'user_id' => $allUsers->random()->id,
            ]);
        }
    }
}

