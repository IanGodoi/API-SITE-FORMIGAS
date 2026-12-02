<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parceria extends Model
{
    protected $table = 'parcerias';

    protected $fillable = [
        'nome',
        'imagem',
        'ordem',
    ];

    protected function casts(): array
    {
        return [
            'ordem' => 'integer',
        ];
    }
}
