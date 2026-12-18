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
        Schema::create('dishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_section_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('name', 120);
            $table->unsignedInteger('weight_g');
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('calories');
            $table->boolean('is_vegan')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dishes');
    }
};
