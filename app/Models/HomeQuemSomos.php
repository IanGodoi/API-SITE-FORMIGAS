<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeQuemSomos extends Model
{
    protected $table = 'home_quem_somos';

    protected $fillable = [
        'texto_pt',
        'texto_en',
    ];
}
