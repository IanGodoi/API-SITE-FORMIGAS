<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sobre_trajetoria', function (Blueprint $table) {

            $table->id();

            $table->unsignedSmallInteger('ano');

            $table->text('texto_pt');

            $table->text('texto_en')->nullable();

            $table->unsignedInteger('ordem')->index();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sobre_trajetoria');
    }
};
