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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 70)->nullable();
            $table->string('country_code', 10);
            $table->string('phone_number', 20)->unique();

            $table->string('email', 191)->unique()->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();

            $table->string('gender', 20)->nullable();
            $table->integer('age')->nullable();
            $table->string('dob', 12)->nullable();

            $table->enum('sign_in_type', [1 => 'direct', 2 => 'google', 3 => 'facebook', 4 => 'twitter']);

            $table->unsignedInteger('otp')->nullable()->digits(6);
            $table->string('otp_generated_at', 20)->nullable();
            $table->string('otp_expired_at', 20)->nullable();
            $table->integer('is_otp_verified')->nullable();
            $table->integer('failed_otp_attempts')->nullable();

            $table->string('provider')->nullable();
            $table->string('provider_id')->nullable();
            $table->string('provider_secret')->nullable();
            $table->string('provider_recovery_keys')->nullable();

            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
