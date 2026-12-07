<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('artisans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('metier');
            $table->text('description')->nullable();
            $table->integer('experience')->default(0);
            $table->string('photo')->nullable();
            $table->string('telephone');
            $table->string('whatsapp')->nullable();
            $table->enum('statut', ['en_attente','valide','suspendu'])->default('en_attente');
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->decimal('note_moyenne', 3, 2)->default(0);
            $table->boolean('is_disponible')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('artisans');
    }
};