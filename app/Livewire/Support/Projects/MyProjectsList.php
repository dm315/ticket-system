<?php

namespace App\Livewire\Support\Projects;

use App\Models\Group;
use App\Models\Project\Project;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Attributes\On;
use Livewire\Attributes\Rule;
use Livewire\Attributes\Url;
use Livewire\Component;

class MyProjectsList extends Component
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

        $userGroups = Group::where('group_leader_id', auth()->id())->with(['projects', 'groupLeader'])->get();
        $projects = $userGroups->mapWithKeys(function (Group $group){
            return $group->projects()->search($this->search)->limit($this->perPage)->get();
        });

//        dd($projects);

        return view('livewire.support.projects.my-projects-list', [
            'projects' => $projects->all(),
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
        $title = $project->projectStatus['status'];
        $message = "وضعیت پروژه به $title تغییر یافت.";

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
