<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trip_sources', function (Blueprint $table) {
            $table->string('source_type', 20)->default('b2b')->after('name');
            $table->string('short_name', 50)->nullable()->after('source_type');
            $table->json('tags')->nullable()->after('channel');
            $table->json('teams')->nullable()->after('tags');
            $table->string('contact_name')->nullable()->after('teams');
            $table->string('contact_email')->nullable()->after('contact_name');
            $table->string('phone_code', 20)->default('91-IN')->after('contact_email');
            $table->string('contact_phone', 40)->nullable()->after('phone_code');
            $table->string('city', 120)->nullable()->after('contact_phone');
            $table->string('state', 120)->nullable()->after('city');
            $table->string('country', 120)->nullable()->after('state');
            $table->string('pin_code', 30)->nullable()->after('country');
            $table->string('street_address')->nullable()->after('pin_code');
            $table->string('locality')->nullable()->after('street_address');
            $table->string('landmark')->nullable()->after('locality');
            $table->string('billing_name')->nullable()->after('landmark');
            $table->text('billing_details')->nullable()->after('billing_name');
        });
    }

    public function down(): void
    {
        Schema::table('trip_sources', function (Blueprint $table) {
            $table->dropColumn([
                'source_type',
                'short_name',
                'tags',
                'teams',
                'contact_name',
                'contact_email',
                'phone_code',
                'contact_phone',
                'city',
                'state',
                'country',
                'pin_code',
                'street_address',
                'locality',
                'landmark',
                'billing_name',
                'billing_details',
            ]);
        });
    }
};
