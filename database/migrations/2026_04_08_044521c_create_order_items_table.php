<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('menu_item_id')->constrained()->restrictOnDelete();
            $table->foreignId('menu_item_size_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name_en'); // snapshot at time of order
            $table->string('name_kh');
            $table->string('size_label')->nullable(); // snapshot (S / M / L)
            $table->decimal('unit_price_usd', 10, 2);
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->enum('status', ['pending', 'preparing', 'ready', 'served', 'voided'])->default('pending')->index();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
