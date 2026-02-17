<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence,
            'slug' => $this->faker->slug,
            'description' => $this->faker->sentence,
            'thumbnail' => $this->faker->imageUrl,
            'price' => $this->faker->randomFloat(2, 0, 1000),
            'discount' => $this->faker->randomFloat(2, 0, 1000),
            'demo_video_storage' => $this->faker->randomElement(['youtube', 'vimeo', 'external_link']),
            'demo_video_source' => $this->faker->url,
            'status' => $this->faker->randomElement(['draft', 'active', 'inactive']),
            'is_approved' => $this->faker->randomElement(['pending', 'approved', 'rejected']),
            'level_id' => $this->faker->randomElement([1, 2, 3]),
            'language_id' => $this->faker->randomElement([1, 2, 3]),
            'category_id' => $this->faker->randomElement([1, 2, 3]),
            'time_zone' => $this->faker->timezone,
            'qna' => $this->faker->randomElement([0, 1]),
            'certificate' => $this->faker->randomElement([0, 1]),
            'capacity' => $this->faker->randomNumber(2),
            'duration' => $this->faker->randomNumber(2),
            'instructor_id' => '1',
            'message_for_reviewer' => $this->faker->sentence


        ];
    }
}
