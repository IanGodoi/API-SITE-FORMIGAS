<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('imprensa', function (Blueprint $table) {

            $table->id();

            $table->string('titulo_pt', 300);

            $table->string('titulo_en', 300)
                ->nullable();

            $table->string('logo', 2048);

            $table->string('alt_pt', 200);

            $table->string('alt_en', 200)
                ->nullable();

            $table->string('href_pt', 2048)
                ->nullable();

            $table->string('href_en', 2048)
                ->nullable();

            $table->unsignedInteger('ordem')
                ->index();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('imprensa');
    }
};
