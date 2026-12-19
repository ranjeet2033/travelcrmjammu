<?php

namespace Tests\Feature;

use App\Models\CabType;
use App\Models\Currency;
use App\Models\Destination;
use App\Models\DocumentType;
use App\Models\Organization;
use App\Models\OrganizationItem;
use App\Models\Tag;
use App\Models\TaxType;
use App\Models\Team;
use App\Models\Template;
use App\Models\TripSource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class OrganizationModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_organization_pages_and_destination_crud_work(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('crm.organization.destinations.store'), [
            'name' => 'Leh Ladakh',
            'region' => 'North India',
            'country' => 'India',
        ])->assertRedirect();

        $destination = Destination::where('name', 'Leh Ladakh')->first();
        $this->assertNotNull($destination);

        // Live destination appears on both /crm/organization/destinations and /screens/org.html
        $this->actingAs($user)->get(route('crm.organization.destinations', ['q' => 'Leh']))
            ->assertOk()
            ->assertSee('Leh Ladakh')
            ->assertSee('New Destination');

        $this->actingAs($user)->get('/screens/org.html')
            ->assertOk()
            ->assertSee('Leh Ladakh')
            ->assertSee('New Destination');

        // Dedicated New Destination page & multi-row batch save + validation
        $this->actingAs($user)->get(route('crm.organization.destinations.create'))
            ->assertOk()
            ->assertSee('New Destination')
            ->assertSee('+ Add More');

        $this->actingAs($user)->post(route('crm.organization.destinations.store'), [
            'destinations' => [
                ['name' => 'North East', 'short_name' => 'NE', 'currency' => 'USD'],
                ['name' => '', 'short_name' => 'SK', 'currency' => 'INR'],
            ],
        ])->assertSessionHasErrors(['destinations.1.name']);

        $this->actingAs($user)->post(route('crm.organization.destinations.store'), [
            'destinations' => [
                ['name' => 'North East', 'short_name' => 'NE', 'currency' => 'USD'],
                ['name' => 'Sikkim', 'short_name' => 'SK', 'currency' => 'INR'],
            ],
        ])->assertRedirect(route('crm.organization.destinations'));

        $this->assertDatabaseHas('destinations', ['name' => 'North East', 'short_name' => 'NE', 'currency' => 'USD']);
        $this->assertDatabaseHas('destinations', ['name' => 'Sikkim', 'short_name' => 'SK', 'currency' => 'INR']);

        $this->actingAs($user)->delete(route('crm.organization.destinations.destroy', $destination))
            ->assertRedirect();

        $this->assertDatabaseMissing('destinations', ['id' => $destination->id]);
    }

    public function test_organization_profile_markup_and_all_repository_cruds_work(): void
    {
        $user = User::factory()->create();

        // Profile & Markup
        $this->actingAs($user)->post(route('crm.organization.profile.update'), [
            'name' => 'Jammu Travel Hub',
            'legal_name' => 'Jammu Travel Pvt Ltd',
            'email' => 'ops@jammutravel.test',
            'timezone' => 'Asia/Kolkata',
            'default_currency' => 'INR',
        ])->assertRedirect();

        $this->actingAs($user)->post(route('crm.organization.markup.update'), [
            'markup_percentage' => 12.5,
        ])->assertRedirect();

        $org = Organization::first();
        $this->assertNotNull($org);
        $this->assertSame('Jammu Travel Hub', $org->name);
        $this->assertSame('12.50', (string) $org->markup_percentage);

        // Multi-Brand Profile + Contact Address + Billing Address + Bank Account
        $this->actingAs($user)->post(route('crm.organization.brands.store'), [
            'short_name' => 'ABC Travel Company',
            'official_name' => 'ABC Travel Pvt Ltd',
            'color_theme' => 'fuchsia',
            'destinations' => 'Flight, Kashmir',
            'phone_code' => '91-IN',
            'support_phone' => '8870008890',
            'auto_lock_days' => 15,
            'prefix_code' => 'ABC-',
            'min_markup' => 5,
            'sembark_branding' => 'disabled',
        ])->assertRedirect();

        $brand = OrganizationItem::where('module', 'brands')->where('title', 'ABC Travel Company')->firstOrFail();

        $this->actingAs($user)->post(route('crm.organization.brand-items.store'), [
            'sub_module' => 'brand-contact-addresses',
            'brand_key' => (string) $brand->id,
            'title' => 'HQs',
            'description' => 'Jaipur, Rajasthan, IN - 302021',
            'phone' => '+91-1234567890',
            'email' => 'test@test.com',
            'is_primary' => '1',
        ])->assertRedirect(route('crm.organization.profile', ['brand' => $brand->id]));

        $this->actingAs($user)->post(route('crm.organization.brand-items.store'), [
            'sub_module' => 'brand-billing-addresses',
            'brand_key' => (string) $brand->id,
            'title' => 'HQs - v2',
            'description' => 'Jaipur, Rajasthan, IN - 302021',
            'billing_details' => 'PAN: ABCDE1234A | GST: 00AAAAA1111A1Z1',
            'is_primary' => '1',
        ])->assertRedirect(route('crm.organization.profile', ['brand' => $brand->id]));

        $this->actingAs($user)->post(route('crm.organization.brand-items.store'), [
            'sub_module' => 'brand-bank-accounts',
            'brand_key' => (string) $brand->id,
            'title' => 'HDFC Bank',
            'description' => 'A/C: 50200012345678',
        ])->assertRedirect(route('crm.organization.profile', ['brand' => $brand->id]));

        $this->actingAs($user)->get(route('crm.organization.profile', ['brand' => $brand->id]))
            ->assertOk()
            ->assertSee('ABC Travel Company')
            ->assertSee('ABC-')
            ->assertSee('HQs - v2')
            ->assertSee('HDFC Bank');

        OrganizationItem::whereIn('module', ['brands', 'brand-contact-addresses', 'brand-billing-addresses', 'brand-bank-accounts'])->delete();

        // Trip Sources (New Page + Full Create + Edit Modal Update + Delete)
        $this->actingAs($user)->get(route('crm.organization.trip-sources.create'))
            ->assertOk()
            ->assertSee('New Trip Source')
            ->assertSee('B2B Agent / Online Marketplace');

        $this->actingAs($user)->post(route('crm.organization.trip-sources.store'), [
            'name' => 'Ram Travels',
            'source_type' => 'b2b',
            'short_name' => 'RAMTR',
            'tags' => 'B2B, North',
            'teams' => ['Sneha Team'],
            'contact_name' => 'Ram Sharma',
            'contact_email' => 'ram@travels.test',
            'phone_code' => '91-IN',
            'contact_phone' => '9876543210',
            'city' => 'Jaipur',
            'country' => 'India',
            'billing_name' => 'Ram Travels Pvt Ltd',
        ])->assertRedirect(route('crm.organization.trip-sources'));

        $source = TripSource::where('name', 'Ram Travels')->firstOrFail();
        $this->assertSame('RAMTR', $source->short_name);
        $this->assertSame('Jaipur', $source->city);
        $this->assertSame(['Sneha Team'], $source->teams);

        $this->actingAs($user)->put(route('crm.organization.trip-sources.update', $source), [
            'name' => 'Ram Travels Updated',
            'source_type' => 'direct',
            'short_name' => 'RAMUP',
            'teams' => ['FIT Team'],
        ])->assertRedirect();

        $freshSource = $source->fresh();
        $this->assertSame('Ram Travels Updated', $freshSource->name);
        $this->assertSame('direct', $freshSource->source_type);
        $this->assertSame('RAMUP', $freshSource->short_name);
        $this->assertSame(['FIT Team'], $freshSource->teams);

        $this->actingAs($user)->delete(route('crm.organization.trip-sources.destroy', $freshSource))->assertRedirect();

        // Trip Sources More Menu: Tags, Merge, Bulk Upload, Bulk Team/Tag Assign, Export CSV
        $primary = TripSource::create(['name' => 'Master Holidays', 'short_name' => 'MASTER', 'tags' => ['VIP']]);
        $duplicate = TripSource::create(['name' => 'Master Holidays Dup', 'short_name' => 'MASTDUP']);

        $this->actingAs($user)->get(route('crm.organization.trip-sources.tags'))->assertOk()->assertSee('Trip Source Tags');

        // Merge duplicate into primary
        $this->actingAs($user)->get(route('crm.organization.trip-sources.merge.form'))->assertOk()->assertSee('Merge Duplicate Trip Sources');
        $this->actingAs($user)->post(route('crm.organization.trip-sources.merge'), [
            'duplicate_ids' => [$duplicate->id],
            'primary_id' => $primary->id,
        ])->assertRedirect(route('crm.organization.trip-sources'));
        $this->assertDatabaseMissing('trip_sources', ['id' => $duplicate->id]);

        // Bulk Team Assign & Bulk Tag Assign
        $this->actingAs($user)->post(route('crm.organization.trip-sources.bulk-team-assign'), [
            'source_ids' => [$primary->id],
            'teams' => ['Sales Team'],
        ])->assertRedirect();
        $this->assertContains('Sales Team', $primary->fresh()->teams);

        $this->actingAs($user)->post(route('crm.organization.trip-sources.bulk-tag-assign'), [
            'source_ids' => [$primary->id],
            'tags' => ['Corporate'],
        ])->assertRedirect();
        $this->assertContains('Corporate', $primary->fresh()->tags);

        // Bulk CSV Upload
        $csvContent = "Name,Short Name,Tag,Contact Name,Email\nSky High Holidays,HGSVGH,\"Facebook, B2B\",Neha Gupta,neha@skyhigh.test\n";
        $csvFile = UploadedFile::fake()->createWithContent('sources.csv', $csvContent);
        $this->actingAs($user)->post(route('crm.organization.trip-sources.bulk-upload'), [
            'csv_file' => $csvFile,
            'teams' => ['FIT Team'],
        ])->assertRedirect(route('crm.organization.trip-sources'));
        $this->assertDatabaseHas('trip_sources', ['name' => 'Sky High Holidays', 'short_name' => 'HGSVGH']);

        // CSV Export
        $export = $this->actingAs($user)->get(route('crm.organization.trip-sources.export'));
        $export->assertOk();
        $this->assertStringContainsString('text/csv', (string) $export->headers->get('content-type'));

        TripSource::whereIn('name', ['Master Holidays', 'Sky High Holidays'])->delete();

        // Teams
        $this->actingAs($user)
            ->get(route('crm.organization.teams.create'))
            ->assertOk()
            ->assertSee('New Team')
            ->assertSee('Basic Details')
            ->assertSee('Team Members')
            ->assertSee('Team Managers')
            ->assertSee('Trip Destinations')
            ->assertSee('Save Details');

        $this->actingAs($user)->post(route('crm.organization.teams.store'), [
            'name' => 'Kashmir Operations',
            'members' => [$user->id],
            'managers' => [$user->id],
            'destinations' => ['Ladakh'],
        ])->assertRedirect(route('crm.organization.teams'));

        $team = Team::where('name', 'Kashmir Operations')->firstOrFail();
        $this->assertSame([$user->id], $team->members);
        $this->assertSame([$user->id], $team->managers);
        $this->assertSame(['Ladakh'], $team->destinations);
        $this->actingAs($user)->delete(route('crm.organization.teams.destroy', $team))->assertRedirect();

        // Currencies
        $this->actingAs($user)->post(route('crm.organization.currencies.store'), [
            'code' => 'USD',
            'name' => 'US Dollar',
            'symbol' => '$',
            'exchange_rate' => 83.5,
        ])->assertRedirect();
        $currency = Currency::where('code', 'USD')->firstOrFail();
        $this->actingAs($user)->delete(route('crm.organization.currencies.destroy', $currency))->assertRedirect();

        // Tax Types
        $this->actingAs($user)->post(route('crm.organization.tax-types.store'), [
            'name' => 'GST 5%',
            'percentage' => 5,
        ])->assertRedirect();
        $tax = TaxType::where('name', 'GST 5%')->firstOrFail();
        $this->actingAs($user)->delete(route('crm.organization.tax-types.destroy', $tax))->assertRedirect();

        // Cab Types
        $this->actingAs($user)->post(route('crm.organization.cab-types.store'), [
            'name' => 'Tempo Traveller',
            'seating_capacity' => 12,
        ])->assertRedirect();
        $cab = CabType::where('name', 'Tempo Traveller')->firstOrFail();
        $this->actingAs($user)->delete(route('crm.organization.cab-types.destroy', $cab))->assertRedirect();

        // Tags (New Tag page + color + description + Delete)
        $this->actingAs($user)->get(route('crm.organization.tags.create'))
            ->assertOk()
            ->assertSee('New Tag')
            ->assertSee('Sample Tag');

        $this->actingAs($user)->post(route('crm.organization.tags.store'), [
            'name' => 'VIP Honeymoon',
            'color' => '#db2777',
            'description' => 'Priority honeymoon inquiries',
        ])->assertRedirect(route('crm.organization.tags'));

        $tag = Tag::where('name', 'VIP Honeymoon')->firstOrFail();
        $this->assertSame('Priority honeymoon inquiries', $tag->description);
        $this->actingAs($user)->get(route('crm.organization.tags'))
            ->assertOk()
            ->assertSee('VIP Honeymoon')
            ->assertSee('Priority honeymoon inquiries');
        $this->actingAs($user)->delete(route('crm.organization.tags.destroy', $tag))->assertRedirect();

        // Document Types & Document Groups (New Document Type with destinations + Create Document Group)
        $this->actingAs($user)->get(route('crm.organization.document-types.create'))
            ->assertOk()
            ->assertSee('New Document Type');

        $this->actingAs($user)->post(route('crm.organization.document-types.store'), [
            'name' => 'Passport Copy',
            'destinations' => ['Kashmir', 'Andaman'],
            'is_required' => true,
        ])->assertRedirect(route('crm.organization.document-types'));

        $doc = DocumentType::where('name', 'Passport Copy')->firstOrFail();
        $this->assertSame(['Kashmir', 'Andaman'], $doc->destinations);
        $this->actingAs($user)->get(route('crm.organization.document-types'))
            ->assertOk()
            ->assertSee('Passport Copy')
            ->assertSee('Kashmir');

        $this->actingAs($user)->post(route('crm.organization.document-groups.store'), [
            'title' => 'Japan',
            'documents' => ['Passport Copy', 'Visa'],
        ])->assertRedirect(route('crm.organization.document-types', ['tab' => 'groups']));

        $docGroup = OrganizationItem::where('module', 'document-groups')->firstOrFail();
        $this->actingAs($user)->get(route('crm.organization.document-types', ['tab' => 'groups']))
            ->assertOk()
            ->assertSee('Japan')
            ->assertSee('Passport Copy, Visa');
        $this->actingAs($user)->delete(route('crm.organization.items.destroy', $docGroup))->assertRedirect();
        $this->actingAs($user)->delete(route('crm.organization.document-types.destroy', $doc))->assertRedirect();

        // Template Configurations (all 6 tabs + Edit save)
        foreach ([
            'quote-email' => 'Quote Email Template Configurations',
            'quote-pdf' => 'Quote Pdf Template Configurations',
            'proforma-invoice' => 'Proforma Invoice Template Configurations',
            'trip-voucher' => 'Trip Voucher Template Configurations',
            'hotel-enquiry-email' => 'Hotel Booking Enquiry Email Template Configuration',
            'activity-voucher-email' => 'Activity Voucher Template Configurations',
        ] as $tab => $heading) {
            $this->actingAs($user)->get(route('crm.organization.templates', ['tab' => $tab]))
                ->assertOk()
                ->assertSee($heading);
        }

        $this->actingAs($user)->post(route('crm.organization.templates.config.update', 'proforma-invoice'), [
            'title_customization' => 'GST Tax Invoice',
            'default_hsn_sac' => '998551',
            'show_place_of_supply' => 'Yes',
            'show_payment_schedules' => 'Yes',
        ])->assertRedirect(route('crm.organization.templates', ['tab' => 'proforma-invoice']));

        $this->actingAs($user)->get(route('crm.organization.templates', ['tab' => 'proforma-invoice']))
            ->assertOk()
            ->assertSee('GST Tax Invoice')
            ->assertSee('998551');

        Template::where('type', 'config:proforma-invoice')->delete();

        // Templates
        $this->actingAs($user)->post(route('crm.organization.templates.store'), [
            'name' => 'Welcome Quote',
            'type' => 'email',
            'subject' => 'Your Trip Quote',
            'body' => 'Hello!',
        ])->assertRedirect();
        $tpl = Template::where('name', 'Welcome Quote')->firstOrFail();
        $this->actingAs($user)->delete(route('crm.organization.templates.destroy', $tpl))->assertRedirect();

        // Users CRUD (Invite Member page + roles + phone + visibility)
        $this->actingAs($user)->get(route('crm.organization.users.create'))
            ->assertOk()
            ->assertSee('Invite Member')
            ->assertSee('Visibility Settings');

        $this->actingAs($user)->post(route('crm.organization.users.store'), [
            'name' => 'New Org Agent',
            'email' => 'orgagent@sembark.com',
            'phone_code' => '91-IN',
            'phone' => '9876543210',
            'roles' => ['Sales Person'],
            'only_assigned_sources' => '1',
        ])->assertRedirect(route('crm.organization.users'));

        $createdUser = User::where('email', 'orgagent@sembark.com')->firstOrFail();
        $this->assertSame('Sales Person', $createdUser->role);
        $this->assertTrue((bool) $createdUser->only_assigned_sources);
        $this->actingAs($user)->get(route('crm.organization.users', ['q' => 'New Org Agent']))
            ->assertOk()
            ->assertSee('New Org Agent')
            ->assertSee('Sales Person');
        $this->actingAs($user)->delete(route('crm.organization.users.destroy', $createdUser))->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $createdUser->id]);

        // Supplier Payment Preferences (4 category tabs + multi-installment New Preference)
        foreach (['package', 'hotel', 'activity', 'transport'] as $cat) {
            $this->actingAs($user)->get(route('crm.organization.supplier-payment-preferences', ['category' => $cat]))
                ->assertOk()
                ->assertSee(ucfirst($cat).' Payment Preferences');
        }

        $this->actingAs($user)->get(route('crm.organization.supplier-payment-preferences.create', ['category' => 'hotel']))
            ->assertOk()
            ->assertSee('New Preference')
            ->assertSee('Reference Event');

        $this->actingAs($user)->post(route('crm.organization.supplier-payment-preferences.store'), [
            'category' => 'hotel',
            'rules' => [
                ['reference' => 'Booking Date', 'offset' => 0, 'share' => 40],
                ['reference' => 'Checkin Date', 'offset' => -7, 'share' => 60],
            ],
        ])->assertRedirect(route('crm.organization.supplier-payment-preferences', ['category' => 'hotel']));

        $pref = OrganizationItem::where('module', 'supplier-payment-preferences:hotel')->firstOrFail();
        $this->assertSame('40% on Booking Date, 60% 7 days before Checkin Date', $pref->description);
        $this->actingAs($user)->get(route('crm.organization.supplier-payment-preferences', ['category' => 'hotel', 'q' => 'Checkin']))
            ->assertOk()
            ->assertSee('40% on Booking Date, 60% 7 days before Checkin Date');
        $this->actingAs($user)->delete(route('crm.organization.items.destroy', $pref))->assertRedirect();

        // Customer Payment Preferences (New page + Conditions + Instalments Breakdown)
        $this->actingAs($user)->get(route('crm.organization.customer-payment-preferences.create'))
            ->assertOk()
            ->assertSee('New Customer Payment Preference')
            ->assertSee('Define Conditions')
            ->assertSee('Instalments Breakdown');

        $this->actingAs($user)->post(route('crm.organization.customer-payment-preferences.store'), [
            'condition_package_amount' => '1',
            'min_package_amount' => 2000,
            'rules' => [
                ['reference' => 'Trip Conversion', 'offset' => 0, 'share' => 50],
                ['reference' => 'Trip End', 'offset' => 0, 'share' => 50],
            ],
        ])->assertRedirect(route('crm.organization.customer-payment-preferences'));

        $cpp = OrganizationItem::where('module', 'customer-payment-preferences')->firstOrFail();
        $this->assertSame('50% on Trip Conversion • 50% on Trip End', $cpp->description);
        $this->assertSame('Package > INR 2000.00', $cpp->meta['condition_summary']);
        $this->actingAs($user)->get(route('crm.organization.customer-payment-preferences'))
            ->assertOk()
            ->assertSee('50% on Trip Conversion • 50% on Trip End')
            ->assertSee('Package &gt; INR 2000.00', false);
        $this->actingAs($user)->delete(route('crm.organization.items.destroy', $cpp))->assertRedirect();

        // Terms & Conditions (New page + Write/Preview + Store + Delete)
        $this->actingAs($user)->get(route('crm.organization.terms.create'))
            ->assertOk()
            ->assertSee('New Terms')
            ->assertSee('Terms and Conditions Text');

        $this->actingAs($user)->post(route('crm.organization.terms.store'), [
            'title' => 'Ultimate Ladakh',
            'description' => '100% advance 15 days prior to arrival.',
        ])->assertRedirect(route('crm.organization.terms'));

        $tnc = OrganizationItem::where('module', 'terms')->firstOrFail();
        $this->actingAs($user)->get(route('crm.organization.terms'))
            ->assertOk()
            ->assertSee('Ultimate Ladakh');
        $this->actingAs($user)->delete(route('crm.organization.items.destroy', $tnc))->assertRedirect();

        // Inc/Exclusions (New page + multi-row Inclusions/Exclusions + Delete)
        $this->actingAs($user)->get(route('crm.organization.inclusions-exclusions.create'))
            ->assertOk()
            ->assertSee('New Inclusion/Exclusion Group')
            ->assertSee('Inclusions')
            ->assertSee('Exclusions');

        $this->actingAs($user)->post(route('crm.organization.inclusions-exclusions.store'), [
            'title' => 'Kerala Standard',
            'destinations' => 'Kerala',
            'inclusions' => [
                ['category' => 'Stay', 'description' => '3 Nights Hotel Stay with Breakfast'],
            ],
            'exclusions' => [
                ['category' => 'Flights', 'description' => 'Airfare not included'],
            ],
        ])->assertRedirect(route('crm.organization.inclusions-exclusions'));

        $inc = OrganizationItem::where('module', 'inclusions-exclusions')->firstOrFail();
        $this->assertSame('1 Inclusions, 1 Exclusions', $inc->description);
        $this->actingAs($user)->get(route('crm.organization.inclusions-exclusions'))
            ->assertOk()
            ->assertSee('Kerala Standard');
        $this->actingAs($user)->delete(route('crm.organization.items.destroy', $inc))->assertRedirect();

        // Tourists (All & Tourist Profiles tabs + New Tourist Profile store + Delete)
        $this->actingAs($user)->get(route('crm.organization.tourists', ['tab' => 'all']))
            ->assertOk()
            ->assertSee('All Tourists');

        $this->actingAs($user)->get(route('crm.organization.tourists.create'))
            ->assertOk()
            ->assertSee('New Tourist Profile')
            ->assertSee('Travel Preferences');

        $this->actingAs($user)->post(route('crm.organization.tourists.store'), [
            'salutation' => 'Mr.',
            'name' => 'Piyush Dabi',
            'phone_code' => '91-IN',
            'phone' => '9358881143',
            'origin_city' => 'Jaipur',
            'meal_pref' => 'Veg',
            'preferred_stay' => '4 Star Hotels',
            'language_pref' => 'Hindi / English',
        ])->assertRedirect(route('crm.organization.tourists', ['tab' => 'profiles']));

        $tp = OrganizationItem::where('module', 'tourists')->firstOrFail();
        $this->assertSame('Mr. Piyush Dabi', $tp->title);
        $this->actingAs($user)->get(route('crm.organization.tourists', ['tab' => 'profiles']))
            ->assertOk()
            ->assertSee('Mr. Piyush Dabi')
            ->assertSee('4 Star Hotels');
        $this->actingAs($user)->delete(route('crm.organization.items.destroy', $tp))->assertRedirect();

        // Generic OrganizationItem modules (Report Activities, Integrations, Automations)
        foreach ([
            'report-activities' => route('crm.organization.report-activities'),
            'integrations' => route('crm.organization.integrations'),
            'automations' => route('crm.organization.automations'),
        ] as $module => $indexUrl) {
            $this->actingAs($user)->post(route('crm.organization.items.store', $module), [
                'title' => "Sample {$module}",
                'code' => strtoupper(substr($module, 0, 5)),
                'description' => 'Test description',
            ])->assertRedirect();

            $item = OrganizationItem::where('module', $module)->firstOrFail();
            $this->actingAs($user)->get($indexUrl)->assertOk()->assertSee("Sample {$module}");
            $this->actingAs($user)->post(route('crm.organization.items.toggle', $item))->assertRedirect();
            $this->assertFalse($item->fresh()->is_active);
            $this->actingAs($user)->delete(route('crm.organization.items.destroy', $item))->assertRedirect();
            $this->assertDatabaseMissing('organization_items', ['id' => $item->id]);
        }
    }

    public function test_profile_multi_brand_tabs_media_and_sub_items_work(): void
    {
        $user = User::factory()->create(['name' => 'Himanshu Saini']);
        Organization::create([
            'name' => 'Sembark',
            'legal_name' => 'Sembark Domestic Demo Travel',
            'phone' => '+91-9828028586',
        ]);

        // Create two additional brand tabs
        $this->actingAs($user)->post(route('crm.organization.brands.store'), [
            'short_name' => 'Shiva Travel Agency',
            'official_name' => 'Shiva Travel Agency',
            'color_theme' => 'pink',
            'prefix_code' => 'SHV-',
            'sembark_branding' => 'enabled',
        ])->assertRedirect();

        $shivaBrand = OrganizationItem::where('module', 'brands')->where('title', 'Shiva Travel Agency')->firstOrFail();

        // Both Sembark (default) and Shiva Travel Agency tabs remain visible
        $this->actingAs($user)->get(route('crm.organization.profile', ['brand' => $shivaBrand->id]))
            ->assertOk()
            ->assertSee('Sembark')
            ->assertSee('Shiva Travel Agency')
            ->assertSee('Edit Brand Details');

        // Creating a brand with multi-select destinations and extra phones
        $this->actingAs($user)->post(route('crm.organization.brands.store'), [
            'short_name' => 'ABC Travel Company',
            'official_name' => 'ABC Travel Company',
            'color_theme' => 'fuchsia',
            'destinations_list' => ['Flight', 'Goa'],
            'phone_code' => '91-IN',
            'support_phone' => '8870008890',
            'extra_phones' => ['+91-9828028586'],
            'prefix_code' => 'ABC-',
            'sembark_branding' => 'enabled',
        ])->assertRedirect();

        $abcBrand = OrganizationItem::where('module', 'brands')->where('title', 'ABC Travel Company')->firstOrFail();
        $this->assertSame('Flight, Goa', $abcBrand->meta['destinations']);
        $this->assertStringContainsString('91-IN 8870008890', $abcBrand->meta['support_phone']);
        $this->assertStringContainsString('+91-9828028586', $abcBrand->meta['support_phone']);

        // Update custom brand details
        $this->actingAs($user)->post(route('crm.organization.brands.update'), [
            'brand_key' => (string) $shivaBrand->id,
            'short_name' => 'Shiva Travels',
            'official_name' => 'Shiva Travel Agency Pvt Ltd',
            'color_theme' => 'fuchsia',
            'destinations' => 'Kashmir, Ladakh',
            'prefix_code' => 'SHV-',
            'sembark_branding' => 'disabled',
        ])->assertRedirect(route('crm.organization.profile', ['brand' => $shivaBrand->id]));

        $this->assertSame('Shiva Travels', $shivaBrand->fresh()->title);

        // Update default brand details + upload header banner
        $this->actingAs($user)->post(route('crm.organization.brands.update'), [
            'brand_key' => 'default',
            'short_name' => 'Sembark',
            'official_name' => 'Sembark Domestic Demo Travel',
            'color_theme' => 'teal',
            'auto_lock_days' => 15,
            'prefix_code' => 'SEM-',
            'sembark_branding' => 'enabled',
        ])->assertRedirect(route('crm.organization.profile'));

        $bannerFile = UploadedFile::fake()->image('header.png', 600, 120);
        $this->actingAs($user)->post(route('crm.organization.brand-media.update'), [
            'brand_key' => 'default',
            'media_slot' => 'header_banner',
            'media_file' => $bannerFile,
        ])->assertRedirect(route('crm.organization.profile'));

        $org = Organization::firstOrFail();
        $bannerPath = $org->settings['brand_profile']['header_banner']['path'] ?? null;
        $this->assertNotNull($bannerPath);
        $this->assertFileExists(public_path($bannerPath));

        $this->actingAs($user)->get(route('crm.organization.profile'))
            ->assertOk()
            ->assertSee('Himanshu Saini')
            ->assertSee('Update Image');

        // Clean up uploaded test image
        if ($bannerPath && is_file(public_path($bannerPath))) {
            @unlink(public_path($bannerPath));
        }

        // Create and update Contact Address sub-item
        $this->actingAs($user)->post(route('crm.organization.brand-items.store'), [
            'sub_module' => 'brand-contact-addresses',
            'brand_key' => 'default',
            'title' => 'HQs',
            'description' => 'Jaipur, Rajasthan, IN - 302021',
            'phone' => '+91-1234567890',
            'email' => 'test@test.com',
            'destinations' => 'Rajasthan',
            'is_primary' => 1,
        ])->assertRedirect(route('crm.organization.profile'));

        $contact = OrganizationItem::where('module', 'brand-contact-addresses')->where('title', 'HQs')->firstOrFail();
        $this->actingAs($user)->put(route('crm.organization.brand-items.update', $contact), [
            'brand_key' => 'default',
            'title' => 'HQs Updated',
            'description' => 'Jammu, J&K - 180001',
            'phone' => '+91-9828028586',
            'email' => 'hq@sembark.com',
            'destinations' => 'Jammu, Kashmir',
            'is_primary' => 1,
        ])->assertRedirect(route('crm.organization.profile'));

        $this->assertSame('HQs Updated', $contact->fresh()->title);

        // Default auto-seeding of all 4 brand tabs when brands table is empty
        OrganizationItem::where('module', 'brands')->delete();
        $this->actingAs($user)->get(route('crm.organization.profile'))
            ->assertOk()
            ->assertSee('Sembark')
            ->assertSee('Shiva Travel Agency')
            ->assertSee('Random Travel Company')
            ->assertSee('ABC Travel Company')
            ->assertSee('+ Add Brand');
    }

    public function test_integrations_module_list_new_and_crud_work(): void
    {
        $user = User::factory()->create();

        // Auto-seeded 11 integrations on first visit
        $this->actingAs($user)->get(route('crm.organization.integrations'))
            ->assertOk()
            ->assertSee('Meta Ads')
            ->assertSee('Website Leads')
            ->assertSee('Email')
            ->assertSee('Paused')
            ->assertSee('New Integration');

        // Dedicated New Integration page with all 4 providers
        $this->actingAs($user)->get(route('crm.organization.integrations.create'))
            ->assertOk()
            ->assertSee('Lead Platform Integrations')
            ->assertSee('Google Ads Lead Form')
            ->assertSee('Meta (FB/Insta) Page Leads')
            ->assertSee('Custom API Integrations')
            ->assertSee('API Integration')
            ->assertSee('Email Mailboxes')
            ->assertSee('Email Mailbox');

        // Store & Update integration
        $this->actingAs($user)->post(route('crm.organization.integrations.store'), [
            'provider' => 'mailbox',
            'title' => 'Support Inbox',
            'description' => 'Shared support mailbox',
            'endpoint' => 'support@sembark.com',
            'token' => 'app-secret-123',
            'is_active' => 1,
        ])->assertRedirect(route('crm.organization.integrations'));

        $integration = OrganizationItem::where('module', 'integrations')
            ->where('title', 'Support Inbox')
            ->firstOrFail();

        $this->actingAs($user)->put(route('crm.organization.integrations.update', $integration), [
            'title' => 'Support Inbox v2',
            'description' => 'Updated mailbox',
            'endpoint' => 'help@sembark.com',
            'is_active' => 0,
        ])->assertRedirect(route('crm.organization.integrations'));

        $this->assertSame('Support Inbox v2', $integration->fresh()->title);
        $this->assertFalse($integration->fresh()->is_active);
    }

    public function test_automations_module_templates_custom_schedules_and_runs_work(): void
    {
        $user = User::factory()->create();

        // Definitions, Schedules, Runs tabs render
        $this->actingAs($user)->get(route('crm.organization.automations'))
            ->assertOk()
            ->assertSee('Definitions')
            ->assertSee('Schedules')
            ->assertSee('Runs')
            ->assertSee('What you can manage here');

        // 18-template picker + Custom Automation card
        $this->actingAs($user)->get(route('crm.organization.automations.create'))
            ->assertOk()
            ->assertSee('Choose an Automation Template')
            ->assertSee('All (18)')
            ->assertSee('Trip Plan Request Welcome')
            ->assertSee('Trip Day Plan to Customer')
            ->assertSee('Custom Automation');

        // Schedule template builder renders Send On / Send Time
        $this->actingAs($user)->get(route('crm.organization.automations.create', ['template' => 'trip-day-plan-to-customer']))
            ->assertOk()
            ->assertSee('Trip Day Plan to Customer')
            ->assertSee('Send On')
            ->assertSee('Send Time');

        // Custom automation builder renders
        $this->actingAs($user)->get(route('crm.organization.automations.create', ['template' => 'custom']))
            ->assertOk()
            ->assertSee('Automation Engine Mapping')
            ->assertSee('Start Filters');

        // Store scheduled automation, check Schedules tab, trigger Run Now, check Runs tab
        $this->actingAs($user)->post(route('crm.organization.automations.store'), [
            'template_slug' => 'trip-day-plan-to-customer',
            'category' => 'Trip',
            'title' => 'Trip Day Plan to Customer',
            'description' => 'Daily itinerary WhatsApp reminder',
            'send_on' => 'Day before',
            'send_time' => '19:00',
            'sender_phone' => '+91-9828028586',
        ])->assertRedirect(route('crm.organization.automations'));

        $automation = OrganizationItem::where('module', 'automations')
            ->where('title', 'Trip Day Plan to Customer')
            ->firstOrFail();

        $this->actingAs($user)->get(route('crm.organization.automations', ['tab' => 'schedules']))
            ->assertOk()
            ->assertSee('Day before at 19:00');

        $this->actingAs($user)->post(route('crm.organization.automations.run', $automation))
            ->assertRedirect(route('crm.organization.automations', ['tab' => 'runs']));

        $this->actingAs($user)->get(route('crm.organization.automations', ['tab' => 'runs']))
            ->assertOk()
            ->assertSee('Trip Day Plan to Customer')
            ->assertSee('Manual Run')
            ->assertSee('Success');
    }

    public function test_currencies_rounding_solidus_and_exchange_rates_work(): void
    {
        $user = User::factory()->create();

        // Default currencies & exchange rates render
        $this->actingAs($user)->get(route('crm.organization.currencies'))
            ->assertOk()
            ->assertSee('Currencies and Rounding')
            ->assertSee('Solidus (/-):')
            ->assertSee('INR')
            ->assertSee('USD')
            ->assertSee('EUR')
            ->assertSee('THB')
            ->assertSee('Exchange Rates')
            ->assertSee('Fixed');

        // Toggle Solidus
        $this->actingAs($user)->post(route('crm.organization.currencies.solidus'))->assertRedirect();
        $this->actingAs($user)->get(route('crm.organization.currencies'))
            ->assertOk()
            ->assertSee('Disabled');

        // Multi-row Currencies and Rounding save
        $this->actingAs($user)->post(route('crm.organization.currencies.store'), [
            'rows' => [
                ['code' => 'AED', 'rounding' => 50, 'format' => 'International Standard (10,000,000.00)'],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('currencies', ['code' => 'AED']);

        // Store & Update Exchange Rate
        $this->actingAs($user)->post(route('crm.organization.exchange-rates.store'), [
            'from' => 'AED',
            'to' => 'INR',
            'global_rate' => '23.50',
            'markup' => '2.00',
        ])->assertRedirect();

        $rateItem = OrganizationItem::where('module', 'exchange-rates')
            ->where('code', 'AED-INR')
            ->firstOrFail();

        $this->actingAs($user)->put(route('crm.organization.exchange-rates.update', $rateItem), [
            'from' => 'AED',
            'to' => 'INR',
            'global_rate' => '23.50',
            'rate' => '25.00',
            'is_fixed' => 1,
        ])->assertRedirect();

        $this->assertTrue((bool) $rateItem->fresh()->meta['is_fixed']);
        $this->assertSame('25.00', $rateItem->fresh()->meta['rate']);
    }

    public function test_tax_types_module_display_name_and_crud_work(): void
    {
        $user = User::factory()->create(['name' => 'Rajesh Saini']);

        // Default 4 tax types seeded on first visit
        $this->actingAs($user)->get(route('crm.organization.tax-types'))
            ->assertOk()
            ->assertSee('Tax Types')
            ->assertSee('GST + TCS')
            ->assertSee('5% GST and 5% TCS')
            ->assertSee('10.25')
            ->assertSee('Agent commission')
            ->assertSee('Set/Update Tax Types');

        // Store & Update Tax Type with display_name
        $this->actingAs($user)->post(route('crm.organization.tax-types.store'), [
            'name' => 'VAT',
            'display_name' => 'Taxes',
            'percentage' => 7.5,
        ])->assertRedirect();

        $vat = TaxType::where('name', 'VAT')->firstOrFail();
        $this->assertSame('Taxes', $vat->display_name);
        $this->assertSame('Rajesh Saini', $vat->updated_by);

        $this->actingAs($user)->put(route('crm.organization.tax-types.update', $vat), [
            'name' => 'VAT Updated',
            'display_name' => 'Govt Taxes',
            'percentage' => 12,
        ])->assertRedirect();

        $this->assertSame('VAT Updated', $vat->fresh()->name);
        $this->assertSame('Govt Taxes', $vat->fresh()->display_name);
    }

    public function test_markup_settings_and_rule_builder_work(): void
    {
        $user = User::factory()->create(['name' => 'Sneha Email']);

        // Default 4 markup rules render on Markup Settings
        $this->actingAs($user)->get(route('crm.organization.markup'))
            ->assertOk()
            ->assertSee('Markup Settings')
            ->assertSee('Bhutan')
            ->assertSee('Goa')
            ->assertSee('Kashmir')
            ->assertSee('Andaman')
            ->assertSee('Per-Component Per-Person');

        // Dedicated Add Markup builder renders all 6 cards
        $this->actingAs($user)->get(route('crm.organization.markup.create'))
            ->assertOk()
            ->assertSee('Add Markup')
            ->assertSee('Basic Details')
            ->assertSee('Pricing Strategies')
            ->assertSee('Overall')
            ->assertSee('Per-Person')
            ->assertSee('Per-Component')
            ->assertSee('Per-Component Per-Person');

        // Store & Update Markup Rule
        $this->actingAs($user)->post(route('crm.organization.markup.store'), [
            'name' => 'Peak Season Markup',
            'destinations' => ['Ladakh', 'Kashmir'],
            'strategies' => ['Overall', 'Per-Component'],
            'overall_type' => '% of Cost',
            'overall_percentage' => 15,
            'per_component_type' => '% of Cost',
            'per_component' => ['Hotel' => 12, 'Transport' => 10],
        ])->assertRedirect(route('crm.organization.markup'));

        $rule = OrganizationItem::where('module', 'markup-rules')
            ->where('title', 'Peak Season Markup')
            ->firstOrFail();

        $this->assertSame('Ladakh, Kashmir', $rule->description);
        $this->assertSame(['Overall', 'Per-Component'], $rule->meta['strategies']);

        $this->actingAs($user)->put(route('crm.organization.markup.update-rule', $rule), [
            'name' => 'Peak Season v2',
            'destinations' => ['Ladakh'],
            'strategies' => ['Overall'],
            'overall_percentage' => 18,
        ])->assertRedirect(route('crm.organization.markup'));

        $this->assertSame('Peak Season v2', $rule->fresh()->title);
    }

    public function test_destination_details_edit_media_and_bank_work(): void
    {
        $user = User::factory()->create(['name' => 'Rajesh Saini']);
        $dest = Destination::create([
            'name' => 'Kashmir',
            'short_name' => 'KSMR',
            'currency' => 'INR',
            'country' => 'India',
        ]);

        // Details page renders
        $this->actingAs($user)->get(route('crm.organization.destinations.show', $dest))
            ->assertOk()
            ->assertSee('Kashmir (KSMR)')
            ->assertSee('Destination Image')
            ->assertSee('Branding Image')
            ->assertSee('Non Branding Image')
            ->assertSee('Review/Branding Section')
            ->assertSee('Bank Account');

        // Update Destination Details
        $this->actingAs($user)->put(route('crm.organization.destinations.update', $dest), [
            'name' => 'Kashmir Valley',
            'short_name' => 'KSMR',
            'description' => 'Includes Srinagar, Gulmarg, Pahalgam',
            'currency' => 'INR',
            'child_age_min' => 6,
            'child_age_max' => 12,
            'checkin_time' => '12:00 PM',
            'checkout_time' => '11:00 AM',
            'contact_numbers' => '+91-9828028586',
        ])->assertRedirect();

        $this->assertSame('Kashmir Valley', $dest->fresh()->name);
        $this->assertSame(12, $dest->fresh()->child_age_max);

        // Upload Branding Image
        $img = UploadedFile::fake()->image('kashmir.png', 400, 600);
        $this->actingAs($user)->post(route('crm.organization.destinations.media', $dest), [
            'slot' => 'branding_image',
            'image_type' => 'Portrait Image',
            'media_file' => $img,
        ])->assertRedirect();

        $path = $dest->fresh()->meta['branding_image']['path'] ?? null;
        $this->assertNotNull($path);
        $this->assertFileExists(public_path($path));
        if ($path && is_file(public_path($path))) {
            @unlink(public_path($path));
        }

        // Link & Remove Bank Account
        $this->actingAs($user)->post(route('crm.organization.destinations.bank.store', $dest), [
            'bank_name' => 'HDFC Bank',
            'account_details' => 'A/C: 502000123456 | IFSC: HDFC0000123',
        ])->assertRedirect();

        $this->assertCount(1, $dest->fresh()->meta['bank_accounts']);

        $this->actingAs($user)->delete(route('crm.organization.destinations.bank.destroy', [$dest, 0]))
            ->assertRedirect();

        $this->assertCount(0, $dest->fresh()->meta['bank_accounts']);
    }
}
