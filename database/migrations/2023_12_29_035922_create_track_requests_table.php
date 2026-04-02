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
        Schema::create('track_requests', function (Blueprint $table) {
            $table->id();
            $table->string('movie');
            $table->string('audio_link');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('status_by')->nullable();
            $table->enum('status', [1 => 'pending', 2 => 'approved', 3 => 'rejected', 4 => 'exists']);

            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('status_by')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('track_request');
    }
};
