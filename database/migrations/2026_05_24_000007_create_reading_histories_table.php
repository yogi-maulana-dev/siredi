<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('ebook_id');
            $table->unsignedSmallInteger('last_page')->default(1);
            $table->unsignedSmallInteger('progress_percent')->default(0);
            $table->timestamp('last_read_at');
            $table->unsignedInteger('total_read_seconds')->default(0)->comment('Total waktu baca (detik)');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('ebook_id')->references('id')->on('ebooks')->cascadeOnDelete();
            $table->unique(['user_id', 'ebook_id']);
            $table->index('last_read_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_histories');
    }
};
