<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            if (! Schema::hasColumn('accounts', 'association')) {
                $table->string('association', 40)->default('company')->after('type');
            }
            if (! Schema::hasColumn('accounts', 'description')) {
                $table->text('description')->nullable()->after('account_number');
            }
            if (! Schema::hasColumn('accounts', 'tags')) {
                $table->string('tags')->nullable()->after('description');
            }
            if (! Schema::hasColumn('accounts', 'visibility')) {
                $table->string('visibility', 40)->default('everyone')->after('tags');
            }
        });
    }

    public function down(): void
    {
        Schema::table('accounts', function (Blueprint $table) {
            foreach (['association', 'description', 'tags', 'visibility'] as $col) {
                if (Schema::hasColumn('accounts', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
