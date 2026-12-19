<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('destinations')) {
            return;
        }

        Schema::table('destinations', function (Blueprint $table) {
            if (! Schema::hasColumn('destinations', 'description')) {
                $table->text('description')->nullable()->after('currency');
            }
            if (! Schema::hasColumn('destinations', 'child_age_min')) {
                $table->unsignedTinyInteger('child_age_min')->default(6)->after('description');
            }
            if (! Schema::hasColumn('destinations', 'child_age_max')) {
                $table->unsignedTinyInteger('child_age_max')->default(18)->after('child_age_min');
            }
            if (! Schema::hasColumn('destinations', 'checkin_time')) {
                $table->string('checkin_time', 30)->default('12:00 PM')->after('child_age_max');
            }
            if (! Schema::hasColumn('destinations', 'checkout_time')) {
                $table->string('checkout_time', 30)->default('11:00 AM')->after('checkin_time');
            }
            if (! Schema::hasColumn('destinations', 'contact_numbers')) {
                $table->string('contact_numbers')->nullable()->after('checkout_time');
            }
            if (! Schema::hasColumn('destinations', 'created_by')) {
                $table->string('created_by', 120)->nullable()->after('is_active');
            }
            if (! Schema::hasColumn('destinations', 'meta')) {
                $table->json('meta')->nullable()->after('created_by');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('destinations')) {
            return;
        }

        Schema::table('destinations', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['description', 'child_age_min', 'child_age_max', 'checkin_time', 'checkout_time', 'contact_numbers', 'created_by', 'meta'],
                fn (string $column) => Schema::hasColumn('destinations', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
