<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mf;

class MfSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tạo 5 hãng xe từ factory
        Mf::factory()->count(4)->create();
    }
}
