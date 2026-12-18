<?php
namespace App\Providers;

use App\Events\TaskCreated;
use App\Listeners\NotifyAssignee;
use App\Models\Task;
use App\Observers\TaskObserver;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Task::observe(TaskObserver::class);
       
        
    }
}
