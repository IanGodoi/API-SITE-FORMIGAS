<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publicacao extends Model
{
    protected $table = 'publicacoes';

    protected $fillable = [
        'titulo_pt',
        'titulo_en',
        'descricao_pt',
        'descricao_en',
        'href_pt',
        'href_en',
        'disponivel',
        'ordem',
    ];

    protected function casts(): array
    {
        return [
            'disponivel' => 'boolean',
            'ordem' => 'integer',
        ];
    }
}
