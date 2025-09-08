<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class studentFactory extends Factory{
    protected $model = Student::class;

    public function definition()
    {
        return [
            'first_name' => $this->faker->firstName(),//
'last_name' => $this->faker->lastName(),
'middle_name' => $this->faker->name(),
'email' => $this->faker->unique()->safeEmail(),
'date_of_birth' => Carbon::now(),
'gender' => $this->faker->word(),
'address' => $this->faker->address(),
'phone' => $this->faker->phoneNumber(),
'class' => $this->faker->word(),
'section' => $this->faker->word(),
'created_at' => Carbon::now(),
'updated_at' => Carbon::now(),
        ];
    }
}
