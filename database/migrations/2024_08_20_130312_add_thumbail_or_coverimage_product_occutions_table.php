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
        Schema::table('product_occutions', function (Blueprint $table) {
            $table->string('campaign_id')->after('occution_slug')->nullable();
            $table->string('thumbnail')->after('campaign_id')->nullable();
            $table->string('cover')->after('thumbnail')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_occutions', function (Blueprint $table) {
            $table->dropColumn('campaign_id');
            $table->dropColumn('thumbnail');
            $table->dropColumn('cover');
        });
    }
};
