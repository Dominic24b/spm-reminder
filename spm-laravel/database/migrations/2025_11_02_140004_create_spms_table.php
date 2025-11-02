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
        Schema::create('spms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('employees')->onDelete('cascade');
            $table->string('jenis_laporan');
            $table->string('periode');
            $table->date('tanggal_mulai');
            $table->date('tanggal_deadline');
            $table->enum('status', ['Belum Lapor', 'Proses', 'Sudah Lapor']);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spms');
    }
};
