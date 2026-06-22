<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_servis', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('kendaraan_id')->constrained('kendaraan')->cascadeOnDelete();
            $table->string('jenis_komponen');
            $table->unsignedInteger('interval_km')->nullable();
            $table->unsignedInteger('interval_bulan')->nullable();
            $table->date('servis_terakhir')->nullable();
            $table->unsignedInteger('odometer_servis_terakhir')->nullable();
            $table->timestamps();

            $table->index('kendaraan_id');
            $table->unique(['kendaraan_id', 'jenis_komponen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_servis');
    }
};
