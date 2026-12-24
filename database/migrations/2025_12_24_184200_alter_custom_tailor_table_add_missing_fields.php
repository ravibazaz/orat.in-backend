<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('exhibition_cartproduct_custom_tailor_details')) {
            Schema::table('exhibition_cartproduct_custom_tailor_details', function (Blueprint $table) {
                if (!Schema::hasColumn('exhibition_cartproduct_custom_tailor_details', 'under_bust')) {
                    $table->string('under_bust')->nullable()->after('bust');
                }
                if (!Schema::hasColumn('exhibition_cartproduct_custom_tailor_details', 'kurta_length')) {
                    $table->string('kurta_length')->nullable()->after('under_bust');
                }
                if (!Schema::hasColumn('exhibition_cartproduct_custom_tailor_details', 'knee_circumferences')) {
                    $table->string('knee_circumferences')->nullable()->after('waist');
                }
                if (!Schema::hasColumn('exhibition_cartproduct_custom_tailor_details', 'calf_circumferences')) {
                    $table->string('calf_circumferences')->nullable()->after('knee_circumferences');
                }
                if (!Schema::hasColumn('exhibition_cartproduct_custom_tailor_details', 'lower_waist')) {
                    $table->string('lower_waist')->nullable()->after('calf_circumferences');
                }
                if (!Schema::hasColumn('exhibition_cartproduct_custom_tailor_details', 'ankle_circumferences')) {
                    $table->string('ankle_circumferences')->nullable()->after('lower_waist');
                }
                if (!Schema::hasColumn('exhibition_cartproduct_custom_tailor_details', 'hip')) {
                    $table->string('hip')->nullable()->after('ankle_circumferences');
                }
                // Some backends use a typo 'eibow'; we keep it for compatibility, but also add a readable 'elbow' column if missing
                if (!Schema::hasColumn('exhibition_cartproduct_custom_tailor_details', 'elbow')) {
                    $table->string('elbow')->nullable()->after('eibow');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('exhibition_cartproduct_custom_tailor_details')) {
            Schema::table('exhibition_cartproduct_custom_tailor_details', function (Blueprint $table) {
                foreach ([
                    'under_bust', 'kurta_length', 'knee_circumferences', 'calf_circumferences',
                    'lower_waist', 'ankle_circumferences', 'hip', 'elbow'
                ] as $col) {
                    if (Schema::hasColumn('exhibition_cartproduct_custom_tailor_details', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
