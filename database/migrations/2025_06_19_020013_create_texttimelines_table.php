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
        Schema::create('texttimelines', function (Blueprint $table) {
            $table->id();
             $table->Text('TopicTH')->nullable();
            $table->Text('TopicEN')->nullable();
            $table->Text('TextTH')->nullable();
            $table->Text('TextEN')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('texttimelines');
    }
};
