<?php
namespace App\Console\Commands;

use App\Events\TaskCreated;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class CreateTaskInteractive extends Command
{
    protected $signature = 'tasks:create-interactive';
    protected $description = 'Інтерактивне створення завдання';

    public function handle(): int
    {
        $title = trim((string) $this->ask('Назва завдання'));
        if ($title === '' || mb_strlen($title) > 255) {
            $this->error('Назва обов’язкова і має містити не більше 255 символів.');
            return self::FAILURE;
        }
        $description = trim((string) $this->ask('Опис (можна пропустити)', ''));
        $projectId = trim((string) $this->ask('ID проєкту'));
        if (!ctype_digit($projectId) || !Project::whereKey((int) $projectId)->exists()) {
            $this->error('Проєкт не знайдено.');
            return self::FAILURE;
        }
        $project = Project::findOrFail((int) $projectId);
        $dueInput = trim((string) $this->ask('Дедлайн YYYY-MM-DD (можна пропустити)', ''));
        $dueDate = null;
        if ($dueInput !== '') {
            try {
                $date = Carbon::createFromFormat('!Y-m-d', $dueInput);
                if (!$date || $date->format('Y-m-d') !== $dueInput || $date->lt(today())) {
                    throw new \InvalidArgumentException('Invalid date');
                }
                $dueDate = $date->toDateString();
            } catch (\Throwable $e) {
                $this->error('Введіть коректну дату YYYY-MM-DD, не раніше сьогодні.');
                return self::FAILURE;
            }
        }
        $assigneeInput = trim((string) $this->ask('ID виконавця (можна пропустити)', ''));
        $assigneeId = null;
        if ($assigneeInput !== '') {
            if (!ctype_digit($assigneeInput) || !User::whereKey((int) $assigneeInput)->exists()) {
                $this->error('Виконавця не знайдено.');
                return self::FAILURE;
            }
            $assigneeId = (int) $assigneeInput;
        }
        $status = $this->choice('Статус', ['new', 'in_progress', 'done'], 0);
        if (!$this->confirm('Зберегти завдання?', true)) {
            $this->warn('Створення скасовано.');
            return self::SUCCESS;
        }

        $task = Task::create([
            'title' => $title,
            'description' => $description === '' ? null : $description,
            'project_id' => $project->id,
            'author_id' => $project->user_id,
            'assigned_to' => $assigneeId,
            'due_date' => $dueDate,
            'status' => $status,
        ]);
        // Observer реагує на Task::create автоматично; подію з лабораторної №9 надсилаємо явно.
        TaskCreated::dispatch($task);
        $this->info('Завдання успішно створено. ID: '.$task->id);
        return self::SUCCESS;
    }
}
