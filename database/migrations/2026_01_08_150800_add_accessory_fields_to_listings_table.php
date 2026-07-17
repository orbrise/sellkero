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
        Schema::table('listings', function (Blueprint $table) {
            // Device type for accessories (tablet, mobile, smart_watch)
            $table->string('device_type')->nullable()->after('pta_status');
            // Accessory type (charger type, cable type, etc.)
            $table->string('accessory_type')->nullable()->after('device_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn(['device_type', 'accessory_type']);
        });
    }
};
