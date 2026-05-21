<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_item_store_overrides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_available')->nullable(); // null = use global default
            $table->string('note_en')->nullable();
            $table->string('note_kh')->nullable();
            $table->timestamps();

            $table->unique(['menu_item_id', 'store_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_item_store_overrides');
    }
};
