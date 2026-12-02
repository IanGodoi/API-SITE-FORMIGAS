<?php

namespace App\Http\Controllers;

use App\Models\MiniflorestasOndeEstao;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MiniflorestasOndeEstaoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | EXIBIR CONTEÚDO
    |--------------------------------------------------------------------------
    */

    public function show(): JsonResponse
    {
        $conteudo = MiniflorestasOndeEstao::findOrFail(1);

        return response()->json($conteudo);
    }

    /*
    |--------------------------------------------------------------------------
    | ATUALIZAR CONTEÚDO
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request
    ): JsonResponse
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

            'titulo_sp_pt' => [
                'required',
                'string',
                'max:150',
            ],

            'titulo_sp_en' => [
                'nullable',
                'string',
                'max:150',
            ],

            'titulo_interior_pt' => [
                'required',
                'string',
                'max:150',
            ],

            'titulo_interior_en' => [
                'nullable',
                'string',
                'max:150',
            ],

        ]);

        $conteudo = MiniflorestasOndeEstao::findOrFail(1);

        $conteudo->update($dados);

        return response()->json([

            'message' => 'Conteúdo atualizado com sucesso.',

            'data' => $conteudo->fresh(),

        ]);
    }
}
