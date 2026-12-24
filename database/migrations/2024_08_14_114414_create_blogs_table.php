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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('blog_title',200)->nullable();
            $table->string('blog_slug',200)->nullable();
            $table->longText('blog_short_desc')->nullable();
            $table->longText('blog_long_desc')->nullable();
            $table->string('blog_thumb_img',200)->nullable();
            $table->string('blog_img',200)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
