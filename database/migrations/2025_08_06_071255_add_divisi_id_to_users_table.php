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
    Schema::table('users', function (Blueprint $table) {
        // Tambahkan kolom dan foreign key di sini
        $table->foreignId('divisi_id')
              ->nullable()
              ->after('role') // Opsional: menempatkan kolom setelah kolom 'role'
              ->constrained('divisi')
              ->onDelete('set null');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        // Logika untuk membatalkan migrasi (penting!)
        $table->dropForeign(['divisi_id']);
        $table->dropColumn('divisi_id');
    });
}
};
