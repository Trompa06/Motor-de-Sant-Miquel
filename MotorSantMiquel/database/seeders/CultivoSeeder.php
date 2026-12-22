<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cultivo;

class CultivoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cultivo::create(['nombre' => 'Citricos']);
        Cultivo::create(['nombre' => 'Caqui']);
        Cultivo::create(['nombre' => 'Aguacate']);
    }
}
