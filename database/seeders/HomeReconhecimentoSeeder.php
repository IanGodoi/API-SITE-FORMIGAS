<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomeReconhecimento;

class HomeReconhecimentoSeeder extends Seeder
{
    public function run(): void
    {
        $premios = [
            [
                'ano' => 2026,
                'texto_pt' => "Vencedores do New European Bauhaus Prizes da União Europeia",
                'texto_en' => "Winners of the European Union's New European Bauhaus Prizes",
                'ordem' => 1,
            ],
            [
                'ano' => 2025,
                'texto_pt' => "Prêmio Empreendedor Social da Folha de S.Paulo e da Fundação Schwab",
                'texto_en' => "Social Entrepreneur Award from Folha de S.Paulo and the Schwab Foundation",
                'ordem' => 2,
            ],
            [
                'ano' => 2023,
                'texto_pt' => "Green Changemakers Challenge da Ashoka e UNESCO Green Citizens",
                'texto_en' => "Social Entrepreneur Award from Folha de S.Paulo and the Schwab Foundation",
                'ordem' => 3,
            ],
            [
                'ano' => 2022,
                'texto_pt' => "Parceira oficial da Década da ONU da Restauração de Ecossistemas (2021–2030)",
                'texto_en' => "Official partner of the UN Decade on Ecosystem Restoration (2021-2030)",
                'ordem' => 4,
            ],
        ];

        foreach ($premios as $premio) {
            HomeReconhecimento::firstOrCreate(
                [
                    'ano' => $premio['ano'],
                    'texto_pt' => $premio['texto_pt'],
                ],
                $premio
            );
        }
    }
}
