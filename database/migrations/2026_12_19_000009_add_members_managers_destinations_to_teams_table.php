<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('teams')) {
            return;
        }

        Schema::table('teams', function (Blueprint $table) {
            if (! Schema::hasColumn('teams', 'members')) {
                $table->json('members')->nullable()->after('description');
            }
            if (! Schema::hasColumn('teams', 'managers')) {
                $table->json('managers')->nullable()->after('members');
            }
            if (! Schema::hasColumn('teams', 'destinations')) {
                $table->json('destinations')->nullable()->after('managers');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('teams')) {
            return;
        }

        Schema::table('teams', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['members', 'managers', 'destinations'],
                fn (string $column) => Schema::hasColumn('teams', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
