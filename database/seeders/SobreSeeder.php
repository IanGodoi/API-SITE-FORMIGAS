<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SobreSeeder extends Seeder
{
    public function run(): void
    {
        $agora = now();

        DB::transaction(function () use ($agora) {

            /*
            |--------------------------------------------------------------------------
            | QUEM SOMOS
            |--------------------------------------------------------------------------
            */

            $quemSomos = [

                'texto_pt' =>
                    'A formigas-de-embaúba é uma organização sem fins lucrativos fundada em 2019 em São Paulo, que promove a adaptação climática das cidades plantando miniflorestas comunitárias em escolas públicas, unidades básicas de saúde (UBS), parques e outros equipamentos públicos: quem planta são as próprias crianças, junto com educadoras/es e comunidades do entorno, num percurso de educação ambiental climática. Em poucos anos, o que era gramado seco ou concreto vira sombra: dentro das nossas miniflorestas, o calor sentido chega a ser 4,8 °C menor que na área aberta do entorno. Cultivamos vínculos entre pessoas, natureza e espaços públicos, e trabalhamos para disseminar as miniflorestas urbanas pelas cidades de todo o Brasil.',

                'texto_en' =>
                    'formigas-de-embaúba is a nonprofit organization founded in São Paulo in 2019. We promote climate adaptation in cities by planting community miniforests in public schools, primary care clinics (UBS), parks and other public facilities. The planting is done by the children themselves, together with educators and neighboring communities, as part of a climate-focused environmental education program. Within a few years, what used to be dry lawn or concrete becomes shade: inside our miniforests, the perceived temperature is up to 4.8 °C lower than in the surrounding open area. We nurture connections between people, nature and public spaces, and we work to spread urban miniforests across cities throughout Brazil.',

            ];

            if (!DB::table('sobre_quem_somos')
                ->where('id', 1)
                ->exists()) {

                DB::table('sobre_quem_somos')->insert([

                    'id' => 1,

                    ...$quemSomos,

                    'created_at' => $agora,

                    'updated_at' => $agora,

                ]);

            } else {

                DB::table('sobre_quem_somos')
                    ->where('id', 1)
                    ->update([

                        'texto_en' => $quemSomos['texto_en'],

                        'updated_at' => $agora,

                    ]);

            }

            /*
            |--------------------------------------------------------------------------
            | NOSSA TRAJETÓRIA
            |--------------------------------------------------------------------------
            */

            $trajetoria = [

                // =========================
                // 2019
                // =========================

                [
                    'ano' => 2019,

                    'texto_pt' =>
                        'Primeiros plantios coletivos em escolas públicas de São Paulo e nascimento da formigas-de-embaúba, fundada por Rafael Ribeiro, Gabriela Arakaki e Sheila Ceccon.',

                    'texto_en' =>
                        'First collective plantings in public schools in São Paulo and the birth of formigas-de-embaúba, founded by Rafael Ribeiro, Gabriela Arakaki and Sheila Ceccon.',

                    'ordem' => 1,
                ],

                // =========================
                // 2022
                // =========================

                [
                    'ano' => 2022,

                    'texto_pt' =>
                        'Nos tornamos parceira oficial da Década da ONU da Restauração de Ecossistemas (2021–2030) e passamos a integrar o Pacto pela Restauração da Mata Atlântica e a rede global de miniflorestas SUGi, que reúne iniciativas comunitárias em dezenas de países.',

                    'texto_en' =>
                        'We became an official partner of the UN Decade on Ecosystem Restoration (2021-2030) and joined the Pact for the Restoration of the Atlantic Forest and SUGi, a global miniforest network that brings together community initiatives in dozens of countries.',

                    'ordem' => 2,
                ],

                // =========================
                // 2023
                // =========================

                [
                    'ano' => 2023,

                    'texto_pt' =>
                        'Fomos uma das 12 organizações do mundo reconhecidas pela Ashoka no Green Changemakers Challenge, por atuação inspiradora frente à emergência climática, e passamos a integrar a lista global UNESCO Green Citizens.',

                    'texto_en' =>
                        "We were one of 12 organizations worldwide recognized by Ashoka's Green Changemakers Challenge for inspiring action in response to the climate emergency, and we joined the global UNESCO Green Citizens list.",

                    'ordem' => 3,
                ],

                // =========================
                // 2025
                // =========================

                [
                    'ano' => 2025,

                    'texto_pt' =>
                        'Vencemos o Prêmio Empreendedor Social, da Folha de S.Paulo em parceria com a Fundação Schwab, um dos principais reconhecimentos socioambientais do Brasil, por criar e dar escala a soluções baseadas na natureza para a adaptação climática das cidades. No mesmo ano, alcançamos a marca de 50 miniflorestas plantadas.',

                    'texto_en' =>
                        "We won the Social Entrepreneur Award, promoted by Folha de S.Paulo in partnership with the Schwab Foundation, one of Brazil's leading socio-environmental awards, for creating and scaling nature-based solutions for climate adaptation in cities. In the same year, we reached the milestone of 50 miniforests planted.",

                    'ordem' => 4,
                ],

                // =========================
                // 2026
                // =========================

                [
                    'ano' => 2026,

                    'texto_pt' =>
                        'Iniciamos, com o Laboratório de Conforto Ambiental e Eficiência Energética da FAU-USP (LABAUT), campanhas de monitoramento contínuo de conforto térmico nas miniflorestas, e lançamos nossa primeira publicação metodológica, dedicada às miniflorestas urbanas para a primeira infância, em parceria com a Fundação Van Leer, a Urban95 e o CECIP, voltada a gestões municipais de todo o país. No mesmo ano, vencemos o New European Bauhaus Prizes, da União Europeia, na categoria internacional.',

                    'texto_en' =>
                        "Together with the Laboratory of Environmental Comfort and Energy Efficiency at FAU-USP (LABAUT), we began continuous monitoring campaigns of thermal comfort in the miniforests. We also released our first methodological publication, dedicated to urban miniforests for early childhood, in partnership with the Van Leer Foundation, Urban95 and CECIP, aimed at municipal governments across the country. In the same year, we won the European Union's New European Bauhaus Prizes in the international category.",

                    'ordem' => 5,
                ],

            ];

            /*
            |--------------------------------------------------------------------------
            | INSERIR OU ATUALIZAR TRAJETÓRIA
            |--------------------------------------------------------------------------
            */

            $tabelaVazia = !DB::table('sobre_trajetoria')->exists();

            foreach ($trajetoria as $evento) {

                if ($tabelaVazia) {

                    DB::table('sobre_trajetoria')->insert([

                        ...$evento,

                        'created_at' => $agora,

                        'updated_at' => $agora,

                    ]);

                } else {

                    DB::table('sobre_trajetoria')
                        ->where('ano', $evento['ano'])
                        ->where('texto_pt', $evento['texto_pt'])
                        ->update([

                            'texto_en' => $evento['texto_en'],

                            'updated_at' => $agora,

                        ]);

                }

            }

        });
    }
}
