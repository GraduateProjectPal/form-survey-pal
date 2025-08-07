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
    Schema::create('form_submissions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('form_id')->constrained('forms')->onDelete('cascade');
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->enum('status', ['Belum Dikerjakan', 'Selesai'])->default('Belum Dikerjakan');
        $table->json('jawaban')->nullable(); // Menyimpan jawaban dalam format JSON
        $table->timestamp('submitted_at')->nullable();
        $table->timestamps();
        $table->unique(['form_id', 'user_id']); // Satu user hanya bisa submit satu kali per form
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_submissions');
    }
};
