<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Mf;

class MfFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    protected $model = Mf::class;

    public function definition()
    {
        $name = ['BMW', 'TOYOTA', 'XPANDER', 'CAMRY', 'MITSUBISHI'];    
        return [
            'mf_name' => $this->faker->unique()->randomElement($name),
        ]; 
    }
}
