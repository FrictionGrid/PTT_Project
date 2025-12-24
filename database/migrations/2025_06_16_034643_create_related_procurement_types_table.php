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
        Schema::create('related_procurement_types', function (Blueprint $table) {
            $table->id();
               $table->string('nameTH')->comment('ชื่อประเภทที่เกี่ยวข้องกับงานจัดซื้อจัดจ้าง');
              $table->string('nameEN')->comment('ชื่อประเภทที่เกี่ยวข้องกับงานจัดซื้อจัดจ้าง');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('related_procurement_types');
    }
};
