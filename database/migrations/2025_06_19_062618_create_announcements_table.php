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
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
               $table->unsignedBigInteger('category_id');  // FK ไปยังตาราง categories
            $table->string('announce_number');          // เลขที่ประกาศ
            $table->string('name_th');                   // ชื่อประกาศภาษาไทย
            $table->string('name_en');                   // ชื่อประกาศภาษาอังกฤษ
            $table->string('date_th');                   // วันที่ไทย (เก็บเป็น text)
            $table->string('date_en');                   // วันที่อังกฤษ (เก็บเป็น text)
            $table->string('pdf_file')->nullable();      // path ของไฟล์ PDF
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
