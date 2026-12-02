<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContatoSeeder extends Seeder
{
    public function run(): void
    {
        $agora = now();

        DB::transaction(function () use ($agora) {

            /*
            |--------------------------------------------------------------------------
            | PARCERIAS
            |--------------------------------------------------------------------------
            */

            if (!DB::table('parcerias')->exists()) {

                $parceiros = [

                    [
                        'nome' => 'Sugi',
                        'imagem' => '01_SUGI.png',
                    ],

                    [
                        'nome' => 'Instituto Justiça',
                        'imagem' => '02_Instituto_Justica.png',
                    ],

                    [
                        'nome' => 'RD Saúde',
                        'imagem' => '03_RD_Saude.png',
                    ],

                    [
                        'nome' => 'Urban95',
                        'imagem' => '04_Urban95.png',
                    ],

                    [
                        'nome' => 'Van Leer Foundation',
                        'imagem' => '05_Van_Leer_Foundation.png',
                    ],

                    [
                        'nome' => 'Arthur Sanchez Badin',
                        'imagem' => '06_Advocacia_Arthur_Sanchez_Badin.png',
                    ],

                    [
                        'nome' => 'Albert Einstein',
                        'imagem' => '07_Einstein_Hospital_Israelita.png',
                    ],

                    [
                        'nome' => 'Avenues',
                        'imagem' => '08_Avenues.png',
                    ],

                    [
                        'nome' => 'One Tree Planted',
                        'imagem' => '09_One_Tree_Planted.png',
                    ],

                    [
                        'nome' => 'CECIP',
                        'imagem' => '10_CECIP.png',
                    ],

                    [
                        'nome' => 'Alana',
                        'imagem' => '11_Alana.png',
                    ],

                    [
                        'nome' => 'Sesc',
                        'imagem' => '12_Sesc.png',
                    ],

                    [
                        'nome' => 'Motiva',
                        'imagem' => '13_Motiva.png',
                    ],

                    [
                        'nome' => 'Zurich',
                        'imagem' => '14_Zurich.png',
                    ],

                    [
                        'nome' => 'Mobibrasil',
                        'imagem' => '15_Mobibrasil.png',
                    ],

                    [
                        'nome' => 'Tree-Nation',
                        'imagem' => '16_Tree_Nation.png',
                    ],

                    [
                        'nome' => 'FedEx',
                        'imagem' => '17_FedEx.png',
                    ],

                    [
                        'nome' => 'UN Decade on Ecosystem Restoration',
                        'imagem' => '18_UN_Decade_Ecosystem_Restoration.png',
                    ],

                    [
                        'nome' => 'Ashoka',
                        'imagem' => '19_Ashoka.png',
                    ],

                    [
                        'nome' => 'UNESCO Green Citizens',
                        'imagem' => '20_UNESCO_Green_Citizens.png',
                    ],

                    [
                        'nome' => 'MapBiomas',
                        'imagem' => '21_MapBiomas.png',
                    ],

                    [
                        'nome' => 'Instituto Refloresta',
                        'imagem' => '22_Instituto_Refloresta.png',
                    ],

                    [
                        'nome' => 'Pacto pela Restauração da Mata Atlântica',
                        'imagem' => '23_Pacto_Restauracao_Mata_Atlantica.png',
                    ],

                    [
                        'nome' => 'Instituto Mahle',
                        'imagem' => '24_Instituto_Mahle.png',
                    ],

                ];

                foreach ($parceiros as $index => $parceiro) {

                    DB::table('parcerias')->insert([

                        'nome' => $parceiro['nome'],

                        'imagem' =>
                            '/storage/parcerias/' . $parceiro['imagem'],

                        'ordem' => $index + 1,

                        'created_at' => $agora,

                        'updated_at' => $agora,

                    ]);

                }

            }

            /*
            |--------------------------------------------------------------------------
            | PERGUNTAS FREQUENTES - PORTUGUÊS E INGLÊS
            |--------------------------------------------------------------------------
            */

            $perguntas = [

                [
                    'pergunta_pt' =>
                        'Como levo uma minifloresta para a minha escola ou instituição?',

                    'pergunta_en' =>
                        'How can I bring a miniforest to my school or institution?',

                    'resposta_pt' =>
                        'Se você trabalha em uma escola pública ou outro equipamento público da Grande São Paulo ou do interior próximo, e o local tem uma área adequada, preencha o formulário. A área ideal tem ao menos 150 metros quadrados, é plana, com sol e poucas árvores. O preenchimento é a primeira etapa de um processo que considera viabilidade técnica, autorizações do poder público e captação de recursos.',

                    'resposta_en' =>
                        'If you work at a public school or another public facility in Greater São Paulo or nearby cities in the state, and the site has a suitable area, fill in the form. The ideal area is at least 150 square meters, flat, sunny and with few trees. Filling in the form is the first step in a process that takes into account technical feasibility, authorization from public authorities and fundraising.',
                ],

                [
                    'pergunta_pt' =>
                        'Quero levar miniflorestas para a minha cidade. Por onde começo?',

                    'pergunta_en' =>
                        'I want to bring miniforests to my city. Where do I start?',

                    'resposta_pt' =>
                        'Nossa atuação direta se concentra hoje na Grande São Paulo e no interior paulista, e estamos expandindo para outras regiões do Brasil pela disseminação da metodologia. Nossa publicação Miniflorestas urbanas para a primeira infância reúne o caminho completo, do plantio ao percurso pedagógico, para que gestões municipais e organizações locais possam aplicá-lo em seus territórios. Comece por ela e escreva para a gente: acompanhamos de perto onde novas miniflorestas estão nascendo.',

                    'resposta_en' =>
                        'Our direct work is currently concentrated in Greater São Paulo and the interior of São Paulo state, and we are expanding to other regions of Brazil by sharing our methodology. Our publication Urban miniforests for early childhood (in Portuguese) lays out the complete path, from planting to the learning journey, so that municipal governments and local organizations can apply it in their own contexts. Start there and write to us: we closely follow where new miniforests are taking root.',
                ],

                [
                    'pergunta_pt' =>
                        'Como posso ser voluntária/o?',

                    'pergunta_en' =>
                        'How can I volunteer?',

                    'resposta_pt' =>
                        'No momento não temos vagas fixas de voluntariado. Mas nos plantios abertos ao público, que acontecem na temporada de chuvas em São Paulo, entre setembro e novembro, divulgamos as vagas de voluntariado no nosso Instagram.',

                    'resposta_en' =>
                        'At the moment we do not have permanent volunteer positions. But for plantings open to the public, which take place during the rainy season in São Paulo, between September and November, we announce volunteer openings on our Instagram.',
                ],

                [
                    'pergunta_pt' =>
                        'Como faço para trabalhar na formigas?',

                    'pergunta_en' =>
                        'How can I work at formigas?',

                    'resposta_pt' =>
                        'Priorizamos a contratação de pessoas dos territórios onde atuamos, em especial pessoas negras, indígenas e periféricas. Quando abrimos vagas, divulgamos no nosso Instagram e procuramos entre os currículos que recebemos. Você pode enviar o seu para miniflorestas@formigas-de-embauba.org.br. Recebemos muitas mensagens e nem sempre conseguimos responder a todas.',

                    'resposta_en' =>
                        'We prioritize hiring people from the communities where we work, especially Black and Indigenous people and residents of low-income neighborhoods on the outskirts. When we open positions, we announce them on our Instagram and look through the résumés we have received. You can send yours to miniflorestas@formigas-de-embauba.org.br. We receive many messages and are not always able to reply to all of them.',
                ],

                [
                    'pergunta_pt' =>
                        'Como posso apoiar a organização?',

                    'pergunta_en' =>
                        'How can I support the organization?',

                    'resposta_pt' =>
                        'Empresas, institutos e fundações que queiram apoiar a criação de miniflorestas podem falar com a gente pelo e-mail institucional miniflorestas@formigas-de-embauba.org.br. Veja também a página de Parcerias.',

                    'resposta_en' =>
                        'Companies, institutes and foundations that want to support the creation of miniforests can reach us at our institutional email, miniflorestas@formigas-de-embauba.org.br. See also our Partnerships section.',
                ],

            ];

            /*
            |--------------------------------------------------------------------------
            | INSERIR OU ATUALIZAR PERGUNTAS FREQUENTES
            |--------------------------------------------------------------------------
            */

            $tabelaVazia = !DB::table('perguntas_frequentes')->exists();

            foreach ($perguntas as $index => $pergunta) {

                if ($tabelaVazia) {

                    DB::table('perguntas_frequentes')->insert([

                        ...$pergunta,

                        'ordem' => $index + 1,

                        'created_at' => $agora,

                        'updated_at' => $agora,

                    ]);

                } else {

                    DB::table('perguntas_frequentes')
                        ->where('pergunta_pt', $pergunta['pergunta_pt'])
                        ->update([

                            'pergunta_en' => $pergunta['pergunta_en'],

                            'resposta_en' => $pergunta['resposta_en'],

                            'updated_at' => $agora,

                        ]);

                }

            }

        });
    }
}
