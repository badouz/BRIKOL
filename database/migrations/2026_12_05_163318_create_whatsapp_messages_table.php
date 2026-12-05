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
    Schema::create('whatsapp_messages', function (Blueprint $table) {
        $table->id();

        $table->foreignId('booking_id')
              ->nullable()
              ->constrained('bookings')
              ->nullOnDelete();

        $table->foreignId('template_id')
              ->nullable()
              ->constrained('whatsapp_templates')
              ->nullOnDelete();

        $table->string('recipient');
        $table->text('content');
        $table->string('status');
        $table->text('error')->nullable();
        $table->integer('attempts');

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_messages');
    }
};
