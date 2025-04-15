<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Book;

class Count_viewFactory extends Factory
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
           'view_number' => 1,
        ];
    }
}
