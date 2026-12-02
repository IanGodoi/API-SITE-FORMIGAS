<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perguntas_frequentes', function (Blueprint $table) {

            $table->id();

            $table->string('pergunta_pt', 500);

            $table->string('pergunta_en', 500)
                ->nullable();

            $table->text('resposta_pt');

            $table->text('resposta_en')
                ->nullable();

            $table->unsignedInteger('ordem')
                ->index();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perguntas_frequentes');
    }
};
