<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Borrow_return;
use App\Models\Book;

class Borrow_return_detailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'Borrow_return_id' => Borrow_return::inRandomOrder()->first()->id,
            'book_id' =>Book::inRandomOrder()->first()->id,
            'quantity' => $this->faker->numberBetween(1, 8)
        ];
    }
}
