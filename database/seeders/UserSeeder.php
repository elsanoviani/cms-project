<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $adminRole  = Role::where('name','Admin')->first();
        $editorRole = Role::where('name','Editor')->first();
        $viewerRole = Role::where('name','Viewer')->first();

        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'password' => Hash::make('password'), 'role_id' => $adminRole->id]
        );

        User::firstOrCreate(
            ['email' => 'editor@example.com'],
            ['name' => 'Editor User', 'password' => Hash::make('password'), 'role_id' => $editorRole->id]
        );

        User::firstOrCreate(
            ['email' => 'viewer@example.com'],
            ['name' => 'Viewer User', 'password' => Hash::make('password'), 'role_id' => $viewerRole->id]
        );
    }
}
