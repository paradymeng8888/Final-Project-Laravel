<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_item_size_store_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_item_size_id')->constrained()->cascadeOnDelete();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->decimal('price_usd_override', 10, 2);
            $table->timestamps();

            $table->unique(['menu_item_size_id', 'store_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_item_size_store_overrides');
    }
};
