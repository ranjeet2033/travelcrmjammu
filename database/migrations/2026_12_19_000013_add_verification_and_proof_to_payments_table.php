<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('payments')) {
            return;
        }

        Schema::table('payments', function (Blueprint $table) {
            if (! Schema::hasColumn('payments', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('status');
            }
            if (! Schema::hasColumn('payments', 'verified_by')) {
                $table->string('verified_by', 120)->nullable()->after('is_verified');
            }
            if (! Schema::hasColumn('payments', 'proof_path')) {
                $table->string('proof_path')->nullable()->after('reference_no');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('payments')) {
            return;
        }

        Schema::table('payments', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['is_verified', 'verified_by', 'proof_path'],
                fn (string $column) => Schema::hasColumn('payments', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
