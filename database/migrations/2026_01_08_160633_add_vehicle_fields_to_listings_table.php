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
            // Car/Vehicle specific fields
            $table->foreignId('car_make_id')->nullable()->after('smart_watch_brand_id')->constrained('car_makes')->nullOnDelete();
            $table->foreignId('car_model_id')->nullable()->after('car_make_id')->constrained('car_models')->nullOnDelete();
            $table->integer('kms_driven')->nullable()->after('car_model_id');
            $table->year('year')->nullable()->after('kms_driven');
            $table->string('fuel_type')->nullable()->after('year');
            $table->string('transmission')->nullable()->after('fuel_type');
            $table->string('body_type')->nullable()->after('transmission');
            $table->string('color')->nullable()->after('body_type');
            $table->integer('number_of_seats')->nullable()->after('color');
            $table->json('features')->nullable()->after('number_of_seats');
            $table->integer('number_of_owners')->nullable()->after('features');
            $table->string('registration_city')->nullable()->after('number_of_owners');
            $table->string('car_documents')->nullable()->after('registration_city');
            $table->string('assembly')->nullable()->after('car_documents');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropForeign(['car_make_id']);
            $table->dropForeign(['car_model_id']);
            $table->dropColumn([
                'car_make_id', 'car_model_id', 'kms_driven', 'year', 'fuel_type',
                'transmission', 'body_type', 'color', 'number_of_seats', 'features',
                'number_of_owners', 'registration_city', 'car_documents', 'assembly'
            ]);
        });
    }
};
