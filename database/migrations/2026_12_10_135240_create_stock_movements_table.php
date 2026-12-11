<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('warehouse_stock_id')
                ->constrained('warehouse_stocks')
                ->restrictOnDelete();

            $table->foreignId('donation_id')
                ->nullable()
                ->unique()
                ->constrained('donations')
                ->restrictOnDelete();

            $table->foreignId('created_by')
                ->constrained('admins')
                ->restrictOnDelete();

            $table->string('type');
            $table->decimal('quantity', 12, 3);
            $table->date('movement_date');
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['type', 'movement_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};