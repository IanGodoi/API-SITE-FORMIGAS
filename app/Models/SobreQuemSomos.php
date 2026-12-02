<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SobreQuemSomos extends Model
{
    protected $table = 'sobre_quem_somos';

    protected $fillable = [
        'texto_pt',
        'texto_en',
    ];
}
