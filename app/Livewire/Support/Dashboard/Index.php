<?php

namespace App\Livewire\Support\Dashboard;

use App\Models\Role;
use Database\Seeders\RoleSeeder;
use Livewire\Component;

class Index extends Component
{

    public function render()
    {
        if (Role::first() === null) {
            $roleSeeder = new RoleSeeder();
            $roleSeeder->run();
        }

        return view('livewire.support.dashboard.index');
    }
}
