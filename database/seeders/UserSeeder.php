<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ADMIN USER
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('admin123'),
            ]
        );
        $admin->assignRole('admin');


        // EDITOR USER
        $editor = User::updateOrCreate(
            ['email' => 'editor@example.com'],
            [
                'name'     => 'Content Editor',
                'password' => Hash::make('editor123'),
            ]
        );
        $editor->assignRole('editor');


        // NORMAL USER
        $user = User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name'     => 'Normal User',
                'password' => Hash::make('user123'),
            ]
        );
        $user->assignRole('user');
    }
}
