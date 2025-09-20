<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Job;
use App\Models\Employer;

class JobFactory extends Factory
{
    protected $model = Job::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->jobTitle(),
            'salary' => $this->faker->randomElement(['₱50,000 PHP', '₱90,000 PHP', '₱150,000 PHP']),
            'employer_id' => Employer::factory(), 
        ];
    }
}
