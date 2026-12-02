<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublicacoesImprensaSeeder extends Seeder
{
    public function run(): void
    {
        $agora = now();

        DB::transaction(function () use ($agora) {

            /*
            |--------------------------------------------------------------------------
            | PUBLICAÇÕES
            |--------------------------------------------------------------------------
            */

            $publicacoes = [

                [
                    'titulo_pt' =>
                        'Miniflorestas urbanas para a primeira infância: educação ambiental e adaptação climática nas cidades.',

                    'titulo_en' =>
                        'Urban miniforests for early childhood: environmental education and climate adaptation in cities.',

                    'descricao_pt' =>
                        'Publicação metodológica produzida com a Fundação Van Leer, a Urban95 e o CECIP.',

                    'descricao_en' =>
                        'Methodological publication produced with the Van Leer Foundation, Urban95 and CECIP (in Portuguese).',

                    'href_pt' =>
                        'https://urban95.org.br/publicacoes/guias-e-ferramentas/miniflorestas-urbanas-para-a-primeira-infancia/',
                ],

                [
                    'titulo_pt' =>
                        'Do pacto global à minifloresta comunitária.',

                    'titulo_en' =>
                        'From the UN Global Compact to the community miniforest.',

                    'descricao_pt' =>
                        'Folha de S.Paulo, coluna Papo de Responsa, agosto de 2026.',

                    'descricao_en' =>
                        'Folha de S.Paulo, Papo de Responsa column, August 2026 (in Portuguese).',

                    'href_pt' =>
                        'https://www1.folha.uol.com.br/colunas/papo-de-responsa/2026/08/do-pacto-global-a-minifloresta-comunitaria.shtml',
                ],

                [
                    'titulo_pt' =>
                        'A periferia é o centro das respostas contra a crise climática.',

                    'titulo_en' =>
                        'The outskirts are at the heart of the answers to the climate crisis.',

                    'descricao_pt' =>
                        'Folha de S.Paulo, coluna Papo de Responsa, junho de 2026.',

                    'descricao_en' =>
                        'Folha de S.Paulo, Papo de Responsa column, June 2026 (in Portuguese).',

                    'href_pt' =>
                        'https://www1.folha.uol.com.br/colunas/papo-de-responsa/2026/06/a-periferia-e-o-centro-das-respostas-contra-crise-climatica.shtml',
                ],

                [
                    'titulo_pt' =>
                        'Brasil adota miniflorestas urbanas contra o calor, mas escala é tímida.',

                    'titulo_en' =>
                        'Brazil adopts urban miniforests against the heat, but on a modest scale.',

                    'descricao_pt' =>
                        'Folha de S.Paulo, coluna Papo de Responsa, abril de 2026.',

                    'descricao_en' =>
                        'Folha de S.Paulo, Papo de Responsa column, April 2026 (in Portuguese).',

                    'href_pt' =>
                        'https://www1.folha.uol.com.br/colunas/papo-de-responsa/2026/04/brasil-adota-miniflorestas-urbanas-contra-o-calor-mas-escala-e-timida.shtml',
                ],

                [
                    'titulo_pt' =>
                        'O futuro das cidades nasce com as mãos na terra.',

                    'titulo_en' =>
                        'The future of cities is born with hands in the soil.',

                    'descricao_pt' =>
                        'Folha de S.Paulo, coluna Papo de Responsa, dezembro de 2025.',

                    'descricao_en' =>
                        'Folha de S.Paulo, Papo de Responsa column, December 2025 (in Portuguese).',

                    'href_pt' =>
                        'https://www1.folha.uol.com.br/colunas/papo-de-responsa/2025/12/o-futuro-das-cidades-nasce-com-as-maos-na-terra.shtml',
                ],

                [
                    'titulo_pt' =>
                        'Engajamento comunitário para reflorestar a cidade.',

                    'titulo_en' =>
                        'Community engagement to reforest the city.',

                    'descricao_pt' =>
                        'Stanford Social Innovation Review Brasil, novembro de 2025.',

                    'descricao_en' =>
                        'Stanford Social Innovation Review Brasil, November 2025 (in Portuguese).',

                    'href_pt' =>
                        'https://ssir.com.br/engajamento-comunitario-para-reflorestar-a-cidade/',
                ],

                [
                    'titulo_pt' =>
                        'Urban Mini-Forests Can Reinvent How Cities Grow, Learn, and Respond to Climate Stress.',

                    'titulo_en' =>
                        'Urban Mini-Forests Can Reinvent How Cities Grow, Learn, and Respond to Climate Stress.',

                    'descricao_pt' =>
                        'The Nature of Cities.',

                    'descricao_en' =>
                        'The Nature of Cities.',

                    'href_pt' =>
                        'https://www.thenatureofcities.com/TNOC/2026/02/25/urban-mini-forests-can-reinvent-how-cities-grow-learn-and-respond-to-climate-stress/',
                ],

            ];

            /*
            |--------------------------------------------------------------------------
            | INSERIR OU ATUALIZAR PUBLICAÇÕES
            |--------------------------------------------------------------------------
            */

            $publicacoesVazia = !DB::table('publicacoes')->exists();

            foreach ($publicacoes as $index => $publicacao) {

                if ($publicacoesVazia) {

                    DB::table('publicacoes')->insert([

                        ...$publicacao,

                        'href_en' => $publicacao['href_pt'],

                        'disponivel' => true,

                        'ordem' => $index + 1,

                        'created_at' => $agora,

                        'updated_at' => $agora,

                    ]);

                } else {

                    DB::table('publicacoes')
                        ->where('titulo_pt', $publicacao['titulo_pt'])
                        ->update([

                            'titulo_en' =>
                                $publicacao['titulo_en'],

                            'descricao_en' =>
                                $publicacao['descricao_en'],

                            'href_en' =>
                                $publicacao['href_pt'],

                            'updated_at' => $agora,

                        ]);

                }

            }

            /*
            |--------------------------------------------------------------------------
            | IMPRENSA
            |--------------------------------------------------------------------------
            */

            $imprensa = [

                [
                    'logo' =>
                        '/assets/imprensa/valor.png',

                    'alt_pt' =>
                        'Valor Econômico',

                    'alt_en' =>
                        'Valor Econômico',

                    'titulo_pt' =>
                        'Educação e contato com a natureza na infância são estratégicos contra crise climática',

                    'titulo_en' =>
                        'Education and contact with nature in childhood are strategic against the climate crisis (in Portuguese)',

                    'href_pt' =>
                        'https://valor.globo.com/brasil/noticia/2026/03/24/educacao-e-estrategica-contra-crise-climatica.ghtml',
                ],

                [
                    'logo' =>
                        '/assets/imprensa/changemakers.png',

                    'alt_pt' =>
                        'Ashoka Changemakers',

                    'alt_en' =>
                        'Ashoka Changemakers',

                    'titulo_pt' =>
                        'Planting Change: How Formigas-de-Embaúba Turns Schools into Urban Forests',

                    'titulo_en' =>
                        'Planting Change: How Formigas-de-Embaúba Turns Schools into Urban Forests',

                    'href_pt' =>
                        'https://www.changemakers.com/en/stories/planting-change-how-formigas-de-embauba-turns-schools-urban-forests',
                ],

                [
                    'logo' =>
                        '/assets/imprensa/cultura.png',

                    'alt_pt' =>
                        'Cultura',

                    'alt_en' =>
                        'TV Cultura',

                    'titulo_pt' =>
                        'Crianças plantam florestas nas escolas e espaços públicos de São Paulo',

                    'titulo_en' =>
                        'Children plant forests in schools and public spaces in São Paulo (in Portuguese)',

                    'href_pt' =>
                        'https://www.youtube.com/watch?v=qhA6LNRo3Zw',
                ],

                [
                    'logo' =>
                        '/assets/imprensa/ativistas.png',

                    'alt_pt' =>
                        'Veículo de imprensa',

                    'alt_en' =>
                        'Mongabay',

                    'titulo_pt' =>
                        'Ativistas mirins plantam miniflorestas em escolas',

                    'titulo_en' =>
                        'Young activists plant miniforests in schools (in Portuguese)',

                    'href_pt' =>
                        'https://brasil.mongabay.com/2023/07/ativistas-mirins-plantam-miniflorestas-em-escolas-e-criam-oasis-urbanos-em-sp/',
                ],

                [
                    'logo' =>
                        '/assets/imprensa/globo.png',

                    'alt_pt' =>
                        'Globo',

                    'alt_en' =>
                        'Globo',

                    'titulo_pt' =>
                        'Estudantes aprendem a criar mini-florestas nas escolas da capital',

                    'titulo_en' =>
                        "Students learn to create miniforests in the city's schools (in Portuguese)",

                    'href_pt' =>
                        'https://g1.globo.com/sp/sao-paulo/sp1/video/estudantes-aprendem-a-criar-mini-florestas-nas-escolas-da-capital-11093137.ghtml',
                ],

                [
                    'logo' =>
                        '/assets/imprensa/onu.png',

                    'alt_pt' =>
                        'Organização das Nações Unidas',

                    'alt_en' =>
                        'United Nations',

                    'titulo_pt' =>
                        'Década da ONU da Restauração de Ecossistemas. ONG formigas-de-embaúba cria miniflorestas em escolas públicas',

                    'titulo_en' =>
                        'UN Decade on Ecosystem Restoration. NGO formigas-de-embaúba creates miniforests in public schools (in Portuguese)',

                    'href_pt' =>
                        'https://www.unep.org/pt-br/noticias-e-reportagens/reportagem/decada-da-restauracaoda-onu-ong-formigas-de-embauba-cria',
                ],

            ];

            /*
            |--------------------------------------------------------------------------
            | INSERIR OU ATUALIZAR IMPRENSA
            |--------------------------------------------------------------------------
            */

            $imprensaVazia = !DB::table('imprensa')->exists();

            foreach ($imprensa as $index => $materia) {

                if ($imprensaVazia) {

                    DB::table('imprensa')->insert([

                        ...$materia,

                        'href_en' => $materia['href_pt'],

                        'ordem' => $index + 1,

                        'created_at' => $agora,

                        'updated_at' => $agora,

                    ]);

                } else {

                    DB::table('imprensa')
                        ->where('titulo_pt', $materia['titulo_pt'])
                        ->update([

                            'titulo_en' =>
                                $materia['titulo_en'],

                            'alt_en' =>
                                $materia['alt_en'],

                            'href_en' =>
                                $materia['href_pt'],

                            'updated_at' => $agora,

                        ]);

                }

            }

        });
    }
}
