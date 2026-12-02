<?php

namespace App\Http\Controllers;

use App\Models\SobreQuemSomos;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SobreQuemSomosController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | EXIBIR CONTEÚDO
    |--------------------------------------------------------------------------
    */

    public function show(): JsonResponse
    {
        $conteudo = SobreQuemSomos::findOrFail(1);

        return response()->json($conteudo);
    }

    /*
    |--------------------------------------------------------------------------
    | ATUALIZAR CONTEÚDO
    |--------------------------------------------------------------------------
    */

    public function update(Request $request): JsonResponse
    {
        $dados = $request->validate([

            'texto_pt' => [
                'required',
                'string',
                'max:1500',
            ],

            'texto_en' => [
                'nullable',
                'string',
                'max:1500',
            ],

        ]);

        $conteudo = SobreQuemSomos::findOrFail(1);

        $conteudo->update($dados);

        return response()->json([

            'message' => 'Conteúdo atualizado com sucesso.',

            'data' => $conteudo->fresh(),

        ]);
    }
}
