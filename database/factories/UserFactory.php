<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
           'name' =>$this->faker->unique()->name(),
           'email'=> $this->faker->safeEmail(),
           'password' =>Hash::make('password'),
           'birthday' => $this->faker->date(),
           'address' => $this->faker->address(),
           'phone' => $this->faker->numerify('##########'),
           'avatar' => $this->faker->imageUrl(),
           'user_name' => $this->faker->bothify('####????')
        ];
    }
}
