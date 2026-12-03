<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lecturer_id')->constrained()->cascadeOnDelete();
            $table->string('judul');
            $table->string('penulis')->nullable();
            $table->string('jurnal')->nullable();
            $table->year('tahun')->nullable();
            $table->string('jenis')->nullable();
            $table->string('doi')->nullable();
            $table->string('url')->nullable();
            $table->string('indeks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
