<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeReconhecimento extends Model
{
    protected $table = 'home_reconhecimentos';

    protected $fillable = [
        'ano',
        'texto_pt',
        'texto_en',
        'ordem',
    ];

    protected $casts = [
        'ano' => 'integer',
        'ordem' => 'integer',
    ];
}
