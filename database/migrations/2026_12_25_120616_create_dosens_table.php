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
        Schema::create('dosens', function (Blueprint $table) {
            $table->id();
            $table->string('nidn', 30)->unique();
            $table->string('nama');
            $table->string('gelar')->nullable();
            $table->string('jabatan_fungsional')->nullable();
            $table->string('bidang_keahlian')->nullable();
            $table->string('foto')->nullable();
            $table->foreignId('program_studi_id')->constrained('program_studis')->cascadeOnDelete();
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosens');
    }
};
