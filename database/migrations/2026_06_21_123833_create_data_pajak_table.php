<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_pajak', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('kendaraan_id')->constrained('kendaraan')->cascadeOnDelete();
            $table->enum('jenis_pajak', ['Tahunan', '5 Tahunan']);
            $table->date('tanggal_jatuh_tempo');
            $table->decimal('biaya', 12, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('kendaraan_id');
            $table->index('tanggal_jatuh_tempo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_pajak');
    }
};
