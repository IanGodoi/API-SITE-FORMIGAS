<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SobreImpacto extends Model
{
    protected $table = 'sobre_impactos';

    protected $fillable = [

        'valor',

        'prefixo',

        'sufixo_pt',

        'sufixo_en',

        'casas_decimais',

        'texto_pt',

        'texto_en',

        'ordem',

    ];

    protected function casts(): array
    {
        return [

            'valor' => 'float',

            'casas_decimais' => 'integer',

            'ordem' => 'integer',

        ];
    }
}
