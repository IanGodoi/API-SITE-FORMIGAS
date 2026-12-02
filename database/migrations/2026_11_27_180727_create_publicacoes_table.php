<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publicacoes', function (Blueprint $table) {

            $table->id();

            $table->string('titulo_pt', 300);

            $table->string('titulo_en', 300)
                ->nullable();

            $table->text('descricao_pt');

            $table->text('descricao_en')
                ->nullable();

            $table->string('href_pt', 2048)
                ->nullable();

            $table->string('href_en', 2048)
                ->nullable();

            $table->boolean('disponivel')
                ->default(true);

            $table->unsignedInteger('ordem')
                ->index();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publicacoes');
    }
};
