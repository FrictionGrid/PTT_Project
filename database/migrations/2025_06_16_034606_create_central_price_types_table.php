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
        Schema::create('central_price_types', function (Blueprint $table) {
            $table->id();
            $table->string('nameTH')->comment('ชื่อประเภทราคากลาง');
            $table->string('nameEN')->comment('ชื่อประเภทราคากลาง');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('central_price_types');
    }
};
