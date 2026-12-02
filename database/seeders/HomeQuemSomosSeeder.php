<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HomeQuemSomos;

class HomeQuemSomosSeeder extends Seeder
{
    public function run(): void
    {
        HomeQuemSomos::firstOrCreate(
            ['id' => 1],
            [
                'texto_pt' => 'Somos uma organização sem fins lucrativos que promove a adaptação climática nas cidades por meio do plantio participativo de miniflorestas comunitárias em escolas e outros equipamentos públicos, envolvendo comunidades em um percurso de educação ambiental. Nascemos em São Paulo e trabalhamos para disseminar as miniflorestas pelas cidades de todo o Brasil.',

                'texto_en' => 'We are a nonprofit organization that promotes climate adaptation in cities through the participatory planting of community miniforests in schools and other public facilities, engaging communities through an environmental education program. We were born in São Paulo and work to spread miniforests across cities throughout Brazil.',
            ]
        );
    }
}
