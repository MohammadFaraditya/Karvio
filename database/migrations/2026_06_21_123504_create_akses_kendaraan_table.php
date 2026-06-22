<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('akses_kendaraan', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('kendaraan_id')->constrained('kendaraan')->cascadeOnDelete();
            $table->enum('role', ['Owner', 'Editor', 'Viewer'])->default('Viewer');
            $table->timestamp('invited_at')->nullable();

            $table->index('user_id');
            $table->index('kendaraan_id');
            $table->unique(['user_id', 'kendaraan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('akses_kendaraan');
    }
};
