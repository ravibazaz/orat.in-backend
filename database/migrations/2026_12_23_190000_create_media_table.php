<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Media library (admin → Media Library): one row per file in public/upload/* and public/uploads,
 * with alt text and where it is used. Filled from the folders by MediaLibrary::sync().
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('media')) return;
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('path', 500)->unique();      // relative to public/, e.g. upload/banner/x.jpg
            $table->string('folder', 100)->index();     // upload/banner, uploads, ...
            $table->string('filename', 300)->index();
            $table->string('mime', 100)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('alt', 500)->nullable();
            $table->boolean('used')->nullable()->index(); // null = not checked yet
            $table->text('used_in')->nullable();          // JSON: ["products.product_thumbail", ...]
            $table->timestamp('usage_checked_at')->nullable();
            $table->timestamp('file_modified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
