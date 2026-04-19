<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        User::factory()->count(10)->create()->each(function ($user) {
            $user->profile()->create([
                'pfimage' => null,
                'date_of_birth' => now()->subYears(rand(18, 30)),
                'gender' => ['Male', 'Female', 'Other'][rand(0, 2)],
                'department' => ['Civil', 'Mechanical', 'Electrical Power', 'Electronic', 'IT & Data Science', 'Chemical', 'Petroleum'][rand(0, 6)],
                'bio' => fake()->paragraph,
                'status' => rand(0, 1),
            ]);

            // Attach roles (1 to 3 randomly)
            $roleIds = Role::inRandomOrder()->take(rand(1, 3))->pluck('id');
            $user->roles()->sync($roleIds);

            // Attach subjects (1 to 4 randomly)
            $subjectIds = Subject::inRandomOrder()->take(rand(1, 4))->pluck('id');
            $user->subjects()->sync($subjectIds);
        });

        // Create an explicit admin
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        $admin->profile()->create([
            'pfimage' => null,
            'date_of_birth' => '1990-01-01',
            'gender' => 'Male',
            'department' => 'IT & Data Science',
            'bio' => 'This is the main admin.',
            'status' => true,
        ]);

        $admin->roles()->attach(Role::where('name', 'admin')->first());
        $admin->subjects()->attach(Subject::inRandomOrder()->take(2)->pluck('id'));
    }
}
