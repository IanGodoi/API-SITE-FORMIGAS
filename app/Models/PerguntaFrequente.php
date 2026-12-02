<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerguntaFrequente extends Model
{
    protected $table = 'perguntas_frequentes';

    protected $fillable = [
        'pergunta_pt',
        'pergunta_en',
        'resposta_pt',
        'resposta_en',
        'ordem',
    ];

    protected function casts(): array
    {
        return [
            'ordem' => 'integer',
        ];
    }
}
