<?php
// database/factories/StudentFactory.php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        $gender = $this->faker->randomElement(['male', 'female']);
        $departments = [
            'Computer Science', 'Electrical Engineering',
            'Business Administration', 'Mechanical Engineering',
            'Civil Engineering', 'Mathematics', 'Physics', 'Chemistry',
        ];

        return [
            'registration_no' => 'STU-' . date('Y') . '-' . str_pad($this->faker->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'name'            => $this->faker->name($gender),
            'cnic'            => '42201-' . $this->faker->numerify('#######') . '-' . $this->faker->numberBetween(1, 9),
            'gender'          => $gender,
            'phone'           => '03' . $this->faker->numerify('##-#######'),
            'email'           => $this->faker->unique()->safeEmail(),
            'address'         => $this->faker->address(),
            'department'      => $this->faker->randomElement($departments),
            'admission_date'  => $this->faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
        ];
    }
}