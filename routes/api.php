<?php

use Illuminate\Support\Facades\Route;

// AUTENTICAÇÃO
use App\Http\Controllers\AuthController;

// HOME
use App\Http\Controllers\HomeQuemSomosController;
use App\Http\Controllers\HomeImpactoController;
use App\Http\Controllers\HomeReconhecimentoController;

// SOBRE
use App\Http\Controllers\SobreQuemSomosController;
use App\Http\Controllers\SobreImpactoController;
use App\Http\Controllers\SobreTrajetoriaController;

// MINIFLORESTAS
use App\Http\Controllers\MiniflorestasOndeEstaoController;
use App\Http\Controllers\MiniflorestasOndeEstaoDadoController;
use App\Http\Controllers\MiniflorestaLocalController;

// PUBLICAÇÕES E IMPRENSA
use App\Http\Controllers\PublicacaoController;
use App\Http\Controllers\ImprensaController;

// CONTATO
use App\Http\Controllers\ParceriaController;
use App\Http\Controllers\PerguntaFrequenteController;

// CONFIGURAÇÕES
use App\Http\Controllers\ConfiguracaoController;


/*
|--------------------------------------------------------------------------
| AUTENTICAÇÃO
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->group(function () {

    Route::post(
        '/login',
        [AuthController::class, 'login']
    )->middleware('throttle:5,1');

    Route::middleware('auth:sanctum')->group(function () {

        Route::get(
            '/me',
            [AuthController::class, 'me']
        );

        Route::post(
            '/logout',
            [AuthController::class, 'logout']
        );

    });

});


/*
|--------------------------------------------------------------------------
| HOME - ROTAS PÚBLICAS
|--------------------------------------------------------------------------
*/

Route::prefix('home')->group(function () {

    // Quem somos

    Route::get(
        '/quem-somos',
        [HomeQuemSomosController::class, 'show']
    );

    // Impactos

    Route::get(
        '/impactos',
        [HomeImpactoController::class, 'index']
    );

    Route::get(
        '/impactos/{impacto}',
        [HomeImpactoController::class, 'show']
    );

    // Reconhecimentos

    Route::get(
        '/reconhecimentos',
        [HomeReconhecimentoController::class, 'index']
    );

    Route::get(
        '/reconhecimentos/{reconhecimento}',
        [HomeReconhecimentoController::class, 'show']
    );

});


/*
|--------------------------------------------------------------------------
| HOME - ROTAS ADMINISTRATIVAS
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')
    ->prefix('admin/home')
    ->group(function () {

        // Quem somos

        Route::put(
            '/quem-somos',
            [HomeQuemSomosController::class, 'update']
        );

        // Impactos

        Route::put(
            '/impactos/{impacto}',
            [HomeImpactoController::class, 'update']
        );

        // Reconhecimentos

        Route::patch(
            '/reconhecimentos/ordenar',
            [HomeReconhecimentoController::class, 'ordenar']
        );

        Route::post(
            '/reconhecimentos',
            [HomeReconhecimentoController::class, 'store']
        );

        Route::put(
            '/reconhecimentos/{reconhecimento}',
            [HomeReconhecimentoController::class, 'update']
        );

        Route::delete(
            '/reconhecimentos/{reconhecimento}',
            [HomeReconhecimentoController::class, 'destroy']
        );

    });


/*
|--------------------------------------------------------------------------
| SOBRE - ROTAS PÚBLICAS
|--------------------------------------------------------------------------
*/

Route::prefix('sobre')->group(function () {

    // Quem somos

    Route::get(
        '/quem-somos',
        [SobreQuemSomosController::class, 'show']
    );

    // Impactos

    Route::get(
        '/impactos',
        [SobreImpactoController::class, 'index']
    );

    Route::get(
        '/impactos/{impacto}',
        [SobreImpactoController::class, 'show']
    );

    // Nossa trajetória

    Route::get(
        '/trajetoria',
        [SobreTrajetoriaController::class, 'index']
    );

    Route::get(
        '/trajetoria/{evento}',
        [SobreTrajetoriaController::class, 'show']
    );

});


