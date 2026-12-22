<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cultivo;
use App\Models\PlanHidrologico;

class PlanHidrologicoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Cultivo::all() as $cultivo) {
            PlanHidrologico::create([
                'nombre' => $cultivo->nombre . ' adulto',
                'cultivo_id' => $cultivo->id,
                'fase' => 'adulto',
                'riegos_completos_sem' => 14,
                'medios_riegos_sem' => 7,
            ]);

            PlanHidrologico::create([
                'nombre' => $cultivo->nombre . ' plantón',
                'cultivo_id' => $cultivo->id,
                'fase' => 'planton',
                'riegos_completos_sem' => 7,
                'medios_riegos_sem' => 7,
            ]);
        }
    }
}
