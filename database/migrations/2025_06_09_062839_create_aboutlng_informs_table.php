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
        Schema::create('aboutlng_informs', function (Blueprint $table) {
            $table->id();
            $table->Text('TopicTH')->nullable();
            $table->Text('TopicEN')->nullable();
            $table->Text('TextTH')->nullable();
            $table->Text('TextEN')->nullable();
            $table->Text('TexttwoTH')->nullable();
            $table->Text('TexttwoEN')->nullable();
            $table->longText('contentTH')->nullable();
            $table->longText('contentEN')->nullable();
            $table->Text('TopictwoTH')->nullable();
            $table->Text('TopictwoEN')->nullable();
            $table->longText('contenttwoTH')->nullable();
            $table->longText('contenttwoEN')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aboutlng_informs');
    }
};
