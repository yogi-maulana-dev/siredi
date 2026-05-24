<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ebook_shelves', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('color', 20)->default('emerald');
            $table->boolean('is_public')->default(false);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->index('user_id');
        });

        Schema::create('ebook_shelf_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('shelf_id');
            $table->unsignedBigInteger('ebook_id');
            $table->timestamp('added_at')->useCurrent();

            $table->foreign('shelf_id')->references('id')->on('ebook_shelves')->cascadeOnDelete();
            $table->foreign('ebook_id')->references('id')->on('ebooks')->cascadeOnDelete();
            $table->unique(['shelf_id', 'ebook_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ebook_shelf_items');
        Schema::dropIfExists('ebook_shelves');
    }
};
