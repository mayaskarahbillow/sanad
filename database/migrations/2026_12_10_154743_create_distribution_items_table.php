<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distribution_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('distribution_id')
                ->constrained('distributions')
                ->restrictOnDelete();

            $table->foreignId('inventory_item_id')
                ->constrained('inventory_items')
                ->restrictOnDelete();

            $table->foreignId('stock_movement_id')
                ->unique()
                ->constrained('stock_movements')
                ->restrictOnDelete();

            $table->decimal('quantity', 12, 3);

            $table->timestamps();

            $table->unique([
                'distribution_id',
                'inventory_item_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distribution_items');
    }
};