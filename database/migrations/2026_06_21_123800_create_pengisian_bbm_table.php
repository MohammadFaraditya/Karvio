<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengisian_bbm', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('kendaraan_id')->constrained('kendaraan')->cascadeOnDelete();
            $table->foreignUuid('harga_bbm_id')->constrained('harga_bbm');
            $table->date('tanggal');
            $table->decimal('total_harga', 12, 2);
            $table->decimal('liter', 8, 2);
            $table->unsignedInteger('odometer');
            $table->decimal('km_per_liter', 8, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('kendaraan_id');
            $table->index('tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengisian_bbm');
    }
};
