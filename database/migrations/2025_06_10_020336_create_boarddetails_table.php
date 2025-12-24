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
        Schema::create('boarddetails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_id')->constrained()->onDelete('cascade');
            $table->string('titleTH'); // หัวข้อเนื้อหา เช่น การศึกษา การอบรม
            $table->string('titleEN');
            $table->text('contentTH'); // รายละเอียดของหัวข้อนั้นๆ
            $table->text('contentEN');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boarddetails');
    }
};
