<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('exhibition_customers')) {
            Schema::create('exhibition_customers', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('name')->nullable();
                $table->string('phone_no', 32)->nullable();
                $table->string('email')->nullable();
                $table->text('permanent_address')->nullable();
                $table->text('delivery_address')->nullable();
                $table->date('dob')->nullable();
                $table->date('anniversarydate')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('exhibition_customers');
    }
};
