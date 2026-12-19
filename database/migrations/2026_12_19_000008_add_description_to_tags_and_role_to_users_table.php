<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tags', function (Blueprint $table) {
            $table->string('description', 500)->nullable()->after('color');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 100)->default('Admin')->after('theme_preference');
            $table->string('phone', 40)->nullable()->after('role');
            $table->boolean('only_assigned_sources')->default(false)->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('tags', function (Blueprint $table) {
            $table->dropColumn('description');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'only_assigned_sources']);
        });
    }
};
