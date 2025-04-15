<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\favorite;
class FavoriteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        favorite::factory()->count(50)->create();
    }
}
