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
        Schema::create('boards', function (Blueprint $table) {
            $table->id();
            $table->string('nameTH');
            $table->string('nameEN'); // ชื่อกรรมการ
            $table->string('positionTH'); // ตำแหน่ง
            $table->string('positionEN');
            $table->string('image')->nullable(); // รูปภาพกรรมการ
            $table->text('short_descTH')->nullable(); // รายละเอียดสั้น
            $table->text('short_descEN')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boards');
    }
};
