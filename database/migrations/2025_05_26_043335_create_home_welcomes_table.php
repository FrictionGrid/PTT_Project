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
        Schema::create('home_welcomes', function (Blueprint $table) {
            $table->id();
            $table->text('topic_TH');
            $table->text('topic_EN');
            $table->text('text_TH');
            $table->text('text_EN');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_welcomes');
    }
};
