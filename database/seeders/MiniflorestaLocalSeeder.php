<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MiniflorestaLocalSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('miniflorestas_locais')->exists()) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | DADOS DAS MINIFLORESTAS
        |--------------------------------------------------------------------------
        |
        | 0 - Nome
        | 1 - Latitude
        | 2 - Longitude
        | 3 - Nome alternativo no mapa (opcional)
        |
        */

        $locais = [

            // ZONA LESTE

            ['CEI Jardim São Martinho', -23.4835444, -46.4149089],

            ['CEI Padre Cesar Fonteles de Lima', -23.497654, -46.4363291, 'CEI Paulo Cesar Fontelles de Lima'],

            ['CEU Alto Alegre 1', -23.61081, -46.42579],

            ['CEU Alto Alegre 2 (FC)', -23.61081, -46.42579],

            ['CEU Alto Alegre 3 (FC)', -23.61081, -46.42579],

            ['CEU José Bonifácio 1', -23.5486094, -46.4279569],

            ['CEU José Bonifácio 2', -23.5486094, -46.4279569],

            ['CEU José Bonifácio 3 (FC)', -23.5486094, -46.4279569],

            ['CEU Pq Novo Mundo', -23.5184, -46.5756],

            ['CEU Parque Novo Mundo 2 (FC)', -23.5184, -46.5756],

            ['CEU Tiquatira', -23.5272, -46.57321],

            ['CEU Três Pontes', -23.47837, -46.3813],

            ['EE Maria Prestes Maia', -23.5842903, -46.5138214],

            ['EE Maria Prestes Maia 2 (FC)', -23.5842903, -46.5138214],

            ['EE Prof Amador Arruda Mendes', -23.5527198, -46.4875864],

            ['EE Prof João Dias da Silveira', -23.5354319, -46.5638251],

            ['EE Prof Sumiê Iwata', -23.5464938, -46.4276167, 'EE Prof Sumie Iwata'],

            ['EE Yervant Kissajikian', -23.5537509, -46.437833],

            ['EMEF Jardim das Laranjeiras', -23.60506925, -46.43535376],

            ['EMEF Orlando Silva', -23.63377, -46.46731],

            ['EMEF Professor Aurélio Arrobas Martins', -23.5751243, -46.4782408],

            ['UBS Cidade Nova São Miguel (FC)', -23.50387, -46.43450],

            ['EMEI Eng Luiz Gomes Cardim Sangirardi', -23.541674, -46.5045067, 'EMEI Eng. Luiz Gomes Cardim Sangirardi'],

            ['EMEI José de Alencar', -23.4978201, -46.4094369],

            ['CEI Antonia Maria Torres da Silva', -23.5169, -46.4808],

            ['EMEF José Borges Andrade', -23.5103418, -46.4197088],

            // ZONA NORTE / OESTE

            ['CEU Jardim Paulistano', -23.46257, -46.71276],

            ['EMEF Prof Enzo Antonio Silvestrin', -23.44302798, -46.72074429],

            ['EMEI Pérola Ellis Byington', -23.4718, -46.7523],

            ['EMEI Pérola Ellis Byington 2', -23.4718, -46.7523],

            ['EE Antonio Carlos Ferreira Nobre', -23.5031311, -46.7386683],

            ['EE Alexandre Von Humboldt', -23.5090839, -46.7151712],

            ['EE Samuel Klabin 1', -23.5673947, -46.7655157],

            ['EE Samuel Klabin 2', -23.5673947, -46.7655157],

            ['EE Samuel Klabin 3', -23.5673947, -46.7655157],

            ['EMEI Pedra do Telêdo', -23.51358156, -46.74660372, 'EMEI Pedro de Toledo'],

            ['EMEI Pedra do Telêdo 2 (FC)', -23.51358156, -46.74660372, 'EMEI Pedro de Toledo 2 (FC)'],

            ['CEI Chácara do Jockey', -23.5975837, -46.7467765],

            // ZONA SUL

            ['CEU Alvarenga', -23.70483, -46.64418],

            ['CEU Campo Limpo 1', -23.63666, -46.77916],

            ['CEU Campo Limpo 2', -23.63666, -46.77916],

            ['CEU Capão Redondo', -23.6743, -46.77095],

            ['CEU Cidade Dutra', -23.71067, -46.70488],

            ['CEU Feitiço da Vila', -23.68621, -46.79372],

            ['CEU Guarapiranga', -23.69759, -46.76477],

            ['CEU Meninas', -23.62154, -46.58341, 'CEU Meninos'],

            ['CEU Paraisópolis 1', -23.62326, -46.72777],

            ['CEU Paraisópolis 2', -23.62326, -46.72777],

            ['CEU Parque Bristol', -23.64348, -46.60777],

            ['CEU Vila do Sol', -23.73544, -46.78073],

            ['EE Péritler Mademoiselle', -23.72954667, -46.70824, 'EE Perillier Mademoiselle'],

            ['EE Henrique de Souza Filho', -23.6480899, -46.5945144],

            ['EE Celim Manoel Abud', -23.6854437, -46.7025706, 'EE Calhim Manoel Abud'],

            ['CEMEI Marcia Kumbrevicius de Moura', -23.773783, -46.6765739],

            ['EMEF Plácido de Castro', -23.69240589, -46.70337701],

            ['Parque Prainha Pabreu 1', -23.7546566, -46.657141],

            ['Parque Prainha Pabreu 2', -23.7546566, -46.657141],

            ['Parque Cantinho do Céu', -23.7414194, -46.6557722],

            ['UBS Jardim Guarujá', -23.69225, -46.78836],

            ['UBS Jardim Guarujá 2', -23.69225, -46.78836],

            ['UBS Arrastão', -23.63397, -46.77539],

            ['Hospital Heliópolis', -23.60872, -46.59338],

            // GRANDE SÃO PAULO E INTERIOR

            ['EE Prof Cícero Siqueira Campos*', null, null],

            ['CEM Gervásio de Oliveira Leite*', null, null],

            ['UBS Bom Retiro (FC)*', null, null],

            ['EM Nereide do Carmo Peronti Sasso*', null, null],

            ['EM Terezinha Pereira Lima Muzel*', null, null],

        ];

        /*
        |--------------------------------------------------------------------------
        | PREPARAR REGISTROS
        |--------------------------------------------------------------------------
        */

        $agora = now();

        $registros = [];

        $grupos = [];

        foreach ($locais as $index => $local) {

            $latitude = $local[1];

            $longitude = $local[2];

            $exibirNoMapa =
                $latitude !== null &&
                $longitude !== null;

            $registros[$index] = [

                'nome' => $local[0],

                'nome_mapa' => $local[3] ?? null,

                'latitude' => $latitude,

                'longitude' => $longitude,

                'offset_x' => 0,

                'offset_y' => 0,

                'exibir_no_mapa' => $exibirNoMapa,

                'ordem' => $index + 1,

                'created_at' => $agora,

                'updated_at' => $agora,

            ];

            /*
             * Agrupa miniflorestas que possuem
             * as mesmas coordenadas.
             */

            if ($exibirNoMapa) {

                $chave = sprintf(
                    '%.8F:%.8F',
                    $latitude,
                    $longitude
                );

                $grupos[$chave][] = $index;

            }

        }

        /*
        |--------------------------------------------------------------------------
        | CALCULAR OFFSETS AUTOMATICAMENTE
        |--------------------------------------------------------------------------
        */

        foreach ($grupos as $indices) {

            $quantidade = count($indices);

            /*
             * Um único ponto não precisa
             * de deslocamento.
             */

            if ($quantidade <= 1) {
                continue;
            }

            /*
             * Distância entre os centros dos pontos
             * em unidades do SVG.
             */

            $distanciaMinima = 18;

            /*
             * Calcula o raio necessário para
             * distribuir os pontos.
             */

            $raio = max(
                12,
                $distanciaMinima /
                (2 * sin(pi() / $quantidade))
            );

            /*
             * Distribuição circular.
             */

            foreach ($indices as $posicao => $index) {

                $angulo =

                    (2 * pi() * $posicao) /
                    $quantidade;

                $registros[$index]['offset_x'] =

                    (int) round(
                        $raio * cos($angulo)
                    );

                $registros[$index]['offset_y'] =

                    (int) round(
                        $raio * sin($angulo)
                    );

            }

        }

        /*
        |--------------------------------------------------------------------------
        | INSERIR REGISTROS NO BANCO
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($registros) {

            DB::table('miniflorestas_locais')
                ->insert(array_values($registros));

        });
    }
}
