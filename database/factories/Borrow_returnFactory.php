<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class Borrow_returnFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'borrow_date' => $this->faker->dateTimeThisMonth(),
            'due_date' =>$this->faker->dateTimeThisMonth(),
            'description' => $this->faker->text($maxNbChars = 50),
        ];
    }
}
