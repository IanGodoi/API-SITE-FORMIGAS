<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SobreTrajetoria extends Model
{
    protected $table = 'sobre_trajetoria';

    protected $fillable = [
        'ano',
        'texto_pt',
        'texto_en',
        'ordem',
    ];

    protected function casts(): array
    {
        return [
            'ano' => 'integer',
            'ordem' => 'integer',
        ];
    }
}
