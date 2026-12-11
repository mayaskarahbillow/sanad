<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('aid_request_id')
                ->unique()
                ->constrained('aid_requests')
                ->restrictOnDelete();

            $table->foreignId('warehouse_id')
                ->constrained('warehouses')
                ->restrictOnDelete();

            $table->foreignId('created_by')
                ->constrained('admins')
                ->restrictOnDelete();

            $table->date('distribution_date');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('distribution_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributions');
    }
};