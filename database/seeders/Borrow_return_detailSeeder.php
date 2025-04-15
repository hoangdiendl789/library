<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Borrow_return_detail;
class Borrow_return_detailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         Borrow_return_detail::factory()->count(50)->create();
    }
}
