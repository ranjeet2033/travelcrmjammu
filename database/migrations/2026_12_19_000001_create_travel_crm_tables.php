<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('legal_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->text('address')->nullable();
            $table->string('timezone')->default('Asia/Calcutta');
            $table->string('default_currency', 10)->default('INR');
            $table->decimal('markup_percentage', 8, 2)->default(0);
            $table->json('settings')->nullable();
            $table->timestamps();
        });

        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('region')->nullable();
            $table->string('country')->default('India');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('trip_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('channel')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name');
            $table->string('symbol', 10)->default('₹');
            $table->decimal('exchange_rate', 12, 4)->default(1);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('tax_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('percentage', 6, 2)->default(0);
            $table->boolean('is_inclusive')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('cab_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('seating_capacity')->default(4);
            $table->unsignedInteger('luggage_capacity')->default(2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('color', 20)->default('#2563eb');
            $table->timestamps();
        });

        Schema::create('document_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('is_required')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('email');
            $table->string('subject')->nullable();
            $table->longText('body')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('release_notes', function (Blueprint $table) {
            $table->id();
            $table->string('version');
            $table->string('title');
            $table->text('summary')->nullable();
            $table->date('released_at')->nullable();
            $table->timestamps();
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('category')->index();
            $table->string('contact_person')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            $table->string('gst_number')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->string('trip_code')->unique();
            $table->string('guest_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('destination')->nullable();
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('trip_source_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('new_query')->index();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedInteger('nights')->default(0);
            $table->unsignedInteger('adults')->default(1);
            $table->unsignedInteger('children')->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->decimal('received_amount', 12, 2)->default(0);
            $table->decimal('due_amount', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('trip_quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained()->cascadeOnDelete();
            $table->string('quote_code')->unique();
            $table->string('title')->nullable();
            $table->string('status')->default('draft')->index();
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->date('valid_until')->nullable();
            $table->json('itinerary')->nullable();
            $table->timestamps();
        });

        Schema::create('trip_plan_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_code')->unique();
            $table->string('guest_name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('trip_source_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('travel_date')->nullable();
            $table->unsignedInteger('nights')->default(0);
            $table->unsignedInteger('adults')->default(1);
            $table->unsignedInteger('children')->default(0);
            $table->string('status')->default('pending')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->unsignedTinyInteger('star_rating')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();
            $table->string('meal_plan')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('hotel_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->string('room_type')->nullable();
            $table->string('meal_plan')->nullable();
            $table->date('season_start')->nullable();
            $table->date('season_end')->nullable();
            $table->decimal('rate', 12, 2)->default(0);
            $table->decimal('extra_bed_rate', 12, 2)->default(0);
            $table->string('currency', 10)->default('INR');
            $table->timestamps();
        });

        Schema::create('transport_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('cab_type_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedInteger('capacity')->default(4);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('transport_service_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transport_service_id')->constrained()->cascadeOnDelete();
            $table->date('season_start')->nullable();
            $table->date('season_end')->nullable();
            $table->decimal('rate', 12, 2)->default(0);
            $table->string('currency', 10)->default('INR');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('travel_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('duration')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('travel_activity_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_activity_id')->constrained()->cascadeOnDelete();
            $table->date('season_start')->nullable();
            $table->date('season_end')->nullable();
            $table->decimal('adult_rate', 12, 2)->default(0);
            $table->decimal('child_rate', 12, 2)->default(0);
            $table->string('currency', 10)->default('INR');
            $table->timestamps();
        });

        Schema::create('visas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->string('country');
            $table->string('visa_type');
            $table->unsignedInteger('processing_days')->default(7);
            $table->string('validity')->nullable();
            $table->decimal('rate', 12, 2)->default(0);
            $table->string('currency', 10)->default('INR');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->nullable()->unique();
            $table->foreignId('trip_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('hotel_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type')->default('hotel')->index();
            $table->string('service_name')->nullable();
            $table->date('check_in_date')->nullable();
            $table->date('check_out_date')->nullable();
            $table->unsignedInteger('nights')->default(0);
            $table->string('status')->default('pending')->index();
            $table->string('voucher_status')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('bank');
            $table->string('currency', 10)->default('INR');
            $table->decimal('balance', 14, 2)->default(0);
            $table->string('account_number')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('account_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('direction', ['incoming', 'outgoing'])->index();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('currency', 10)->default('INR');
            $table->date('due_date')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('status')->default('upcoming')->index();
            $table->string('payment_mode')->nullable();
            $table->string('reference_no')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('trip_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', ['credit', 'debit'])->index();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('currency', 10)->default('INR');
            $table->date('transaction_date')->nullable();
            $table->string('reference_no')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->string('priority')->default('normal');
            $table->string('status')->default('pending')->index();
            $table->timestamps();
        });

        Schema::create('crm_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('trip_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('message')->nullable();
            $table->string('type')->default('info');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('mail_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('direction', ['inbound', 'outbound'])->default('outbound');
            $table->string('from_email')->nullable();
            $table->string('to_email')->nullable();
            $table->string('subject')->nullable();
            $table->longText('body')->nullable();
            $table->string('status')->default('sent');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mail_messages');
        Schema::dropIfExists('crm_notifications');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('visas');
        Schema::dropIfExists('travel_activity_prices');
        Schema::dropIfExists('travel_activities');
        Schema::dropIfExists('transport_service_prices');
        Schema::dropIfExists('transport_services');
        Schema::dropIfExists('hotel_prices');
        Schema::dropIfExists('hotels');
        Schema::dropIfExists('trip_plan_requests');
        Schema::dropIfExists('trip_quotes');
        Schema::dropIfExists('trips');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('release_notes');
        Schema::dropIfExists('templates');
        Schema::dropIfExists('document_types');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('cab_types');
        Schema::dropIfExists('tax_types');
        Schema::dropIfExists('currencies');
        Schema::dropIfExists('trip_sources');
        Schema::dropIfExists('destinations');
        Schema::dropIfExists('teams');
        Schema::dropIfExists('organizations');
    }
};
