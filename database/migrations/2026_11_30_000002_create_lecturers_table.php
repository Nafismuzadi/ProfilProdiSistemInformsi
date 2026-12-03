<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lecturers', function (Blueprint $table) {
            $table->id();
            $table->string('nidn', 20)->unique();
            $table->string('nip', 30)->nullable();
            $table->string('nama');
            $table->string('gelar_depan')->nullable();
            $table->string('gelar_belakang')->nullable();
            $table->string('slug')->unique();
            $table->string('foto_path')->nullable();
            $table->string('cv_path')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('email_kampus')->nullable();
            $table->string('email_pribadi')->nullable();
            $table->string('no_hp', 30)->nullable();
            $table->text('alamat')->nullable();
            $table->string('jabatan_fungsional')->nullable();
            $table->string('pangkat_golongan')->nullable();
            $table->string('pendidikan_terakhir')->nullable();
            $table->string('bidang_keahlian')->nullable();
            $table->string('status')->default('aktif');
            $table->date('tanggal_bergabung')->nullable();
            $table->text('bio')->nullable();
            $table->string('scholar_url')->nullable();
            $table->string('scopus_id')->nullable();
            $table->string('orcid_id')->nullable();
            $table->string('sinta_id')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_published', 'is_featured', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lecturers');
    }
};
