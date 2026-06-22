<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harga_bbm', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('jenis_bbm');
            $table->decimal('harga_per_liter', 10, 2);
            $table->date('tanggal_berlaku');
            $table->timestamps();

            $table->index('tanggal_berlaku');
            $table->index('jenis_bbm');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harga_bbm');
    }
};
