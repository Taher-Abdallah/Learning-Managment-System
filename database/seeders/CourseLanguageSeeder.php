<?php

namespace Database\Seeders;

use App\Models\CourseLanguage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseLanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CourseLanguage::insert([
            [
                'name' => 'English',
                'slug' => 'english',
                'is_active' => true
            ],
            [
                'name' => 'Spanish',
                'slug' => 'spanish',
                'is_active' => true
            ],
            [
                'name' => 'French',
                'slug' => 'french',
                'is_active' => true
            ],
            [
                'name' => 'German',
                'slug' => 'german',
                'is_active' => true
            ],
            [
                'name' => 'Italian',
                'slug' => 'italian',
                'is_active' => true
            ],
            [
                'name' => 'Portuguese',
                'slug' => 'portuguese',
                'is_active' => true
            ],

        ]);
    }
}
