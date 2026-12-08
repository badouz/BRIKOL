<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            // Client
            $table->foreignId('client_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Artisan
            $table->foreignId('artisan_profile_id')
                  ->constrained('artisan_profiles')
                  ->cascadeOnDelete();

            // Service
            $table->foreignId('service_id')
                  ->constrained('services')
                  ->cascadeOnDelete();

            $table->dateTime('date_reservation');

            $table->text('description')->nullable();

            $table->string('status')->default('en_attente');

            $table->timestamps();

            $table->index('status');
            $table->index(['client_id', 'status']);
            $table->index(['artisan_profile_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};