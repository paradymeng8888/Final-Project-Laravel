<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name_en');
            $table->string('name_kh');
            $table->text('description_en')->nullable();
            $table->text('description_kh')->nullable();
            $table->string('image_url')->nullable();
            $table->decimal('base_price_usd', 10, 2);
            $table->boolean('is_available')->default(true)->index();
            $table->unsignedSmallInteger('prep_time_minutes')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->index('owner_id');
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
