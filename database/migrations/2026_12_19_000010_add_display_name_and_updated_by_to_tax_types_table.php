<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tax_types')) {
            return;
        }

        Schema::table('tax_types', function (Blueprint $table) {
            if (! Schema::hasColumn('tax_types', 'display_name')) {
                $table->string('display_name')->nullable()->after('name');
            }
            if (! Schema::hasColumn('tax_types', 'updated_by')) {
                $table->string('updated_by')->nullable()->after('is_active');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('tax_types')) {
            return;
        }

        Schema::table('tax_types', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['display_name', 'updated_by'],
                fn (string $column) => Schema::hasColumn('tax_types', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
