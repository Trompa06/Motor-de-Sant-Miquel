<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Caseta;

class CasetaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 7; $i++) {
            Caseta::create(['nombre' => 'Caseta ' . $i]);
        }
    }
}
