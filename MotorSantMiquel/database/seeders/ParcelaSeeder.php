<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Caseta;
use App\Models\Cultivo;
use App\Models\Parcela;
use App\Models\PlanHidrologico;
use App\Models\User;

class ParcelaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agricultores = User::where('rol', 'agricultor')->get();
        $casetas = Caseta::all();
        $cultivos = Cultivo::all();

        for ($i = 1; $i <= 40; $i++) {
            $cultivo = $cultivos->random();
            $fase = $i % 4 === 0 ? 'planton' : 'adulto';

            $plan = PlanHidrologico::where('cultivo_id', $cultivo->id)
                ->where('fase', $fase)
                ->first();

            Parcela::create([
                'ref_catastral' => 'DEMO-' . $i,
                'fase' => $fase,
                'user_id' => $agricultores->random()->id,
                'caseta_id' => $casetas[$i % 7]->id,
                'cultivo_id' => $cultivo->id,
                'plan_id' => $plan->id,
            ]);
        }
    }
}
