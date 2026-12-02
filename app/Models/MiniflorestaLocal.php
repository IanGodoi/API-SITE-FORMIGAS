<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MiniflorestaLocal extends Model
{
    protected $table = 'miniflorestas_locais';

    protected $fillable = [
        'nome',
        'nome_mapa',
        'latitude',
        'longitude',
        'offset_x',
        'offset_y',
        'exibir_no_mapa',
        'ordem',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'offset_x' => 'integer',
            'offset_y' => 'integer',
            'exibir_no_mapa' => 'boolean',
            'ordem' => 'integer',
        ];
    }
}
