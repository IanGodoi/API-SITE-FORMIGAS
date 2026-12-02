<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Imprensa extends Model
{
    protected $table = 'imprensa';

    protected $fillable = [
        'titulo_pt',
        'titulo_en',
        'logo',
        'alt_pt',
        'alt_en',
        'href_pt',
        'href_en',
        'ordem',
    ];

    protected function casts(): array
    {
        return [
            'ordem' => 'integer',
        ];
    }
}
