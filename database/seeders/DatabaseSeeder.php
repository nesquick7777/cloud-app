<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Document;
use App\Models\Role;
use Illuminate\Support\Facades\Storage;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Storage::deleteDirectory('documents');


        $superAdminRole = Role::create(['name' => 'super_admin']);
        $adminRole = Role::create(['name' => 'admin']);
        $userRole = Role::create(['name' => 'user']);


        $superAdmin = User::factory()->create([
            'username' => 'superadmin',
            'first_name' => 'Super',
            'last_name' => 'Admin',
            'email' => 'superadmin@example.com',
        ]);
        $superAdmin->roles()->attach($superAdminRole);

        $demo = User::factory()->create([
            'username' => 'user',
            'first_name' => 'Demo',
            'last_name' => 'User',
            'email' => 'user@example.com',
        ]);
        $demo->roles()->attach($userRole);
        Document::factory(8)->for($demo)->create();

        User::factory(5)->create()->each(function (User $user) use ($userRole) {
            $user->roles()->attach($userRole);
            Document::factory(rand(0,6))->for($user)->create();
        });

        $ana = User::factory()->create([
            'first_name' => 'Ana',
            'last_name' => 'Anic',
            'username' => 'Ana7',
            'email' => 'ana7@example.com',
        ]);
        $ana->roles()->attach([$adminRole, $userRole]);

    }
}
