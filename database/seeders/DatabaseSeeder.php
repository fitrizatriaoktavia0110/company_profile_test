<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // shortcut: semua akun seed memakai password 'password', ganti sebelum deploy
        $users = [
            ['name' => 'Super Admin', 'email' => 'superadmin@durioindigo.co.id', 'role' => 'Super Admin'],
            ['name' => 'Editor', 'email' => 'editor@durioindigo.co.id', 'role' => 'Editor'],
            ['name' => 'HR Manager', 'email' => 'hr@durioindigo.co.id', 'role' => 'HR Manager'],
        ];

        foreach ($users as $user) {
            User::create($user + ['password' => 'password', 'is_active' => true]);
        }

        $this->call(InitialContentSeeder::class);
    }
}
