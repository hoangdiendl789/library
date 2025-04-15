<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Count_view;
class Count_viewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Count_view::factory()->count(50)->create();
    }
}
