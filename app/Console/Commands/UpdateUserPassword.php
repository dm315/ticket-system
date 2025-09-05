<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\Console\Command\Command as CommandAlias;

class UpdateUserPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:update-password {id} {password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update the password for a specific user by their ID';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userId = $this->argument('id');
        $newPassword = $this->argument('password');

        try {
            $user = User::findOrFail($userId);

            $user->password = Hash::make($newPassword);

            $user->save();

            $this->info("Password for user with (ID: {$user->id}) has been updated successfully.");

            return CommandAlias::SUCCESS;

        } catch (ModelNotFoundException $e) {
            $this->error("User with ID '{$userId}' not found.");

            return CommandAlias::FAILURE;
        }
    }
}
