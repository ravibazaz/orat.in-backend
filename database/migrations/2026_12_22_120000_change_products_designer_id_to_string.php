<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Allow a product to have several designers: designer_id stores comma-separated IDs
     * (e.g. "16,19"), like category_id / occution_id / style_id. Existing single IDs are kept.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE products MODIFY designer_id VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations. Keeps only the first designer of each product.
     */
    public function down(): void
    {
        DB::statement("UPDATE products SET designer_id = SUBSTRING_INDEX(designer_id, ',', 1) WHERE designer_id LIKE '%,%'");
        DB::statement("UPDATE products SET designer_id = NULL WHERE designer_id = ''");
        DB::statement('ALTER TABLE products MODIFY designer_id INT NULL');
    }
};
