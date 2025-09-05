<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->delete();

        //Programmer and super-admin Roles:
        $roles = [
            [
                'title' => 'programmer',
                'persian_name' => 'توسعه دهنده',
                'description' => 'پشتیبان فنی و توسعه دهنده سایت',
                'status' => 1
            ],
            [
                'title' => 'super-admin',
                'persian_name' => 'مدیر سایت',
                'description' => 'مدیریت و صاحب سایت',
                'status' => 1
            ]
        ];

        DB::table('roles')->insert($roles);

        $role = Role::where('title', 'super-admin')->first();
        $user = User::where('user_type', 2)->first();
        $user->roles()->sync($role->id);
    }
}
