<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Book;
use App\Models\User;

class FeedbackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
           'book_id' =>Book::inRandomOrder()->first()->id,
           'user_id' =>User::inRandomOrder()->first()->id,
           'comment' =>$this->faker->text($maxNbChars = 30),
           'rating' =>$this->faker->numberBetween(1, 5)
        ];
    }
}
