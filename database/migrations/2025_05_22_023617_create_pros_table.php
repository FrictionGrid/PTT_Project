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
        Schema::create('pros', function (Blueprint $table) {
            $table->id();
            $table->string('announce_no');       
            $table->string('project_name');     
            $table->date('announce_date');       
            $table->string('file_path');   
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pros');
    }
};
