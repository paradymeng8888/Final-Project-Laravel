<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('table_sessions')->cascadeOnDelete();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exchange_rate_id')->constrained()->restrictOnDelete();
            $table->decimal('subtotal_usd', 10, 2);
            $table->decimal('discount_usd', 10, 2)->default(0);
            $table->decimal('total_usd', 10, 2);
            $table->decimal('total_khr', 12, 0); // KHR has no cents
            $table->enum('status', ['draft', 'issued', 'paid', 'refunded'])->default('draft')->index();
            $table->timestamp('issued_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index('session_id');
            $table->index('store_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
