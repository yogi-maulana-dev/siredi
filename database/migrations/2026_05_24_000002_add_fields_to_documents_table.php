<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            // Fields needed by Document model but missing from original migration
            $table->text('description')->nullable();
            $table->string('language', 10)->default('id');
            $table->string('type')->nullable()->comment('skripsi|tesis|disertasi|jurnal|laporan');
            $table->string('rights')->nullable()->comment('Lisensi/hak cipta');
            $table->string('isbn_doi')->nullable()->comment('ISBN atau DOI');

            // Repository-specific fields
            $table->string('doc_type')->nullable()->comment('Jenis dokumen akademik');
            $table->string('supervisor')->nullable()->comment('Dosen pembimbing');
            $table->string('study_program')->nullable();
            $table->string('faculty')->nullable();
            $table->string('cover_image')->nullable()->comment('Path gambar cover');
            $table->unsignedBigInteger('approved_by')->nullable()->comment('User yang approve');
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->unsignedInteger('view_count')->default(0);

            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
            $table->index('doc_type');
            $table->index('faculty');
            $table->index('study_program');
            $table->index('approved_at');
        });

        // Fix status column to support submitted & rejected
        // We change to string type (PostgreSQL: drop check constraint)
        Schema::table('documents', function (Blueprint $table) {
            $table->string('status')->default('draft')->change();
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropColumn([
                'description','language','type','rights','isbn_doi',
                'doc_type','supervisor','study_program','faculty',
                'cover_image','approved_by','approved_at',
                'rejection_reason','view_count',
            ]);
        });
    }
};
