<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Crm\AccountingController;
use App\Http\Controllers\Crm\BookingController;
use App\Http\Controllers\Crm\DashboardController;
use App\Http\Controllers\Crm\NotificationController;
use App\Http\Controllers\Crm\OrganizationController;
use App\Http\Controllers\Crm\ServiceController;
use App\Http\Controllers\Crm\SettingsController;
use App\Http\Controllers\Crm\SupplierController;
use App\Http\Controllers\Crm\TaskController;
use App\Http\Controllers\Crm\TripController;
use App\Http\Controllers\TravelCrmController;
use Illuminate\Support\Facades\Route;

// Original Laravel welcome page kept intact
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

// Public / Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/login/demo', [AuthController::class, 'demoLogin'])->name('login.demo');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
    Route::get('/two-factor-challenge', [AuthController::class, 'showTwoFactorChallenge'])->name('two-factor.challenge');
    Route::post('/two-factor-challenge', [AuthController::class, 'verifyTwoFactorChallenge'])->name('two-factor.verify');
});

// Authenticated Routes (Password Management, Logout, and Full Travel CRM)
Route::middleware('auth')->group(function () {
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'updatePassword'])->name('password.change.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard & Workflow Guide
    Route::get('/', [DashboardController::class, 'index'])->name('travelcrm.dashboard');
    Route::get('/index.html', [DashboardController::class, 'index'])->name('travelcrm.index');
    Route::post('/crm/dashboard/tasks/{task}/complete', [DashboardController::class, 'completeTask'])->name('crm.dashboard.tasks.complete');
    Route::get('/guide', [DashboardController::class, 'guide'])->name('travelcrm.guide');
    Route::get('/guide.html', [DashboardController::class, 'guide'])->name('travelcrm.guide.html');

    // Trips Module
    Route::prefix('crm/trips')->name('crm.trips.')->group(function () {
        Route::get('/', [TripController::class, 'index'])->name('index');
        Route::post('/', [TripController::class, 'store'])->name('store');
        Route::post('/import-csv', [TripController::class, 'importCsv'])->name('import-csv');
        Route::get('/new', [TripController::class, 'create'])->name('create');
        Route::get('/quotes', [TripController::class, 'quotes'])->name('quotes');
        Route::get('/quotes/builder', [TripController::class, 'quoteBuilder'])->name('quotes.builder');
        Route::post('/quotes', [TripController::class, 'storeQuote'])->name('quotes.store');
        Route::get('/quotes/{quote}/itinerary', [TripController::class, 'editItinerary'])->name('quotes.edit-itinerary');
        Route::put('/quotes/{quote}/itinerary', [TripController::class, 'updateItinerary'])->name('quotes.update-itinerary');
        Route::get('/quotes/{quote}/preview', [TripController::class, 'previewQuote'])->name('quotes.preview');
        Route::post('/quotes/{quote}/status', [TripController::class, 'updateQuoteStatus'])->name('quotes.status');
        Route::delete('/quotes/{quote}', [TripController::class, 'destroyQuote'])->name('quotes.destroy');
        Route::get('/sales-reports', [TripController::class, 'salesReports'])->name('sales-reports');
        Route::get('/plan-requests', [TripController::class, 'planRequests'])->name('plan-requests');
        Route::post('/plan-requests', [TripController::class, 'storePlanRequest'])->name('plan-requests.store');
        Route::post('/plan-requests/{planRequest}/convert', [TripController::class, 'convertPlanRequest'])->name('plan-requests.convert');
        Route::get('/mail-messages', [TripController::class, 'mailMessages'])->name('mail-messages');
        Route::post('/mail-messages', [TripController::class, 'storeMailMessage'])->name('mail-messages.store');
        Route::get('/check-in-out-reports', [TripController::class, 'checkInOutReports'])->name('check-in-out-reports');
        Route::get('/quote-bookings-diff', [TripController::class, 'quoteBookingsDiff'])->name('quote-bookings-diff');
        Route::get('/{trip}', [TripController::class, 'show'])->where('trip', '[a-zA-Z0-9_-]+')->name('show');
        Route::put('/{trip}', [TripController::class, 'update'])->name('update');
        Route::post('/{trip}/followup', [TripController::class, 'addFollowup'])->name('followup.store');
        Route::post('/{trip}/tags', [TripController::class, 'updateTags'])->name('tags.update');
        Route::post('/{trip}/cancel', [TripController::class, 'cancelQuery'])->name('cancel');
        Route::delete('/{trip}', [TripController::class, 'destroy'])->name('destroy');
    });

    // Bookings Module
    Route::prefix('crm/bookings')->name('crm.bookings.')->group(function () {
        Route::get('/hotels', [BookingController::class, 'hotelBookings'])->name('hotels');
        Route::post('/', [BookingController::class, 'store'])->name('store');
        Route::put('/{booking}', [BookingController::class, 'update'])->name('update');
        Route::delete('/{booking}', [BookingController::class, 'destroy'])->name('destroy');
        Route::get('/check-in-outs', [BookingController::class, 'hotelCheckInOuts'])->name('check-in-outs');
        Route::get('/operational-calendar', [BookingController::class, 'operationalCalendar'])->name('operational-calendar');
        Route::get('/operational', [BookingController::class, 'operational'])->name('operational');
        Route::get('/visa', [BookingController::class, 'visaBookings'])->name('visa');
        Route::get('/{booking}', [BookingController::class, 'show'])->whereNumber('booking')->name('show');
    });

    // Accounting Module
    Route::prefix('crm/accounting')->name('crm.accounting.')->group(function () {
        Route::get('/incoming-payments', [AccountingController::class, 'incomingPayments'])->name('incoming-payments');
        Route::get('/outgoing-payments', [AccountingController::class, 'outgoingPayments'])->name('outgoing-payments');
        Route::get('/payments/export', [AccountingController::class, 'exportPayments'])->name('payments.export');
        Route::post('/payments', [AccountingController::class, 'storePayment'])->name('payments.store');
        Route::post('/payments/{payment}/log', [AccountingController::class, 'logPayment'])->name('payments.log');
        Route::post('/payments/{payment}/verify', [AccountingController::class, 'verifyPayment'])->name('payments.verify');
        Route::post('/payments/{payment}/comment', [AccountingController::class, 'commentPayment'])->name('payments.comment');
        Route::delete('/payments/{payment}', [AccountingController::class, 'destroyPayment'])->name('payments.destroy');
        Route::get('/accounts', [AccountingController::class, 'accounts'])->name('accounts');
        Route::get('/accounts/new', [AccountingController::class, 'createAccount'])->name('accounts.create');
        Route::get('/accounts/merge', [AccountingController::class, 'mergeAccountsPage'])->name('accounts.merge');
        Route::post('/accounts/merge', [AccountingController::class, 'mergeAccounts'])->name('accounts.merge.store');
        Route::post('/accounts', [AccountingController::class, 'storeAccount'])->name('accounts.store');
        Route::put('/accounts/{account}', [AccountingController::class, 'updateAccount'])->name('accounts.update');
        Route::delete('/accounts/{account}', [AccountingController::class, 'destroyAccount'])->name('accounts.destroy');
        Route::get('/transactions', [AccountingController::class, 'transactions'])->name('transactions');
        Route::post('/transactions', [AccountingController::class, 'storeTransaction'])->name('transactions.store');
        Route::post('/transactions/transfer', [AccountingController::class, 'storeTransferTransaction'])->name('transactions.transfer');
        Route::get('/credit-consumption', [AccountingController::class, 'creditConsumption'])->name('credit-consumption');
        Route::post('/credit-consumption', [AccountingController::class, 'storeCreditUsage'])->name('credit-consumption.store');
        Route::post('/credit-consumption/topup', [AccountingController::class, 'topupWallet'])->name('credit-consumption.topup');
    });

    // Direct /crm/payments aliases
    Route::get('/crm/payments', [AccountingController::class, 'incomingPayments'])->name('crm.payments.index');
    Route::get('/crm/payments/incoming', [AccountingController::class, 'incomingPayments'])->name('crm.payments.incoming');
    Route::get('/crm/payments/outgoing', [AccountingController::class, 'outgoingPayments'])->name('crm.payments.outgoing');

    // Services Module
    Route::prefix('crm/services')->name('crm.services.')->group(function () {
        Route::get('/hotels', [ServiceController::class, 'hotels'])->name('hotels');
        Route::get('/hotels/{hotel}', [ServiceController::class, 'showHotel'])->whereNumber('hotel')->name('hotels.show');
        Route::post('/hotels', [ServiceController::class, 'storeHotel'])->name('hotels.store');
        Route::put('/hotels/{hotel}', [ServiceController::class, 'updateHotel'])->name('hotels.update');
        Route::delete('/hotels/{hotel}', [ServiceController::class, 'destroyHotel'])->name('hotels.destroy');

        Route::get('/hotel-prices', [ServiceController::class, 'hotelPrices'])->name('hotel-prices');
        Route::post('/hotel-prices', [ServiceController::class, 'storeHotelPrice'])->name('hotel-prices.store');
        Route::put('/hotel-prices/{hotelPrice}', [ServiceController::class, 'updateHotelPrice'])->name('hotel-prices.update');
        Route::delete('/hotel-prices/{hotelPrice}', [ServiceController::class, 'destroyHotelPrice'])->name('hotel-prices.destroy');

        Route::get('/transport', [ServiceController::class, 'transport'])->name('transport');
        Route::post('/transport', [ServiceController::class, 'storeTransport'])->name('transport.store');
        Route::put('/transport/{transportService}', [ServiceController::class, 'updateTransport'])->name('transport.update');
        Route::delete('/transport/{transportService}', [ServiceController::class, 'destroyTransport'])->name('transport.destroy');

        Route::get('/transport-prices', [ServiceController::class, 'transportPrices'])->name('transport-prices');
        Route::post('/transport-prices', [ServiceController::class, 'storeTransportPrice'])->name('transport-prices.store');
        Route::put('/transport-prices/{transportServicePrice}', [ServiceController::class, 'updateTransportPrice'])->name('transport-prices.update');
        Route::delete('/transport-prices/{transportServicePrice}', [ServiceController::class, 'destroyTransportPrice'])->name('transport-prices.destroy');

        Route::get('/activities', [ServiceController::class, 'activities'])->name('activities');
        Route::post('/activities', [ServiceController::class, 'storeActivity'])->name('activities.store');
        Route::put('/activities/{travelActivity}', [ServiceController::class, 'updateActivity'])->name('activities.update');
        Route::delete('/activities/{travelActivity}', [ServiceController::class, 'destroyActivity'])->name('activities.destroy');

        Route::get('/activity-prices', [ServiceController::class, 'activityPrices'])->name('activity-prices');
        Route::post('/activity-prices', [ServiceController::class, 'storeActivityPrice'])->name('activity-prices.store');
        Route::put('/activity-prices/{travelActivityPrice}', [ServiceController::class, 'updateActivityPrice'])->name('activity-prices.update');
        Route::delete('/activity-prices/{travelActivityPrice}', [ServiceController::class, 'destroyActivityPrice'])->name('activity-prices.destroy');

        Route::get('/data-drive', [ServiceController::class, 'dataDrive'])->name('data-drive');
        Route::post('/data-drive', [ServiceController::class, 'storeDataDrive'])->name('data-drive.store');
        Route::get('/data-drive/{item}/download', [ServiceController::class, 'downloadDataDrive'])->name('data-drive.download');
        Route::delete('/data-drive/{item}', [ServiceController::class, 'destroyDataDrive'])->name('data-drive.destroy');

        Route::get('/visa', [ServiceController::class, 'visa'])->name('visa');
        Route::post('/visa', [ServiceController::class, 'storeVisa'])->name('visa.store');
        Route::put('/visa/{visa}', [ServiceController::class, 'updateVisa'])->name('visa.update');
        Route::delete('/visa/{visa}', [ServiceController::class, 'destroyVisa'])->name('visa.destroy');
    });

    // Suppliers Module
    Route::prefix('crm/suppliers')->name('crm.suppliers.')->group(function () {
        Route::get('/tour-package', [SupplierController::class, 'tourPackage'])->name('tour-package');
        Route::get('/transport', [SupplierController::class, 'transport'])->name('transport');
        Route::get('/activity', [SupplierController::class, 'activity'])->name('activity');
        Route::get('/hotel', [SupplierController::class, 'hotel'])->name('hotel');
        Route::get('/visa', [SupplierController::class, 'visa'])->name('visa');
        Route::get('/export', [SupplierController::class, 'export'])->name('export');
        Route::get('/{supplier}', [SupplierController::class, 'show'])->whereNumber('supplier')->name('show');
        Route::post('/', [SupplierController::class, 'store'])->name('store');
        Route::put('/{supplier}', [SupplierController::class, 'update'])->name('update');
        Route::delete('/{supplier}', [SupplierController::class, 'destroy'])->name('destroy');
    });

    // Notifications Module
    Route::prefix('crm/notifications')->name('crm.notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/', [NotificationController::class, 'store'])->name('store');
        Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unread-count');
        Route::post('/read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
        Route::delete('/clear-read', [NotificationController::class, 'clearRead'])->name('clear-read');
        Route::post('/{notification}/read', [NotificationController::class, 'markRead'])->name('read');
        Route::post('/{notification}/unread', [NotificationController::class, 'markUnread'])->name('unread');
        Route::delete('/{notification}', [NotificationController::class, 'destroy'])->name('destroy');
    });

    // Tasks & Release Notes
    Route::prefix('crm/tasks')->name('crm.tasks.')->group(function () {
        Route::get('/', [TaskController::class, 'index'])->name('index');
        Route::post('/', [TaskController::class, 'store'])->name('store');
        Route::put('/{task}', [TaskController::class, 'update'])->name('update');
        Route::post('/{task}/toggle', [TaskController::class, 'toggleStatus'])->name('toggle');
        Route::delete('/{task}', [TaskController::class, 'destroy'])->name('destroy');
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
        Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
        Route::get('/release-notes', [TaskController::class, 'releaseNotes'])->name('release-notes');
    });

    // Organization, Repository & Settings
    Route::prefix('crm/organization')->name('crm.organization.')->group(function () {
        Route::get('/', [OrganizationController::class, 'index'])->name('index');
        Route::get('/settings', [OrganizationController::class, 'settings'])->name('settings');
        Route::get('/appearance', [OrganizationController::class, 'appearance'])->name('appearance');
        Route::get('/profile', [OrganizationController::class, 'profile'])->name('profile');
        Route::post('/profile', [OrganizationController::class, 'updateProfile'])->name('profile.update');
        Route::post('/brands', [OrganizationController::class, 'storeBrand'])->name('brands.store');
        Route::post('/brands/update', [OrganizationController::class, 'updateBrand'])->name('brands.update');
        Route::post('/brand-media', [OrganizationController::class, 'updateBrandMedia'])->name('brand-media.update');
        Route::post('/brand-items', [OrganizationController::class, 'storeBrandSubItem'])->name('brand-items.store');
        Route::put('/brand-items/{item}', [OrganizationController::class, 'updateBrandSubItem'])->name('brand-items.update');
        Route::get('/users', [OrganizationController::class, 'users'])->name('users');
        Route::get('/users/new', [OrganizationController::class, 'createUser'])->name('users.create');
        Route::post('/users', [OrganizationController::class, 'storeUser'])->name('users.store');
        Route::delete('/users/{user}', [OrganizationController::class, 'destroyUser'])->name('users.destroy');
        Route::post('/items/{module}', [OrganizationController::class, 'storeItem'])->where('module', '[a-z0-9-]+')->name('items.store');
        Route::post('/items/{item}/toggle', [OrganizationController::class, 'toggleItem'])->name('items.toggle');
        Route::delete('/items/{item}', [OrganizationController::class, 'destroyItem'])->name('items.destroy');
        Route::get('/teams', [OrganizationController::class, 'teams'])->name('teams');
        Route::get('/teams/new', [OrganizationController::class, 'createTeam'])->name('teams.create');
        Route::post('/teams', [OrganizationController::class, 'storeTeam'])->name('teams.store');
        Route::delete('/teams/{team}', [OrganizationController::class, 'destroyTeam'])->name('teams.destroy');
        Route::get('/destinations', [OrganizationController::class, 'destinations'])->name('destinations');
        Route::get('/destinations/new', [OrganizationController::class, 'createDestination'])->name('destinations.create');
        Route::post('/destinations', [OrganizationController::class, 'storeDestination'])->name('destinations.store');
        Route::get('/destinations/{destination}', [OrganizationController::class, 'showDestination'])->name('destinations.show');
        Route::put('/destinations/{destination}', [OrganizationController::class, 'updateDestination'])->name('destinations.update');
        Route::post('/destinations/{destination}/media', [OrganizationController::class, 'updateDestinationMedia'])->name('destinations.media');
        Route::post('/destinations/{destination}/bank', [OrganizationController::class, 'storeDestinationBank'])->name('destinations.bank.store');
        Route::delete('/destinations/{destination}/bank/{index}', [OrganizationController::class, 'destroyDestinationBank'])->name('destinations.bank.destroy');
        Route::delete('/destinations/{destination}', [OrganizationController::class, 'destroyDestination'])->name('destinations.destroy');
        Route::get('/trip-sources', [OrganizationController::class, 'tripSources'])->name('trip-sources');
        Route::get('/trip-sources/new', [OrganizationController::class, 'createTripSource'])->name('trip-sources.create');
        Route::get('/trip-sources/tags', [OrganizationController::class, 'tripSourceTags'])->name('trip-sources.tags');
        Route::get('/trip-sources/merge', [OrganizationController::class, 'mergeTripSourcesForm'])->name('trip-sources.merge.form');
        Route::post('/trip-sources/merge', [OrganizationController::class, 'mergeTripSources'])->name('trip-sources.merge');
        Route::get('/trip-sources/bulk-upload', [OrganizationController::class, 'bulkUploadTripSourcesForm'])->name('trip-sources.bulk-upload.form');
        Route::post('/trip-sources/bulk-upload', [OrganizationController::class, 'bulkUploadTripSources'])->name('trip-sources.bulk-upload');
        Route::get('/trip-sources/bulk-team-assign', [OrganizationController::class, 'bulkTeamAssignForm'])->name('trip-sources.bulk-team-assign.form');
        Route::post('/trip-sources/bulk-team-assign', [OrganizationController::class, 'bulkTeamAssign'])->name('trip-sources.bulk-team-assign');
        Route::get('/trip-sources/bulk-tag-assign', [OrganizationController::class, 'bulkTagAssignForm'])->name('trip-sources.bulk-tag-assign.form');
        Route::post('/trip-sources/bulk-tag-assign', [OrganizationController::class, 'bulkTagAssign'])->name('trip-sources.bulk-tag-assign');
        Route::get('/trip-sources/export', [OrganizationController::class, 'exportTripSourcesCsv'])->name('trip-sources.export');
        Route::post('/trip-sources', [OrganizationController::class, 'storeTripSource'])->name('trip-sources.store');
        Route::put('/trip-sources/{tripSource}', [OrganizationController::class, 'updateTripSource'])->name('trip-sources.update');
        Route::delete('/trip-sources/{tripSource}', [OrganizationController::class, 'destroyTripSource'])->name('trip-sources.destroy');
        Route::get('/currencies', [OrganizationController::class, 'currencies'])->name('currencies');
        Route::post('/currencies', [OrganizationController::class, 'storeCurrency'])->name('currencies.store');
        Route::post('/currencies/solidus', [OrganizationController::class, 'toggleCurrencySolidus'])->name('currencies.solidus');
        Route::delete('/currencies/{currency}', [OrganizationController::class, 'destroyCurrency'])->name('currencies.destroy');
        Route::post('/exchange-rates', [OrganizationController::class, 'storeExchangeRate'])->name('exchange-rates.store');
        Route::put('/exchange-rates/{item}', [OrganizationController::class, 'updateExchangeRate'])->name('exchange-rates.update');
        Route::get('/tax-types', [OrganizationController::class, 'taxTypes'])->name('tax-types');
        Route::post('/tax-types', [OrganizationController::class, 'storeTaxType'])->name('tax-types.store');
        Route::put('/tax-types/{taxType}', [OrganizationController::class, 'updateTaxType'])->name('tax-types.update');
        Route::delete('/tax-types/{taxType}', [OrganizationController::class, 'destroyTaxType'])->name('tax-types.destroy');
        Route::get('/cab-types', [OrganizationController::class, 'cabTypes'])->name('cab-types');
        Route::post('/cab-types', [OrganizationController::class, 'storeCabType'])->name('cab-types.store');
        Route::delete('/cab-types/{cabType}', [OrganizationController::class, 'destroyCabType'])->name('cab-types.destroy');
        Route::get('/tags', [OrganizationController::class, 'tags'])->name('tags');
        Route::get('/tags/new', [OrganizationController::class, 'createTag'])->name('tags.create');
        Route::post('/tags', [OrganizationController::class, 'storeTag'])->name('tags.store');
        Route::delete('/tags/{tag}', [OrganizationController::class, 'destroyTag'])->name('tags.destroy');
        Route::get('/document-types', [OrganizationController::class, 'documentTypes'])->name('document-types');
        Route::get('/document-types/new', [OrganizationController::class, 'createDocumentType'])->name('document-types.create');
        Route::post('/document-types', [OrganizationController::class, 'storeDocumentType'])->name('document-types.store');
        Route::delete('/document-types/{documentType}', [OrganizationController::class, 'destroyDocumentType'])->name('document-types.destroy');
        Route::post('/document-groups', [OrganizationController::class, 'storeDocumentGroup'])->name('document-groups.store');
        Route::get('/templates', [OrganizationController::class, 'templates'])->name('templates');
        Route::post('/templates/config/{tab}', [OrganizationController::class, 'updateTemplateConfig'])->where('tab', '[a-z-]+')->name('templates.config.update');
        Route::post('/templates', [OrganizationController::class, 'storeTemplate'])->name('templates.store');
        Route::delete('/templates/{template}', [OrganizationController::class, 'destroyTemplate'])->name('templates.destroy');
        Route::get('/automations', [OrganizationController::class, 'automations'])->name('automations');
        Route::get('/automations/new', [OrganizationController::class, 'createAutomation'])->name('automations.create');
        Route::post('/automations', [OrganizationController::class, 'storeAutomation'])->name('automations.store');
        Route::get('/automations/{item}/edit', [OrganizationController::class, 'editAutomation'])->name('automations.edit');
        Route::put('/automations/{item}', [OrganizationController::class, 'updateAutomation'])->name('automations.update');
        Route::post('/automations/{item}/run', [OrganizationController::class, 'runAutomation'])->name('automations.run');
        Route::get('/integrations', [OrganizationController::class, 'integrations'])->name('integrations');
        Route::get('/integrations/new', [OrganizationController::class, 'createIntegration'])->name('integrations.create');
        Route::post('/integrations', [OrganizationController::class, 'storeIntegration'])->name('integrations.store');
        Route::put('/integrations/{item}', [OrganizationController::class, 'updateIntegration'])->name('integrations.update');
        Route::get('/markup', [OrganizationController::class, 'markup'])->name('markup');
        Route::post('/markup', [OrganizationController::class, 'updateMarkup'])->name('markup.update');
        Route::get('/markup/new', [OrganizationController::class, 'createMarkupRule'])->name('markup.create');
        Route::post('/markup/rules', [OrganizationController::class, 'storeMarkupRule'])->name('markup.store');
        Route::get('/markup/rules/{item}/edit', [OrganizationController::class, 'editMarkupRule'])->name('markup.edit');
        Route::put('/markup/rules/{item}', [OrganizationController::class, 'updateMarkupRule'])->name('markup.update-rule');
        Route::get('/terms', [OrganizationController::class, 'terms'])->name('terms');
        Route::get('/terms/new', [OrganizationController::class, 'createTerms'])->name('terms.create');
        Route::post('/terms', [OrganizationController::class, 'storeTerms'])->name('terms.store');
        Route::get('/inclusions-exclusions', [OrganizationController::class, 'inclusionsExclusions'])->name('inclusions-exclusions');
        Route::get('/inclusions-exclusions/new', [OrganizationController::class, 'createInclusionsExclusions'])->name('inclusions-exclusions.create');
        Route::post('/inclusions-exclusions', [OrganizationController::class, 'storeInclusionsExclusions'])->name('inclusions-exclusions.store');
        Route::get('/customer-payment-preferences', [OrganizationController::class, 'customerPaymentPreferences'])->name('customer-payment-preferences');
        Route::get('/customer-payment-preferences/new', [OrganizationController::class, 'createCustomerPaymentPreference'])->name('customer-payment-preferences.create');
        Route::post('/customer-payment-preferences', [OrganizationController::class, 'storeCustomerPaymentPreference'])->name('customer-payment-preferences.store');
        Route::get('/supplier-payment-preferences', [OrganizationController::class, 'supplierPaymentPreferences'])->name('supplier-payment-preferences');
        Route::get('/supplier-payment-preferences/new', [OrganizationController::class, 'createSupplierPaymentPreference'])->name('supplier-payment-preferences.create');
        Route::post('/supplier-payment-preferences', [OrganizationController::class, 'storeSupplierPaymentPreference'])->name('supplier-payment-preferences.store');
        Route::get('/tourists', [OrganizationController::class, 'tourists'])->name('tourists');
        Route::get('/tourists/new', [OrganizationController::class, 'createTouristProfile'])->name('tourists.create');
        Route::post('/tourists', [OrganizationController::class, 'storeTouristProfile'])->name('tourists.store');
        Route::get('/report-activities', [OrganizationController::class, 'reportActivities'])->name('report-activities');
    });

    // Settings Module
    Route::prefix('crm/settings')->name('crm.settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'profile'])->name('profile');
        Route::post('/profile', [SettingsController::class, 'updateProfile'])->name('profile.update');
        Route::get('/security', [SettingsController::class, 'security'])->name('security');
        Route::post('/password', [SettingsController::class, 'updatePassword'])->name('password.update');
        Route::post('/two-factor/enable', [SettingsController::class, 'enableTwoFactor'])->name('two-factor.enable');
        Route::post('/two-factor/confirm', [SettingsController::class, 'confirmTwoFactor'])->name('two-factor.confirm');
        Route::post('/two-factor/recovery-codes', [SettingsController::class, 'regenerateRecoveryCodes'])->name('two-factor.recovery-codes');
        Route::delete('/two-factor', [SettingsController::class, 'disableTwoFactor'])->name('two-factor.disable');
        Route::post('/passkeys', [SettingsController::class, 'storePasskey'])->name('passkeys.store');
        Route::delete('/passkeys/{passkey}', [SettingsController::class, 'destroyPasskey'])->name('passkeys.destroy');
        Route::get('/logs', [SettingsController::class, 'logs'])->name('logs');
        Route::get('/appearance', [SettingsController::class, 'appearance'])->name('appearance');
        Route::post('/appearance', [SettingsController::class, 'updateAppearance'])->name('appearance.update');
    });

    // Dynamic screen overrides
    Route::get('/screens/notifications.html', [NotificationController::class, 'index'])->name('travelcrm.screen.notifications.html');
    Route::get('/screens/notifications', [NotificationController::class, 'index'])->name('travelcrm.screen.notifications');
    Route::get('/screens/settings.html', [SettingsController::class, 'profile'])->name('travelcrm.screen.settings.html');
    Route::get('/screens/settings', [SettingsController::class, 'profile'])->name('travelcrm.screen.settings');
    Route::get('/screens/settings-apperance.html', [SettingsController::class, 'appearance'])->name('travelcrm.screen.settings-appearance.html');
    Route::get('/screens/settings-apperance', [SettingsController::class, 'appearance'])->name('travelcrm.screen.settings-appearance');
    Route::get('/screens/org.html', [OrganizationController::class, 'index'])->name('travelcrm.screen.org.html');
    Route::get('/screens/org', [OrganizationController::class, 'index'])->name('travelcrm.screen.org');
    foreach ([
        'org-trip-destinations' => ['destinations', 'org-destinations'],
        'org-trip-sources' => ['tripSources', 'org-sources'],
        'org-teams' => ['teams', 'org-teams'],
        'org-users' => ['users', 'org-users'],
        'org-currencies' => ['currencies', 'org-currencies'],
        'org-tax-types' => ['taxTypes', 'org-tax-types'],
        'org-cab-types' => ['cabTypes', 'org-cab-types'],
        'org-tags' => ['tags', 'org-tags'],
        'org-document-types' => ['documentTypes', 'org-document-types'],
        'org-templates' => ['templates', 'org-templates'],
        'org-profile' => ['profile', 'org-profile'],
        'org-markup' => ['markup', 'org-markup'],
        'org-automations' => ['automations', 'org-automations'],
        'org-integrations' => ['integrations', 'org-integrations'],
        'org-terms-and-conditions' => ['terms', 'org-terms'],
        'org-inclusion-exclusion-presets' => ['inclusionsExclusions', 'org-inclusions'],
        'org-customer-payment-preferences' => ['customerPaymentPreferences', 'org-customer-prefs'],
        'org-supplier-payment-preferences' => ['supplierPaymentPreferences', 'org-supplier-prefs'],
        'org-tourists' => ['tourists', 'org-tourists'],
        'org-report-activities' => ['reportActivities', 'org-report-activities'],
    ] as $screen => [$method, $name]) {
        Route::get("/screens/{$screen}.html", [OrganizationController::class, $method])->name("travelcrm.screen.{$name}.html");
        Route::get("/screens/{$screen}", [OrganizationController::class, $method]);
    }

    foreach ([
        'org-users-new' => [OrganizationController::class, 'createUser'],
        'org-teams-new' => [OrganizationController::class, 'createTeam'],
        'org-trip-destinations-new' => [OrganizationController::class, 'createDestination'],
        'org-trip-sources-new' => [OrganizationController::class, 'createTripSource'],
        'org-trip-sources-tags' => [OrganizationController::class, 'tripSourceTags'],
        'org-trip-sources-merge' => [OrganizationController::class, 'mergeTripSourcesForm'],
        'org-trip-sources-upload' => [OrganizationController::class, 'bulkUploadTripSourcesForm'],
        'org-trip-sources-bulk-assign' => [OrganizationController::class, 'bulkTeamAssignForm'],
        'org-tags-new' => [OrganizationController::class, 'createTag'],
        'org-document-types-new' => [OrganizationController::class, 'createDocumentType'],
        'org-automations-new' => [OrganizationController::class, 'createAutomation'],
        'org-integrations-new' => [OrganizationController::class, 'createIntegration'],
        'org-markup-new' => [OrganizationController::class, 'createMarkupRule'],
        'org-terms-and-conditions-new' => [OrganizationController::class, 'createTerms'],
        'org-inclusion-exclusion-presets-new' => [OrganizationController::class, 'createInclusionsExclusions'],
        'org-customer-payment-preferences-new' => [OrganizationController::class, 'createCustomerPaymentPreference'],
        'org-supplier-payment-preferences-new' => [OrganizationController::class, 'createSupplierPaymentPreference'],
        'org-tourists-new' => [OrganizationController::class, 'createTouristProfile'],
        'trips-new' => [TripController::class, 'create'],
        'trips-90252-quotes' => [TripController::class, 'quotes'],
        'accounting-accounts-new' => [AccountingController::class, 'createAccount'],
        'accounting-accounts-merge' => [AccountingController::class, 'mergeAccountsPage'],
        'settings-security' => [SettingsController::class, 'security'],
        'settings-logs' => [SettingsController::class, 'logs'],
        'latest-release-notes' => [TaskController::class, 'releaseNotes'],
        'operational-bookings' => [BookingController::class, 'operational'],
    ] as $screen => $action) {
        Route::get("/screens/{$screen}", $action);
        Route::get("/screens/{$screen}.html", $action);
    }

    // Legacy creation links open the same forms as the corresponding CRM lists.
    foreach ([
        'hotels-new' => [ServiceController::class, 'hotels'],
        'transport-services-new' => [ServiceController::class, 'transport'],
        'travel-activities-new' => [ServiceController::class, 'activities'],
        'visa-new' => [ServiceController::class, 'visa'],
        'suppliers-new-2e78455a' => [SupplierController::class, 'activity'],
        'suppliers-new-771e709d' => [SupplierController::class, 'visa'],
        'suppliers-new-a3b855f4' => [SupplierController::class, 'hotel'],
        'suppliers-new-a626b2af' => [SupplierController::class, 'transport'],
        'suppliers-new-c4ff3335' => [SupplierController::class, 'tourPackage'],
    ] as $screen => $action) {
        foreach (['', '.html'] as $suffix) {
            Route::get("/screens/{$screen}{$suffix}", $action)->name("travelcrm.create.{$screen}{$suffix}");
        }
    }

    // Trips, Tasks, Bookings, Accounting, Services & Suppliers dynamic screen overrides
    Route::get('/screens/trips.html', [TripController::class, 'index']);
    Route::get('/screens/trips', [TripController::class, 'index']);
    Route::get('/screens/trips-90252-quotes.html', [TripController::class, 'quotes']);
    Route::get('/screens/trips-90252-quotes', [TripController::class, 'quotes']);
    Route::get('/screens/trip-sales-reports.html', [TripController::class, 'salesReports']);
    Route::get('/screens/trip-sales-reports', [TripController::class, 'salesReports']);
    Route::get('/screens/trip-plan-requests.html', [TripController::class, 'planRequests']);
    Route::get('/screens/trip-plan-requests', [TripController::class, 'planRequests']);
    Route::get('/screens/mail-messages.html', [TripController::class, 'mailMessages']);
    Route::get('/screens/mail-messages', [TripController::class, 'mailMessages']);
    Route::get('/screens/trip-check-in-out-reports.html', [TripController::class, 'checkInOutReports']);
    Route::get('/screens/trip-check-in-out-reports', [TripController::class, 'checkInOutReports']);
    Route::get('/screens/trip-quote-bookings-diff.html', [TripController::class, 'quoteBookingsDiff']);
    Route::get('/screens/trip-quote-bookings-diff', [TripController::class, 'quoteBookingsDiff']);

    Route::get('/screens/all-tasks.html', [TaskController::class, 'index']);
    Route::get('/screens/all-tasks', [TaskController::class, 'index']);

    Route::get('/screens/hotel-bookings.html', [BookingController::class, 'hotelBookings']);
    Route::get('/screens/hotel-bookings', [BookingController::class, 'hotelBookings']);
    Route::get('/screens/hotel-check-in-outs.html', [BookingController::class, 'hotelCheckInOuts']);
    Route::get('/screens/hotel-check-in-outs', [BookingController::class, 'hotelCheckInOuts']);
    Route::get('/screens/operational-bookings-calendar.html', [BookingController::class, 'operationalCalendar']);
    Route::get('/screens/operational-bookings-calendar', [BookingController::class, 'operationalCalendar']);
    Route::get('/screens/visa-bookings.html', [BookingController::class, 'visaBookings']);
    Route::get('/screens/visa-bookings', [BookingController::class, 'visaBookings']);

    Route::get('/screens/payments-incoming.html', [AccountingController::class, 'incomingPayments']);
    Route::get('/screens/payments-incoming', [AccountingController::class, 'incomingPayments']);
    Route::get('/screens/payments-outgoing.html', [AccountingController::class, 'outgoingPayments']);
    Route::get('/screens/payments-outgoing', [AccountingController::class, 'outgoingPayments']);
    Route::get('/screens/accounting-accounts.html', [AccountingController::class, 'accounts']);
    Route::get('/screens/accounting-accounts', [AccountingController::class, 'accounts']);
    Route::get('/screens/accounting-transactions.html', [AccountingController::class, 'transactions']);
    Route::get('/screens/accounting-transactions', [AccountingController::class, 'transactions']);
    Route::get('/screens/credit-consumption.html', [AccountingController::class, 'creditConsumption']);
    Route::get('/screens/credit-consumption', [AccountingController::class, 'creditConsumption']);

    Route::get('/screens/hotels.html', [ServiceController::class, 'hotels']);
    Route::get('/screens/hotels', [ServiceController::class, 'hotels']);
    Route::get('/screens/hotel-prices.html', [ServiceController::class, 'hotelPrices']);
    Route::get('/screens/hotel-prices', [ServiceController::class, 'hotelPrices']);
    Route::get('/screens/transport-services.html', [ServiceController::class, 'transport']);
    Route::get('/screens/transport-services', [ServiceController::class, 'transport']);
    Route::get('/screens/transport-service-prices.html', [ServiceController::class, 'transportPrices']);
    Route::get('/screens/transport-service-prices', [ServiceController::class, 'transportPrices']);
    Route::get('/screens/travel-activities.html', [ServiceController::class, 'activities']);
    Route::get('/screens/travel-activities', [ServiceController::class, 'activities']);
    Route::get('/screens/travel-activity-prices.html', [ServiceController::class, 'activityPrices']);
    Route::get('/screens/travel-activity-prices', [ServiceController::class, 'activityPrices']);
    Route::get('/screens/data-drive.html', [ServiceController::class, 'dataDrive']);
    Route::get('/screens/data-drive', [ServiceController::class, 'dataDrive']);
    Route::get('/screens/visa.html', [ServiceController::class, 'visa']);
    Route::get('/screens/visa', [ServiceController::class, 'visa']);

    Route::get('/screens/suppliers-tour-package.html', [SupplierController::class, 'tourPackage']);
    Route::get('/screens/suppliers-tour-package', [SupplierController::class, 'tourPackage']);
    Route::get('/screens/suppliers-transport.html', [SupplierController::class, 'transport']);
    Route::get('/screens/suppliers-transport', [SupplierController::class, 'transport']);
    Route::get('/screens/suppliers-activity.html', [SupplierController::class, 'activity']);
    Route::get('/screens/suppliers-activity', [SupplierController::class, 'activity']);
    Route::get('/screens/suppliers-hotel.html', [SupplierController::class, 'hotel']);
    Route::get('/screens/suppliers-hotel', [SupplierController::class, 'hotel']);
    Route::get('/screens/suppliers-visa.html', [SupplierController::class, 'visa']);
    Route::get('/screens/suppliers-visa', [SupplierController::class, 'visa']);

    // All 139 Blade screens (supports both /screens/trips and /screens/trips.html)
    Route::get('/screens/{screen}', [TravelCrmController::class, 'screen'])
        ->where('screen', '[a-zA-Z0-9._-]+')
        ->name('travelcrm.screen');

    // Legacy top-level shortcut redirects (accounting.html, leads.html, etc.)
    Route::get('/{page}', [TravelCrmController::class, 'page'])
        ->where('page', '^(?!up$)[a-zA-Z0-9._-]+$')
        ->name('travelcrm.page');
});
