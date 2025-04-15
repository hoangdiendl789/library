<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Mf;
use App\Models\Car;

class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $array = [
            'tải xuống (2).jpg',
            'tải xuống (3).jpg',
            'tải xuống (4).jpg',
            'tải xuống (5).jpg',
        ];
        return [
            'description' => $this->faker->company(),
            'model' => $this->faker->word(),
            'produced_on' => $this->faker->date(),
            'mf_id' => Mf::inRandomOrder()->first()->id, 
            'image' => $this->faker->randomElement($array)
        ];
    }
}
