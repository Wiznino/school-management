<?php

namespace Database\Factories;

use App\Models\Campus;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $educationLevel = fake()->randomElement(['k12', 'higher_ed']);

        return [
            'campus_id' => Campus::factory(),
            'student_number' => fake()->unique()->bothify('STU-#####'),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'preferred_name' => fake()->optional()->firstName(),
            'gender' => fake()->optional()->randomElement(['female', 'male', 'non_binary', 'prefer_not_to_say']),
            'date_of_birth' => fake()->dateTimeBetween('-22 years', '-5 years')->format('Y-m-d'),
            'education_level' => $educationLevel,
            'grade_or_program' => $educationLevel === 'k12'
                ? fake()->randomElement(['Grade 6', 'Grade 9', 'Grade 12'])
                : fake()->randomElement(['Bachelor of Science', 'Diploma in Arts', 'Master of Education']),
            'admission_date' => fake()->date(),
            'status' => 'active',
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'guardian_name' => fake()->name(),
            'guardian_email' => fake()->safeEmail(),
            'guardian_phone' => fake()->phoneNumber(),
        ];
    }
}
