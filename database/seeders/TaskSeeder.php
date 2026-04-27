<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $categories = Category::all();

        if ($users->isEmpty() || $categories->isEmpty()) {
            return;
        }

        $tasks = [
            ['title' => 'Complete project proposal', 'description' => 'Finish the Q2 project proposal document', 'status' => 'completed', 'category' => 'Work'],
            ['title' => 'Review code changes', 'description' => 'Review pull request #42', 'status' => 'in_progress', 'category' => 'Work'],
            ['title' => 'Team standup meeting', 'description' => 'Weekly team standup', 'status' => 'pending', 'category' => 'Meeting'],
            ['title' => 'Learn React hooks', 'description' => 'Complete React hooks tutorial', 'status' => 'pending', 'category' => 'Learning'],
            ['title' => 'Buy groceries', 'description' => 'Get milk, eggs, bread', 'status' => 'pending', 'category' => 'Shopping'],
            ['title' => 'Gym workout', 'description' => 'Morning gym session', 'status' => 'completed', 'category' => 'Health'],
            ['title' => 'Pay utility bills', 'description' => 'Pay electricity and water bills', 'status' => 'pending', 'category' => 'Finance'],
            ['title' => 'Clean the house', 'description' => 'Vacuum and mop floors', 'status' => 'pending', 'category' => 'Home'],
            ['title' => 'Update resume', 'description' => 'Add latest project experience', 'status' => 'pending', 'category' => 'Personal'],
            ['title' => 'Plan weekend trip', 'description' => 'Research hiking trails', 'status' => 'pending', 'category' => 'Personal'],
        ];

        foreach ($tasks as $task) {
            $category = $categories->firstWhere('name', $task['category']);
            Task::create([
                'user_id' => $users->random()->id,
                'category_id' => $category?->id ?? $categories->random()->id,
                'title' => $task['title'],
                'description' => $task['description'],
                'status' => $task['status'],
                'due_date' => now()->addDays(rand(1, 14)),
            ]);
        }
    }
}