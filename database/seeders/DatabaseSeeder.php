<?php

namespace Database\Seeders;

use App\Models\Admin;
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
        // User::factory(10)->create();

        User::create([
            'name' => 'Taher Abdallah',
            'email' => 'taher@gmail.com',
            'role' => 'instructor',
            'password' => bcrypt('password'),
        ]);

        $this->call([
            AdminSeeder::class,
            CourseLevelsSeeder::class,
            CourseLanguageSeeder::class,
            CategorySeeder::class,
            CourseSeeder::class
        ]);


    }
}