/*
|--------------------------------------------------------------------------
| SOBRE - ROTAS ADMINISTRATIVAS
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')
    ->prefix('admin/sobre')
    ->group(function () {

        // Quem somos

        Route::put(
            '/quem-somos',
            [SobreQuemSomosController::class, 'update']
        );

        // Impactos

        Route::patch(
            '/impactos/ordenar',
            [SobreImpactoController::class, 'ordenar']
        );

        Route::post(
            '/impactos',
            [SobreImpactoController::class, 'store']
        );

        Route::put(
            '/impactos/{impacto}',
            [SobreImpactoController::class, 'update']
        );

        Route::delete(
            '/impactos/{impacto}',
            [SobreImpactoController::class, 'destroy']
        );

        // Nossa trajetória

        Route::patch(
            '/trajetoria/ordenar',
            [SobreTrajetoriaController::class, 'ordenar']
        );

        Route::post(
            '/trajetoria',
            [SobreTrajetoriaController::class, 'store']
        );

        Route::put(
            '/trajetoria/{evento}',
            [SobreTrajetoriaController::class, 'update']
        );

        Route::delete(
            '/trajetoria/{evento}',
            [SobreTrajetoriaController::class, 'destroy']
        );

    });


/*
|--------------------------------------------------------------------------
| MINIFLORESTAS - ROTAS PÚBLICAS
|--------------------------------------------------------------------------
*/

Route::prefix('miniflorestas')->group(function () {

    // Onde estão - Texto introdutório

    Route::get(
        '/onde-estao',
        [MiniflorestasOndeEstaoController::class, 'show']
    );

    // Onde estão - Dados por região

    Route::get(
        '/onde-estao/dados',
        [MiniflorestasOndeEstaoDadoController::class, 'index']
    );

    Route::get(
        '/onde-estao/dados/totais',
        [MiniflorestasOndeEstaoDadoController::class, 'totais']
    );

    Route::get(
        '/onde-estao/dados/{dado}',
        [MiniflorestasOndeEstaoDadoController::class, 'show']
    )->whereNumber('dado');

    // Locais - Lista completa

    Route::get(
        '/locais',
        [MiniflorestaLocalController::class, 'index']
    );

    // Locais - Pontos do mapa

    Route::get(
        '/locais/mapa',
        [MiniflorestaLocalController::class, 'mapa']
    );

    // Locais - Totais

    Route::get(
        '/locais/totais',
        [MiniflorestaLocalController::class, 'totais']
    );

    // Locais - Buscar registro

    Route::get(
        '/locais/{local}',
        [MiniflorestaLocalController::class, 'show']
    )->whereNumber('local');

});


/*
|--------------------------------------------------------------------------
| MINIFLORESTAS - ROTAS ADMINISTRATIVAS
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')
    ->prefix('admin/miniflorestas')
    ->group(function () {

        // Onde estão - Texto introdutório

        Route::put(
            '/onde-estao',
            [MiniflorestasOndeEstaoController::class, 'update']
        );

        // Onde estão - Dados por região

        Route::patch(
            '/onde-estao/dados/ordenar',
            [MiniflorestasOndeEstaoDadoController::class, 'ordenar']
        );

        Route::post(
            '/onde-estao/dados',
            [MiniflorestasOndeEstaoDadoController::class, 'store']
        );

        Route::put(
            '/onde-estao/dados/{dado}',
            [MiniflorestasOndeEstaoDadoController::class, 'update']
        )->whereNumber('dado');

        Route::delete(
            '/onde-estao/dados/{dado}',
            [MiniflorestasOndeEstaoDadoController::class, 'destroy']
        )->whereNumber('dado');

        // Locais - Reordenar

        Route::patch(
            '/locais/ordenar',
            [MiniflorestaLocalController::class, 'ordenar']
        );

        // Locais - Cadastrar

        Route::post(
            '/locais',
            [MiniflorestaLocalController::class, 'store']
        );

        // Locais - Atualizar

        Route::put(
            '/locais/{local}',
            [MiniflorestaLocalController::class, 'update']
        )->whereNumber('local');

        // Locais - Excluir

        Route::delete(
            '/locais/{local}',
            [MiniflorestaLocalController::class, 'destroy']
        )->whereNumber('local');

    });


/*
|--------------------------------------------------------------------------
| PUBLICAÇÕES - ROTAS PÚBLICAS
|--------------------------------------------------------------------------
*/

Route::prefix('publicacoes')->group(function () {

    Route::get(
        '/',
        [PublicacaoController::class, 'index']
    );

    Route::get(
        '/{publicacao}',
        [PublicacaoController::class, 'show']
    )->whereNumber('publicacao');

});


