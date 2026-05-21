<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('processed_by')->constrained('users')->restrictOnDelete();
            $table->enum('method', ['cash', 'card', 'aba_pay']);
            $table->decimal('amount_usd', 10, 2);
            $table->decimal('amount_khr', 12, 0);
            $table->timestamp('processed_at');
            $table->timestamps();

            $table->index('invoice_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
