<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk membuat tabel log_aktivitas.
     */
    public function up(): void
    {
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('kendaraan_id')->constrained('kendaraan')->cascadeOnDelete();
            $table->foreignUuid('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('subjek_type', 50); // e.g. 'Kendaraan', 'Servis', 'BBM', 'Pajak', 'Jurnal', 'Anggota'
            $table->uuid('subjek_id')->nullable();
            $table->string('aksi', 50);        // e.g. 'tambah', 'edit', 'hapus', 'ubah_role'
            $table->text('deskripsi');
            $table->string('causer_nama')->nullable(); // Snapshot nama pengguna saat melakukan aksi
            $table->timestamps();

            // Index gabungan untuk pencarian cepat berdasarkan kendaraan dan waktu
            $table->index(['kendaraan_id', 'created_at']);
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
