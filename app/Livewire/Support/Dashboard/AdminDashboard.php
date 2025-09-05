<?php

namespace App\Livewire\Support\Dashboard;

use App\Models\Project\Project;
use App\Models\tasks\Task;
use Livewire\Component;
use Livewire\WithPagination;

class AdminDashboard extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.support.dashboard.admin-dashboard', [
            'allTasksCount' => Task::count(),
            'todoTasksCount' => Task::where('status', 0)->count(),
            'inProgressTasksCount' => Task::where('status', 1)->count(),
            'completedTasksCount' => Task::where('status', 2)->count(),
            'pendingTasks' => Task::where('status', 1)->paginate(7),
            'projectsCount' => Project::count(),
            'completedProjectsCount' => Project::where('status', 6)->count(),
            'onGoingProjects' => Project::where('status', 1)->paginate(7),
            'expiredProjectsCount' => Project::where('end_date', '<', now())->count()
        ]);
    }
}
