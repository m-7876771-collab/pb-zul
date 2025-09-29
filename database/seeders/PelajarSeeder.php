<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelajar;

class PelajarSeeder extends Seeder
{
    public function run(): void
    {
        Pelajar::factory(100)->create();
    }
}
