<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeImpacto extends Model
{
    protected $table = 'home_impactos';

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

    protected $casts = [
        'valor' => 'float',
        'casas_decimais' => 'integer',
        'ordem' => 'integer',
    ];
}
