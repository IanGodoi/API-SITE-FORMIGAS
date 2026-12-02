<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MiniflorestasOndeEstaoSeeder extends Seeder
{
    public function run(): void
    {
        $agora = now();

        DB::transaction(function () use ($agora) {

            /*
            |---------------------------------------------------------------
            | TEXTO INTRODUTÓRIO
            |--------------------------------------------------------------------------
            */

            $introducao = [

                'texto_pt' =>
                    'São 67 miniflorestas plantadas em escolas públicas, unidades básicas de saúde (UBS), parques e outros equipamentos públicos da cidade de São Paulo e do interior paulista, com concentração nas periferias.',

                'texto_en' =>
                    'There are 67 miniforests planted in public schools, primary care clinics (UBS), parks and other public facilities in the city of São Paulo and the interior of São Paulo state, concentrated in low-income neighborhoods on the outskirts.',

                'titulo_sp_pt' =>
                    'No município de São Paulo, são:',

                'titulo_sp_en' =>
                    'In the city of São Paulo:',

                'titulo_interior_pt' =>
                    'Na Grande São Paulo e no interior, são:',

                'titulo_interior_en' =>
                    'In Greater São Paulo and the interior of the state:',

            ];

            if (!DB::table('miniflorestas_onde_estao')
                ->where('id', 1)
                ->exists()) {

                DB::table('miniflorestas_onde_estao')->insert([

                    'id' => 1,

                    ...$introducao,

                    'created_at' => $agora,

                    'updated_at' => $agora,

                ]);

            } else {

                DB::table('miniflorestas_onde_estao')
                    ->where('id', 1)
                    ->update([

                        'texto_en' =>
                            $introducao['texto_en'],

                        'titulo_sp_en' =>
                            $introducao['titulo_sp_en'],

                        'titulo_interior_en' =>
                            $introducao['titulo_interior_en'],

                        'updated_at' => $agora,

                    ]);

            }

            /*
            |---------------------------------------------------------
            | DADOS DAS MINIFLORESTAS
            |-----------------------------------------------------
            */

            $dados = [

                // =======================
                // SÃO PAULO - ZONA LESTE
                // =========================

                [
                    'grupo' => 'sao_paulo',

                    'quantidade' => 26,

                    'texto_pt' =>
                        'miniflorestas na Zona Leste',

                    'texto_en' =>
                        'miniforests in the East Zone',

                    'ordem' => 1,
                ],

                // =======================
                // SÃO PAULO - ZONA NORTE
                // =========================

                [
                    'grupo' => 'sao_paulo',

                    'quantidade' => 5,

                    'texto_pt' =>
                        'miniflorestas na Zona Norte',

                    'texto_en' =>
                        'miniforests in the North Zone',

                    'ordem' => 2,
                ],

                // =======================
                // SÃO PAULO - ZONA OESTE
                // =========================

                [
                    'grupo' => 'sao_paulo',

                    'quantidade' => 7,

                    'texto_pt' =>
                        'miniflorestas na Zona Oeste',

                    'texto_en' =>
                        'miniforests in the West Zone',

                    'ordem' => 3,
                ],

                // =======================
                // SÃO PAULO - ZONA SUL
                // =========================

                [
                    'grupo' => 'sao_paulo',

                    'quantidade' => 24,

                    'texto_pt' =>
                        'miniflorestas na Zona Sul',

                    'texto_en' =>
                        'miniforests in the South Zone',

                    'ordem' => 4,
                ],

                // =======================
                // ITU
                // =========================

                [
                    'grupo' => 'grande_sp_interior',

                    'quantidade' => 1,

                    'texto_pt' =>
                        'minifloresta em Itu',

                    'texto_en' =>
                        'miniforest in Itu',

                    'ordem' => 1,
                ],

                // =========================
                // PORTO FELIZ
                // =======================

                [
                    'grupo' => 'grande_sp_interior',

                    'quantidade' => 2,

                    'texto_pt' =>
                        'miniflorestas em Porto Feliz',

                    'texto_en' =>
                        'miniforests in Porto Feliz',

                    'ordem' => 2,
                ],

                // =====================
                // SUZANO
                // =========================

                [
                    'grupo' => 'grande_sp_interior',

                    'quantidade' => 2,

                    'texto_pt' =>
                        'miniflorestas em Suzano',

                    'texto_en' =>
                        'miniforests in Suzano',

                    'ordem' => 3,
                ],

            ];

            /*
            |----------------------------------------------------------
            | INSERIR OU ATUALIZAR OS DADOS
            |------------------------------------------------------------
            */

            $tabelaVazia = !DB::table(
                'miniflorestas_onde_estao_dados'
            )->exists();

            foreach ($dados as $dado) {

                if ($tabelaVazia) {

                    DB::table('miniflorestas_onde_estao_dados')
                        ->insert([

                            ...$dado,

                            'created_at' => $agora,

                            'updated_at' => $agora,

                        ]);

                } else {

                    DB::table('miniflorestas_onde_estao_dados')
                        ->where('grupo', $dado['grupo'])
                        ->where('texto_pt', $dado['texto_pt'])
                        ->update([

                            'texto_en' => $dado['texto_en'],

                            'updated_at' => $agora,

                        ]);

                }

            }

        });
    }
}
