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
        Schema::table('orders', function (Blueprint $table): void {
            $table->decimal('customer_lat', 10, 7)->nullable()->after('notes');
            $table->decimal('customer_lng', 10, 7)->nullable()->after('customer_lat');
            $table->unsignedInteger('customer_distance_m')->nullable()->after('customer_lng');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn(['customer_lat', 'customer_lng', 'customer_distance_m']);
        });
    }
};
