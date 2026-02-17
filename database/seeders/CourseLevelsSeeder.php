<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseLevel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseLevelsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CourseLevel::insert([
            [
                'name' => 'Beginner',
                'slug' => 'beginner',
                'is_active' => true
            ],
            [
                'name' => 'Intermediate',
                'slug' => 'intermediate',
                'is_active' => true
            ],
            [
                'name' => 'Advanced',
                'slug' => 'advanced',
                'is_active' => true
            ]
        ]);
    }
}
