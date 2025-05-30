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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name_TH')->comment('ชื่อสำนักงาน เช่น Bangkok Office TH');
            $table->string('name_EN')->comment('ชื่อสำนักงาน เช่น Bangkok Office EN');           
            $table->string('address_TH')->comment('ที่อยู่สำนักงาน TH');
            $table->string('address_pEN')->comment('ที่อยู่สำนักงาน EN');
            $table->string('image')->nullable();
            $table->string('phone')->nullable()->comment('เบอร์โทรศัพท์');
            $table->string('email')->nullable()->comment('อีเมลติดต่อ');
            $table->string('google_maps_link')->nullable()->comment('ลิงก์ Google Maps');
            $table->text('openday_TH')->nullable()->comment('วันเปิด-ปิด  เช่น Monday - Friday TH');
            $table->text('openday_EN')->nullable()->comment('วันเปิด-ปิด  เช่น Monday - Friday 08:30 am - 17:30 pm EN');
            $table->text('openhours_TH')->nullable()->comment('เวลาเปิด-ปิดเช่น  08:30 am - 17:30 pm TH');
            $table->text('openhours_EN')->nullable()->comment('เวลาเปิด-ปิด เช่น  08:30 am - 17:30 pm ENo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
