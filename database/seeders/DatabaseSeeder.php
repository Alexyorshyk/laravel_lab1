<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Заповнення бази тестовими даними.
     */
    public function run(): void
    {
        // Створюємо трьох користувачів.
        $users = User::factory(3)->create();

        foreach ($users as $owner) {
            // Для кожного користувача створюємо два проєкти.
            Project::factory(2)
                ->for($owner)
                ->create()
                ->each(function (Project $project) use ($users) {
                    // Для кожного проєкту створюємо п’ять завдань.
                    Task::factory(5)
                        ->create([
                            'project_id' => $project->id,
                            'author_id' => $project->user_id,
                            'assigned_to' => $users->random()->id,
                        ])
                        ->each(function (Task $task) use ($users) {
                            // Для кожного завдання створюємо 2–3 коментарі.
                            foreach (range(1, random_int(2, 3)) as $_) {
                                Comment::factory()->create([
                                    'task_id' => $task->id,
                                    'user_id' => $users->random()->id,
                                ]);
                            }
                        });
                });
        }
    }
}