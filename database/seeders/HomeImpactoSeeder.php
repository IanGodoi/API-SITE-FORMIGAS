<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomeImpacto;

class HomeImpactoSeeder extends Seeder
{
    public function run(): void
    {
        $impactos = [

            [
                'valor' => 67,
                'prefixo' => null,
                'sufixo_pt' => null,
                'sufixo_en' => null,
                'casas_decimais' => 0,
                'texto_pt' => "miniflorestas\ncomunitárias",
                'texto_en' => 'community miniforests',
                'ordem' => 1,
            ],

            [
                'valor' => 36,
                'prefixo' => '+',
                'sufixo_pt' => 'mil',
                'sufixo_en' => null,
                'casas_decimais' => 0,
                'texto_pt' => 'árvores nativas de 136 espécies',
                'texto_en' => 'native trees of 136 species',
                'ordem' => 2,
            ],

            [
                'valor' => 71,
                'prefixo' => null,
                'sufixo_pt' => 'mil',
                'sufixo_en' => null,
                'casas_decimais' => 0,
                'texto_pt' => "convivem todos os dias\ncom esses espaços de natureza",
                'texto_en' => 'people spend time around these natural spaces every day',
                'ordem' => 3,
            ],

            [
                'valor' => 4.8,
                'prefixo' => null,
                'sufixo_pt' => '°C',
                'sufixo_en' => '°C',
                'casas_decimais' => 1,
                'texto_pt' => 'a menos na sensação térmica em relação às áreas abertas do entorno',
                'texto_en' => 'lower perceived temperature than in the surrounding open areas',
                'ordem' => 4,
            ],

        ];

        foreach ($impactos as $impacto) {

            HomeImpacto::updateOrCreate(
                [
                    'ordem' => $impacto['ordem'],
                ],
                $impacto
            );

        }
    }
}
