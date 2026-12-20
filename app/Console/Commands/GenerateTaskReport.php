<?php
namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class GenerateTaskReport extends Command
{
    protected $signature = 'tasks:report {--project_id= : ID проєкту для фільтрації}';
    protected $description = 'Показати таблицю завдань із можливістю фільтрації за проєктом';

    public function handle(): int
    {
        $projectId = $this->option('project_id');
        if ($projectId !== null && (!ctype_digit((string) $projectId) || (int) $projectId < 1)) {
            $this->error('project_id має бути додатним цілим числом.');
            return self::FAILURE;
        }

        $tasks = Task::query()
            ->when($projectId !== null, fn ($query) => $query->where('project_id', (int) $projectId))
            ->orderBy('id')->get();

        if ($tasks->isEmpty()) {
            $this->warn('Завдань не знайдено.');
            return self::SUCCESS;
        }

        $this->info('Знайдено завдань: '.$tasks->count());
        $this->table(['ID', 'Назва', 'Статус', 'Дедлайн'],
            $tasks->map(fn (Task $task) => [
                $task->id, $task->title, $task->status,
                $task->due_date?->format('Y-m-d H:i') ?? 'Не встановлено',
            ])->all());
        return self::SUCCESS;
    }
}
