<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,

            HomeQuemSomosSeeder::class,
            HomeImpactoSeeder::class,
            HomeReconhecimentoSeeder::class,

            SobreSeeder::class,
            SobreImpactoSeeder::class,

            MiniflorestasOndeEstaoSeeder::class,
            MiniflorestaLocalSeeder::class,

            PublicacoesImprensaSeeder::class,

            ContatoSeeder::class,
        ]);
    }
}
