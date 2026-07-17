<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            // Mobile specific fields
            $table->foreignId('mobile_brand_id')->nullable()->after('attributes')->constrained('mobile_brands')->nullOnDelete();
            $table->foreignId('mobile_model_id')->nullable()->after('mobile_brand_id')->constrained('mobile_models')->nullOnDelete();
            $table->enum('pta_status', ['pta_approved', 'non_pta', 'jv'])->nullable()->after('mobile_model_id');
        });
        
        // Update condition enum to include 'for_parts'
        DB::statement("ALTER TABLE listings MODIFY COLUMN `condition` ENUM('new', 'used', 'refurbished', 'for_parts') DEFAULT 'used'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropForeign(['mobile_brand_id']);
            $table->dropForeign(['mobile_model_id']);
            $table->dropColumn(['mobile_brand_id', 'mobile_model_id', 'pta_status']);
        });
    }
};
