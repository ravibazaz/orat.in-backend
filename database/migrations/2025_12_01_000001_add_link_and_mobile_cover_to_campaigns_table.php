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
        Schema::table('campaigns', function (Blueprint $table) {
            if (!Schema::hasColumn('campaigns', 'campaign_link')) {
                $table->string('campaign_link')->nullable()->after('campaign_title');
            }
            if (!Schema::hasColumn('campaigns', 'mobile_cover')) {
                $table->string('mobile_cover')->nullable()->after('campaign_link');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            if (Schema::hasColumn('campaigns', 'mobile_cover')) {
                $table->dropColumn('mobile_cover');
            }
            if (Schema::hasColumn('campaigns', 'campaign_link')) {
                $table->dropColumn('campaign_link');
            }
        });
    }
};


