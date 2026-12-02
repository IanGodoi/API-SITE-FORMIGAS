<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'miniflorestas_onde_estao',
            function (Blueprint $table) {

                $table->id();

                $table->text('texto_pt');

                $table->text('texto_en')->nullable();

                $table->string('titulo_sp_pt', 150);

                $table->string('titulo_sp_en', 150)
                    ->nullable();

                $table->string('titulo_interior_pt', 150);

                $table->string('titulo_interior_en', 150)
                    ->nullable();

                $table->timestamps();

            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'miniflorestas_onde_estao'
        );
    }
};
