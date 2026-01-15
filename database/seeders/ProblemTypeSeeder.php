<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProblemTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            'No puedo imprimir',
            'No tengo internet',
            'Equipo dañado físicamente',
            'Pantalla rota',
            'Perdí mi contraseña',
            'Error de software',
            'Otro'
        ];

        foreach ($types as $type) {
            \App\Models\ProblemType::create(['name' => $type]);
        }
    }
}
