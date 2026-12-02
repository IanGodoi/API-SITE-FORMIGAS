<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SobreImpactoSeeder extends Seeder
{
    public function run(): void
    {
        $agora = now();

        $impactos = [

            // =========================
            // MINIFLORESTAS
            // =========================

            [
                'valor' => 67,

                'prefixo' => null,

                'sufixo_pt' => null,

                'sufixo_en' => null,

                'casas_decimais' => 0,

                'texto_pt' => "miniflorestas\ncomunitárias de\n150 a 1.500 m²",

                'texto_en' => 'community miniforests of 150 to 1,500 m²',

                'ordem' => 1,
            ],

            // =========================
            // ÁRVORES NATIVAS
            // =========================

            [
                'valor' => 36,

                'prefixo' => null,

                'sufixo_pt' => 'mil',

                'sufixo_en' => null,

                'casas_decimais' => 0,

                'texto_pt' => "árvores nativas\nplantadas",

                'texto_en' => 'native trees planted',

                'ordem' => 2,
            ],

            // =========================
            // ESPÉCIES
            // =========================

            [
                'valor' => 136,

                'prefixo' => null,

                'sufixo_pt' => null,

                'sufixo_en' => null,

                'casas_decimais' => 0,

                'texto_pt' => "espécies\nde árvores",

                'texto_en' => 'tree species',

                'ordem' => 3,
            ],

            // =========================
            // PESSOAS
            // =========================

            [
                'valor' => 71,

                'prefixo' => null,

                'sufixo_pt' => 'mil',

                'sufixo_en' => null,

                'casas_decimais' => 0,

                'texto_pt' => "pessoas convivendo\ndiariamente com as\nminiflorestas",

                'texto_en' => 'people in daily contact with the miniforests',

                'ordem' => 4,
            ],

            // =========================
            // CONFORTO TÉRMICO
            // =========================

            [
                'valor' => 4.8,

                'prefixo' => null,

                'sufixo_pt' => '° C',

                'sufixo_en' => '°C',

                'casas_decimais' => 1,

                'texto_pt' => "a menos de calor sentido\ndentro da minifloresta,\nmedido pela FAU-USP",

                'texto_en' => 'lower perceived temperature inside the miniforest, measured by FAU-USP',

                'ordem' => 5,
            ],

            // =========================
            // CAPTURA DE CO₂
            // =========================

            [
                'valor' => 260,

                'prefixo' => null,

                'sufixo_pt' => null,

                'sufixo_en' => null,

                'casas_decimais' => 0,

                'texto_pt' => "toneladas de CO₂ equivalente\ncapturadas por ano pelas\nárvores já plantadas",

                'texto_en' => 'tonnes of CO₂ equivalent captured each year by the trees already planted',

                'ordem' => 6,
            ],

        ];

        /*
        |--------------------------------------------------------------------------
        | INSERIR OU ATUALIZAR IMPACTOS
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($impactos, $agora) {

            $tabelaVazia = !DB::table('sobre_impactos')->exists();

            foreach ($impactos as $impacto) {

                if ($tabelaVazia) {

                    DB::table('sobre_impactos')->insert([

                        ...$impacto,

                        'created_at' => $agora,

                        'updated_at' => $agora,

                    ]);

                } else {

                    DB::table('sobre_impactos')
                        ->where('texto_pt', $impacto['texto_pt'])
                        ->update([

                            'texto_en' => $impacto['texto_en'],

                            'sufixo_en' => $impacto['sufixo_en'],

                            'updated_at' => $agora,

                        ]);

                }

            }

        });
    }
}
