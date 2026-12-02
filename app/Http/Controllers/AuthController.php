<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Login do administrador.
     */
    public function login(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'user' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('user', $dados['user'])->first();

        if (
            !$user ||
            !Hash::check($dados['password'], $user->password)
        ) {
            return response()->json([
                'message' => 'Usuário ou senha incorretos.',
            ], 401);
        }

        $token = $user->createToken(
            'formigas-admin',
            ['*'],
            now()->addHours(8)
        )->plainTextToken;

        return response()->json([
            'message' => 'Login realizado com sucesso.',

            'token' => $token,

            'token_type' => 'Bearer',

            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'user' => $user->user,
            ],
        ]);
    }

    /**
     * Retorna o usuário autenticado.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'user' => $user->user,
        ]);
    }

    /**
     * Encerra a autenticação.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout realizado com sucesso.',
        ]);
    }
}
