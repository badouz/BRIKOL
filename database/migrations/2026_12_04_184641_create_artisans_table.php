<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artisans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('city_id')->constrained()->cascadeOnDelete();
            $table->string('profession');
            $table->text('description')->nullable();
            $table->unsignedTinyInteger('experience_years')->default(0);
            $table->string('photo')->nullable();
            $table->string('whatsapp_number');
            $table->boolean('whatsapp_notifications')->default(true);
            $table->boolean('is_available')->default(true);
            $table->enum('validation_status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending');
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->decimal('average_rating', 3, 2)->default(0.00);
            $table->unsignedInteger('reviews_count')->default(0);
            $table->unsignedInteger('profile_views')->default(0);
            $table->timestamps();

            $table->index(['city_id', 'validation_status', 'is_featured']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artisans');
    }
};