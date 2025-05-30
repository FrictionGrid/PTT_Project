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
        Schema::create('companytimelines', function (Blueprint $table) {
            $table->id();
            $table->text('date_TH');
            $table->text('date_EN');
            $table->string('image')->nullable();
            $table->text('text_TH');
            $table->text('text_EN');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companytimelines');
    }
};
