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
        Schema::create('jadwal_seminars', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('jenis', 50);
            $table->string('mahasiswa_nama');
            $table->string('nim', 30);
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->string('ruangan', 100);
            $table->foreignId('dosen_id')->nullable()->constrained('dosens')->nullOnDelete();
            $table->foreignId('program_studi_id')->constrained('program_studis')->cascadeOnDelete();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_seminars');
    }
};
