<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_store_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_hidden')->default(false);
            $table->unsignedSmallInteger('sort_order_override')->nullable();
            $table->timestamps();

            $table->unique(['category_id', 'store_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_store_overrides');
    }
};
