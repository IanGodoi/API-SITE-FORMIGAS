<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MiniflorestasOndeEstao extends Model
{
    protected $table = 'miniflorestas_onde_estao';

    protected $fillable = [

        'texto_pt',

        'texto_en',

        'titulo_sp_pt',

        'titulo_sp_en',

        'titulo_interior_pt',

        'titulo_interior_en',

    ];
}
