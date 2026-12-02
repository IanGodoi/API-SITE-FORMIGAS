<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

use Laravel\Sanctum\PersonalAccessToken;

class ConfiguracaoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | BUSCAR DADOS DO USUÁRIO
    |--------------------------------------------------------------------------
    */

    public function show(
        Request $request
    ): JsonResponse
    {
        $usuario = $request->user();

        return response()->json([

            'id' => $usuario->id,

            'name' => $usuario->name,

            'user' => $usuario->user,

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | ATUALIZAR CONFIGURAÇÕES
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request
    ): JsonResponse
    {
        $usuario = $request->user();


        /*
         * Validar os dados recebidos.
         */

        $dados = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'user' => [
                'required',
                'string',
                'max:255',

                Rule::unique('users', 'user')
                    ->ignore($usuario->id),
            ],

            'current_password' => [
                'required',
                'string',
            ],

            'password' => [
                'nullable',
                'string',
                'min:12',
                'max:72',
                'confirmed',
            ],

        ], [

            'name.required' =>
                'Informe o nome do administrador.',

            'user.required' =>
                'Informe o nome de usuário.',

            'user.unique' =>
                'Este nome de usuário já está sendo utilizado.',

            'current_password.required' =>
                'Informe sua senha atual.',

            'password.min' =>
                'A nova senha deve possuir pelo menos 12 caracteres.',

            'password.confirmed' =>
                'A confirmação da nova senha não corresponde.',

        ]);


        /*
         * Verificar a senha atual.
         */

        if (!Hash::check(
            $dados['current_password'],
            $usuario->password
        )) {

            throw ValidationException::withMessages([

                'current_password' => [
                    'A senha atual está incorreta.',
                ],

            ]);

        }


        /*
         * Verificar se haverá alteração de senha.
         */

        $alterarSenha = !empty($dados['password']);

        if (
            $alterarSenha &&
            strlen($dados['password']) > 72
        ) {

            throw ValidationException::withMessages([

                'password' => [
                    'A nova senha excede o limite de 72 bytes.',
                ],

            ]);

        }


        /*
         * Identificar a sessão atual.
         */

        $tokenAtual = $usuario->currentAccessToken();


        /*
         * Atualizar os dados da conta.
         */

        DB::transaction(function () use (
            $usuario,
            $dados,
            $alterarSenha,
            $tokenAtual
        ) {

            $usuario->name = $dados['name'];

            $usuario->user = $dados['user'];


            /*
             * Alterar a senha somente quando
             * uma nova senha for informada.
             */

            if ($alterarSenha) {

                $usuario->password = Hash::make(
                    $dados['password']
                );

            }

            $usuario->save();


            /*
             * Caso a senha seja alterada,
             * encerrar as outras sessões.
             */

            if ($alterarSenha) {

                $tokens = $usuario->tokens();

                if (
                    $tokenAtual instanceof PersonalAccessToken
                ) {

                    $tokens->where(
                        'id',
                        '!=',
                        $tokenAtual->id
                    );

                }

                $tokens->delete();

            }

        });


        /*
         * Retornar os dados atualizados.
         */

        return response()->json([

            'message' =>
                'Configurações atualizadas com sucesso.',

            'data' => [

                'id' => $usuario->id,

                'name' => $usuario->name,

                'user' => $usuario->user,

            ],

        ]);
    }
}
