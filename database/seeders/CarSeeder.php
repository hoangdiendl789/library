<?php

namespace Database\Seeders;

use Database\Factories\CarFactory;
use Illuminate\Database\Seeder;
use App\Models\Car;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Car::factory()->count(50)->create();
    }
}
