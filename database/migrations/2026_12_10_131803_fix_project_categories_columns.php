<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $missingAr = !Schema::hasColumn('project_categories', 'name_ar');
        $missingEn = !Schema::hasColumn('project_categories', 'name_en');
        $missingDescription = !Schema::hasColumn('project_categories', 'description');
        $missingStatus = !Schema::hasColumn('project_categories', 'is_active');

        if (($missingAr || $missingEn) &&
            DB::table('project_categories')->exists()) {
            throw new \RuntimeException(
                'Existing categories require manual review.'
            );
        }

        Schema::table('project_categories', function (Blueprint $table) use (
            $missingAr,
            $missingEn,
            $missingDescription,
            $missingStatus
        ) {
            if ($missingAr) {
                $table->string('name_ar');
            }

            if ($missingEn) {
                $table->string('name_en');
            }

            if ($missingDescription) {
                $table->text('description')->nullable();
            }

            if ($missingStatus) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void
    {
        throw new \RuntimeException(
            'Rollback disabled to protect existing category data.'
        );
    }
};