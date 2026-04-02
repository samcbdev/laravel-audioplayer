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
        Schema::create('playlist_tracks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('playlist_id');
            $table->unsignedBigInteger('audio_track_id');
            $table->integer('position');
            $table->unsignedBigInteger('added_by');
            $table->enum('status', [1 => 'active', 2 => 'inactive']);

            $table->foreign('playlist_id')->references('id')->on('playlists');
            $table->foreign('audio_track_id')->references('id')->on('audio_tracks');
            $table->foreign('added_by')->references('id')->on('users');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('playlist_tracks');
    }
};
