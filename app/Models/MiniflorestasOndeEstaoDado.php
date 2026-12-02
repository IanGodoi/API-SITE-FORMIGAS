<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MiniflorestasOndeEstaoDado extends Model
{
    protected $table = 'miniflorestas_onde_estao_dados';

    protected $fillable = [

        'grupo',

        'quantidade',

        'texto_pt',

        'texto_en',

        'ordem',

    ];

    protected function casts(): array
    {
        return [

            'quantidade' => 'integer',

            'ordem' => 'integer',

        ];
    }
}
