<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lecturers', function (Blueprint $table) {
            $table->string('scholar_author_id', 64)->nullable()->after('scholar_url');
            $table->unsignedInteger('scholar_citations')->nullable()->after('scholar_author_id');
            $table->unsignedSmallInteger('scholar_h_index')->nullable()->after('scholar_citations');
            $table->unsignedSmallInteger('scholar_i10_index')->nullable()->after('scholar_h_index');
            $table->timestamp('scholar_synced_at')->nullable()->after('scholar_i10_index');
        });
    }

    public function down(): void
    {
        Schema::table('lecturers', function (Blueprint $table) {
            $table->dropColumn([
                'scholar_author_id',
                'scholar_citations',
                'scholar_h_index',
                'scholar_i10_index',
                'scholar_synced_at',
            ]);
        });
    }
};
