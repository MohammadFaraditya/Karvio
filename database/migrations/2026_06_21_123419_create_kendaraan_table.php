<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendaraan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_kendaraan');
            $table->string('merk');
            $table->string('model');
            $table->year('tahun')->nullable();
            $table->string('plat_nomor')->unique();
            $table->unsignedInteger('odometer_terakhir')->default(0);
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('owner_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraan');
    }
};
