<?php

namespace App\Livewire\Support\Projects;

use App\Models\Project\Project;
use App\Models\Status;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\On;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Url;
use Livewire\Component;

class ProjectsList extends Component
{
    use LivewireAlert;

    #[Rule('required|integer|in:0,1,2,3,4')]
    public int $status = 0;
    public int $perPage = 6, $projectID;
    #[Url]
    public string $search = "";

    #[On('project_updated')]
    public function render()
    {
        $this->authorize('show-projects');

        $projects = Project::search($this->search)->with(['group', 'medias'])->limit($this->perPage)->get();
        return view('livewire.support.projects.projects-list', [
            'projects' => $projects,
        ]);
    }


    public function showChangeStatusModal(int $id): void
    {
        $this->projectID = $id;

        $this->dispatch('show-changeStatus');
    }

    public function changeStatus(): void
    {
        $this->validateOnly($this->status);
        $project = Project::findOrFail($this->projectID);


        $project->update([
            'status' => $this->status
        ]);
        $status = $project->projectStatus['status'];
        $message = "وضعیت پروژه به $status تغییر یافت.";

        $this->dispatch('card-updated');
        $this->dispatch('hide-changeStatus');

        $this->alert('success', $message, [
            'position' => 'bottom-start',
            'timer' => '4000',
            'customClass' => [
                'title' => 'text-white',
                'popup' => 'bg-success',
            ],
            'timerProgressBar' => true,
            'toast' => true,
        ]);
    }

}
