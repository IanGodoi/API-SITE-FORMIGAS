<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_reconhecimentos', function (Blueprint $table) {
            $table->id();

            $table->unsignedSmallInteger('ano');

            $table->string('texto_pt', 120);
            $table->string('texto_en', 120)->nullable();

            $table->unsignedInteger('ordem')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_reconhecimentos');
    }
};
