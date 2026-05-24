<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ebooks', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique()->index();
            $table->unsignedBigInteger('user_id')->comment('Uploader');
            $table->unsignedBigInteger('category_id');
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('author');
            $table->string('publisher')->nullable();
            $table->string('isbn')->nullable()->unique();
            $table->smallInteger('publication_year')->nullable();
            $table->string('language', 10)->default('id');
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('file_name');
            $table->string('file_type', 10)->comment('pdf|epub');
            $table->unsignedBigInteger('file_size')->comment('Bytes');
            $table->string('file_hash')->unique()->comment('SHA-256');
            $table->unsignedSmallInteger('total_pages')->nullable();
            $table->string('qr_code')->nullable()->comment('Path QR code image');
            $table->boolean('watermark_enabled')->default(true);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('allow_download')->default(false);
            $table->boolean('require_loan')->default(true)->comment('Wajib pinjam sebelum baca');
            $table->unsignedSmallInteger('loan_duration_days')->default(7);
            $table->unsignedInteger('view_count')->default(0);
            $table->unsignedInteger('download_count')->default(0);
            $table->unsignedInteger('loan_count')->default(0);
            $table->string('status')->default('active')->comment('active|inactive|archived');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('category_id')->references('id')->on('ebook_categories')->cascadeOnDelete();

            $table->index('status');
            $table->index('is_featured');
            $table->index('author');
            $table->index('publication_year');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ebooks');
    }
};