/*
|--------------------------------------------------------------------------
| PUBLICAÇÕES - ROTAS ADMINISTRATIVAS
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')
    ->prefix('admin/publicacoes')
    ->group(function () {

        // Reordenar

        Route::patch(
            '/ordenar',
            [PublicacaoController::class, 'ordenar']
        );

        // Cadastrar

        Route::post(
            '/',
            [PublicacaoController::class, 'store']
        );

        // Atualizar

        Route::put(
            '/{publicacao}',
            [PublicacaoController::class, 'update']
        )->whereNumber('publicacao');

        // Excluir

        Route::delete(
            '/{publicacao}',
            [PublicacaoController::class, 'destroy']
        )->whereNumber('publicacao');

    });


/*
|--------------------------------------------------------------------------
| IMPRENSA - ROTAS PÚBLICAS
|--------------------------------------------------------------------------
*/

Route::prefix('imprensa')->group(function () {

    Route::get(
        '/',
        [ImprensaController::class, 'index']
    );

    Route::get(
        '/{materia}',
        [ImprensaController::class, 'show']
    )->whereNumber('materia');

});


/*
|--------------------------------------------------------------------------
| IMPRENSA - ROTAS ADMINISTRATIVAS
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')
    ->prefix('admin/imprensa')
    ->group(function () {

        // Reordenar

        Route::patch(
            '/ordenar',
            [ImprensaController::class, 'ordenar']
        );

        // Cadastrar com imagem

        Route::post(
            '/',
            [ImprensaController::class, 'store']
        );

        // Atualizar e substituir imagem

        Route::put(
            '/{materia}',
            [ImprensaController::class, 'update']
        )->whereNumber('materia');

        // Excluir

        Route::delete(
            '/{materia}',
            [ImprensaController::class, 'destroy']
        )->whereNumber('materia');

    });


/*
|--------------------------------------------------------------------------
| CONTATO - ROTAS PÚBLICAS
|--------------------------------------------------------------------------
*/

Route::prefix('contato')->group(function () {

    // Parcerias

    Route::get(
        '/parcerias',
        [ParceriaController::class, 'index']
    );

    Route::get(
        '/parcerias/{parceria}',
        [ParceriaController::class, 'show']
    )->whereNumber('parceria');

    // Perguntas frequentes

    Route::get(
        '/perguntas-frequentes',
        [PerguntaFrequenteController::class, 'index']
    );

    Route::get(
        '/perguntas-frequentes/{pergunta}',
        [PerguntaFrequenteController::class, 'show']
    )->whereNumber('pergunta');

});


/*
|--------------------------------------------------------------------------
| CONTATO - ROTAS ADMINISTRATIVAS
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')
    ->prefix('admin/contato')
    ->group(function () {

        /*
        | PARCERIAS
        */

        Route::patch(
            '/parcerias/ordenar',
            [ParceriaController::class, 'ordenar']
        );

        Route::post(
            '/parcerias',
            [ParceriaController::class, 'store']
        );

        Route::put(
            '/parcerias/{parceria}',
            [ParceriaController::class, 'update']
        )->whereNumber('parceria');

        Route::delete(
            '/parcerias/{parceria}',
            [ParceriaController::class, 'destroy']
        )->whereNumber('parceria');


        /*
        | PERGUNTAS FREQUENTES
        */

        Route::patch(
            '/perguntas-frequentes/ordenar',
            [PerguntaFrequenteController::class, 'ordenar']
        );

        Route::post(
            '/perguntas-frequentes',
            [PerguntaFrequenteController::class, 'store']
        );

        Route::put(
            '/perguntas-frequentes/{pergunta}',
            [PerguntaFrequenteController::class, 'update']
        )->whereNumber('pergunta');

        Route::delete(
            '/perguntas-frequentes/{pergunta}',
            [PerguntaFrequenteController::class, 'destroy']
        )->whereNumber('pergunta');

    });


/*
|--------------------------------------------------------------------------
| CONFIGURAÇÕES - ROTAS ADMINISTRATIVAS
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')
    ->prefix('admin/configuracoes')
    ->group(function () {

        // Buscar dados do usuário autenticado

        Route::get(
            '/',
            [ConfiguracaoController::class, 'show']
        );

        // Atualizar nome, usuário e senha

        Route::put(
            '/',
            [ConfiguracaoController::class, 'update']
        )->middleware('throttle:5,1');

    });
