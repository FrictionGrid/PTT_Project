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
        Schema::create('company_contenttwos', function (Blueprint $table) {
            $table->id();
            $table->string('TopicTH')->nullable();
            $table->string('TopicEN')->nullable();
            $table->text('Topic_TH')->nullable();
            $table->text('Topic_EN')->nullable();
            $table->longText('contentTH')->nullable();
            $table->longText('contentEN')->nullable();
             $table->string('icon')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_contenttwos');
    }
};
