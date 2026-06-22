<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_servis', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('kendaraan_id')->constrained('kendaraan')->cascadeOnDelete();
            $table->string('jenis_servis');
            $table->date('tanggal');
            $table->unsignedInteger('odometer');
            $table->decimal('biaya', 12, 2)->default(0);
            $table->string('bengkel')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('kendaraan_id');
            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_servis');
    }
};
