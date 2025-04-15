<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Borrow_return;
class Borrow_returnSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Borrow_return::factory()->count(50)->create();
    }
}
