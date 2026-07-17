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
            $table->decimal('downpayment', 12, 2)->nullable()->after('assembly');
            $table->decimal('monthly_installment', 12, 2)->nullable()->after('downpayment');
            $table->string('installment_plan')->nullable()->after('monthly_installment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn(['downpayment', 'monthly_installment', 'installment_plan']);
        });
    }
};
