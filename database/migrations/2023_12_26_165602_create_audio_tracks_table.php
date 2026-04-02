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
        Schema::create('audio_tracks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('artist');
            $table->string('movie');
            $table->string('file_path')->unique();
            $table->string('quality', 50);
            $table->integer('duration'); // Assuming duration is in seconds, adjust as needed
            $table->unsignedBigInteger('uploaded_by');
            $table->enum('status', [1 => 'active', 2 => 'inactive']);
            $table->foreign('uploaded_by')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audio_tracks');
    }
};
