<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('aboutbannertwos', function (Blueprint $table) {
            $table->id();
            $table->string('headlineTH')->nullable();
            $table->string('headlineEN')->nullable();
            $table->text('contentTH')->nullable();
            $table->text('contentEN')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aboutbannertwos');
    }
};
