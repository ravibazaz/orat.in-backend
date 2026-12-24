<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Guest checkout: every guest checkout gets its own user row (user_type "guest") with a
     * placeholder login email, so a guest can never see another person's orders or addresses.
     * The real email the guest typed is kept in guest_email and used for order emails.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_guest')) {
                $table->boolean('is_guest')->default(false)->after('user_type');
            }
            if (!Schema::hasColumn('users', 'guest_email')) {
                $table->string('guest_email')->nullable()->after('is_guest');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_guest', 'guest_email']);
        });
    }
};
