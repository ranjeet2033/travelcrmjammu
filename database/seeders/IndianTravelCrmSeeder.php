<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Booking;
use App\Models\CabType;
use App\Models\CrmNotification;
use App\Models\Currency;
use App\Models\Destination;
use App\Models\DocumentType;
use App\Models\Hotel;
use App\Models\HotelPrice;
use App\Models\MailMessage;
use App\Models\Organization;
use App\Models\OrganizationItem;
use App\Models\Payment;
use App\Models\ReleaseNote;
use App\Models\Supplier;
use App\Models\Tag;
use App\Models\Task;
use App\Models\TaxType;
use App\Models\Team;
use App\Models\Template;
use App\Models\Transaction;
use App\Models\TransportService;
use App\Models\TransportServicePrice;
use App\Models\TravelActivity;
use App\Models\TravelActivityPrice;
use App\Models\Trip;
use App\Models\TripPlanRequest;
use App\Models\TripQuote;
use App\Models\TripSource;
use App\Models\User;
use App\Models\Visa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class IndianTravelCrmSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Organization
        $org = Organization::updateOrCreate(
            ['name' => 'JustGroup Holidays Pvt. Ltd.'],
            [
                'legal_name' => 'JustGroup Holidays Private Limited',
                'email' => 'hello@justgroup.in',
                'phone' => '+91-94191-00100',
                'default_currency' => 'INR',
                'timezone' => 'Asia/Kolkata',
                'address' => 'Residency Road, Jammu, Jammu & Kashmir 180001',
                'settings' => ['gst' => '01AABCJ1234K1Z9'],
            ]
        );

        // 2. Users (Admin + Indian Staff)
        $admin = User::updateOrCreate(
            ['email' => 'demo@sembark.com'],
            [
                'name' => 'Demo Agent',
                'password' => Hash::make('password'),
                'role' => 'Admin',
                'phone' => '+91-9876543210',
                'email_signature' => "Warm Regards,\nDemo Agent\nJustGroup Holidays",
                'theme_preference' => 'light',
            ]
        );

        $rajesh = User::updateOrCreate(
            ['email' => 'rajesh@justgroup.in'],
            [
                'name' => 'Rajesh Saini',
                'password' => Hash::make('password'),
                'role' => 'Manager',
                'phone' => '+91-9811122334',
                'theme_preference' => 'light',
            ]
        );

        $niharika = User::updateOrCreate(
            ['email' => 'niharika@justgroup.in'],
            [
                'name' => 'Niharika Sharma',
                'password' => Hash::make('password'),
                'role' => 'Staff',
                'phone' => '+91-9822233445',
                'theme_preference' => 'light',
            ]
        );

        $akash = User::updateOrCreate(
            ['email' => 'akash@justgroup.in'],
            [
                'name' => 'Akash Singh',
                'password' => Hash::make('password'),
                'role' => 'Staff',
                'phone' => '+91-9833344556',
                'theme_preference' => 'light',
            ]
        );

        // 3. Teams
        foreach ([
            ['name' => 'North India Sales', 'description' => 'Kashmir, Ladakh, Himachal & Rajasthan enquiries'],
            ['name' => 'Reservations & Ops', 'description' => 'Hotel & Cab bookings across India'],
            ['name' => 'Accounts & Finance', 'description' => 'Incoming & outgoing settlements'],
        ] as $t) {
            Team::updateOrCreate(['name' => $t['name']], [
                'organization_id' => $org->id,
                'description' => $t['description'],
                'is_active' => true,
            ]);
        }

        // 4. Destinations
        $destData = [
            ['name' => 'Kashmir', 'short_name' => 'KSH', 'country' => 'India', 'currency' => 'INR', 'description' => 'Srinagar, Gulmarg, Pahalgam, Sonamarg'],
            ['name' => 'Jammu & Katra', 'short_name' => 'JMU', 'country' => 'India', 'currency' => 'INR', 'description' => 'Vaishno Devi, Patnitop, Mansar'],
            ['name' => 'Ladakh', 'short_name' => 'LEH', 'country' => 'India', 'currency' => 'INR', 'description' => 'Leh, Nubra Valley, Pangong Lake'],
            ['name' => 'Himachal Pradesh', 'short_name' => 'HP', 'country' => 'India', 'currency' => 'INR', 'description' => 'Shimla, Manali, Dharamshala, Dalhousie'],
            ['name' => 'Goa', 'short_name' => 'GOA', 'country' => 'India', 'currency' => 'INR', 'description' => 'North Goa, South Goa beaches'],
            ['name' => 'Kerala', 'short_name' => 'KL', 'country' => 'India', 'currency' => 'INR', 'description' => 'Munnar, Thekkady, Alleppey, Kochi'],
            ['name' => 'Rajasthan', 'short_name' => 'RJ', 'country' => 'India', 'currency' => 'INR', 'description' => 'Jaipur, Udaipur, Jodhpur, Jaisalmer'],
            ['name' => 'Andaman', 'short_name' => 'AND', 'country' => 'India', 'currency' => 'INR', 'description' => 'Port Blair, Havelock, Neil Island'],
        ];
        $destinations = [];
        foreach ($destData as $d) {
            $destinations[$d['short_name']] = Destination::updateOrCreate(['name' => $d['name']], $d);
        }

        // 5. Trip Sources, Tags, Cab Types, Currencies, Tax Types, Document Types, Templates, Release Notes
        $sources = [];
        foreach (['Direct Call', 'Website Leads', 'WhatsApp Enquiry', 'B2B Agent', 'Instagram Ads'] as $s) {
            $sources[$s] = TripSource::updateOrCreate(['name' => $s], ['channel' => 'b2c', 'is_active' => true]);
        }

        foreach ([
            ['name' => 'Hot', 'color' => '#dc2626'],
            ['name' => 'VIP', 'color' => '#7c3aed'],
            ['name' => 'Honeymoon', 'color' => '#db2777'],
            ['name' => 'Family', 'color' => '#2563eb'],
            ['name' => 'Flights Booked', 'color' => '#16a34a'],
        ] as $tag) {
            Tag::updateOrCreate(['name' => $tag['name']], $tag);
        }

        $cabs = [];
        foreach ([
            ['name' => 'Innova Crysta', 'seating_capacity' => 6, 'luggage_capacity' => 4, 'is_active' => true],
            ['name' => 'Swift Dzire', 'seating_capacity' => 4, 'luggage_capacity' => 2, 'is_active' => true],
            ['name' => 'Tempo Traveller 12S', 'seating_capacity' => 12, 'luggage_capacity' => 8, 'is_active' => true],
        ] as $cab) {
            $cabs[$cab['name']] = CabType::updateOrCreate(['name' => $cab['name']], $cab);
        }

        foreach ([
            ['code' => 'INR', 'name' => 'Indian Rupee', 'symbol' => '₹', 'exchange_rate' => 1.0000, 'is_default' => true],
            ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$', 'exchange_rate' => 84.5000, 'is_default' => false],
            ['code' => 'AED', 'name' => 'UAE Dirham', 'symbol' => 'د.إ', 'exchange_rate' => 23.0000, 'is_default' => false],
        ] as $cur) {
            Currency::updateOrCreate(['code' => $cur['code']], $cur);
        }

        foreach ([
            ['name' => 'GST 5% (Package)', 'percentage' => 5.00, 'is_inclusive' => false, 'is_active' => true],
            ['name' => 'GST 18% (Service Fee)', 'percentage' => 18.00, 'is_inclusive' => false, 'is_active' => true],
            ['name' => 'TCS 5% (International)', 'percentage' => 5.00, 'is_inclusive' => false, 'is_active' => true],
        ] as $tax) {
            TaxType::updateOrCreate(['name' => $tax['name']], $tax);
        }

        foreach ([
            ['name' => 'Aadhaar Card / Passport', 'is_required' => true, 'is_active' => true],
            ['name' => 'Hotel Confirmation Voucher', 'is_required' => true, 'is_active' => true],
            ['name' => 'Flight E-Ticket', 'is_required' => false, 'is_active' => true],
        ] as $doc) {
            DocumentType::updateOrCreate(['name' => $doc['name']], $doc);
        }

        Template::updateOrCreate(['name' => 'Kashmir Quotation Email'], [
            'type' => 'email',
            'subject' => 'Your Customized Kashmir Holiday Quote - JustGroup',
            'body' => 'Namaste! Please find attached your customized Kashmir itinerary and package pricing.',
            'is_active' => true,
        ]);

        ReleaseNote::updateOrCreate(['version' => 'v1.189.2'], [
            'title' => 'JustGroup CRM Indian Suite & Mobile Responsive Upgrade',
            'summary' => 'Complete accounting, services, suppliers, bookings, and mobile responsive views.',
            'released_at' => now()->toDateString(),
        ]);

        // 6. Suppliers (all 5 categories)
        $suppliers = [];
        $supRows = [
            ['name' => 'Chinar Valley Hospitality', 'category' => 'hotel', 'contact_person' => 'Farooq Ahmed', 'phone' => '+91-9419011223', 'email' => 'bookings@chinarhospitality.in', 'city' => 'Srinagar', 'destination_id' => $destinations['KSH']->id, 'gst_number' => '01AAACC1234A1Z5'],
            ['name' => 'Royal Heritage Hotels RJ', 'category' => 'hotel', 'contact_person' => 'Mahendra Singh', 'phone' => '+91-9829044556', 'email' => 'sales@royalheritagerj.in', 'city' => 'Jaipur', 'destination_id' => $destinations['RJ']->id, 'gst_number' => '08AAACR5678B1Z2'],
            ['name' => 'Jammu Kashmir Cab Union', 'category' => 'transport', 'contact_person' => 'Harpreet Singh', 'phone' => '+91-9419188776', 'email' => 'dispatch@jkcabs.in', 'city' => 'Jammu', 'destination_id' => $destinations['JMU']->id, 'gst_number' => '01AAACJ9988C1Z1'],
            ['name' => 'Leh Ladakh Fleet Services', 'category' => 'transport', 'contact_person' => 'Tenzin Dorje', 'phone' => '+91-9419877665', 'email' => 'fleet@lehwheels.in', 'city' => 'Leh', 'destination_id' => $destinations['LEH']->id, 'gst_number' => '01AAACL4433D1Z8'],
            ['name' => 'Gulmarg Adventure & Gondola', 'category' => 'activity', 'contact_person' => 'Tariq Lone', 'phone' => '+91-9906511229', 'email' => 'ops@gulmargadventure.in', 'city' => 'Gulmarg', 'destination_id' => $destinations['KSH']->id],
            ['name' => 'Himalayan Horizons DMC', 'category' => 'tour_package', 'contact_person' => 'Saurabh Kapoor', 'phone' => '+91-9816033442', 'email' => 'dmc@himalayanhorizons.in', 'city' => 'Shimla', 'destination_id' => $destinations['HP']->id],
            ['name' => 'Global Visa Desk India', 'category' => 'visa', 'contact_person' => 'Meenakshi Iyer', 'phone' => '+91-9810099881', 'email' => 'visas@globalvisadesk.in', 'city' => 'New Delhi', 'destination_id' => null],
        ];
        foreach ($supRows as $sr) {
            $suppliers[$sr['name']] = Supplier::updateOrCreate(['name' => $sr['name']], $sr + ['is_active' => true]);
        }

        // 7. Services (Hotels, Transport, Activities, Visas, Data Drive)
        $hotels = [];
        foreach ([
            ['name' => 'The Khyber Himalayan Resort', 'destination_id' => $destinations['KSH']->id, 'supplier_id' => $suppliers['Chinar Valley Hospitality']->id, 'star_rating' => 5, 'city' => 'Gulmarg', 'meal_plan' => 'MAP', 'phone' => '+91-1954-254666'],
            ['name' => 'Vivanta Dal View', 'destination_id' => $destinations['KSH']->id, 'supplier_id' => $suppliers['Chinar Valley Hospitality']->id, 'star_rating' => 5, 'city' => 'Srinagar', 'meal_plan' => 'MAP', 'phone' => '+91-194-2461111'],
            ['name' => 'Fortune Park Katra', 'destination_id' => $destinations['JMU']->id, 'supplier_id' => $suppliers['Chinar Valley Hospitality']->id, 'star_rating' => 4, 'city' => 'Katra', 'meal_plan' => 'CP', 'phone' => '+91-1991-234555'],
            ['name' => 'The Grand Dragon Ladakh', 'destination_id' => $destinations['LEH']->id, 'supplier_id' => $suppliers['Himalayan Horizons DMC']->id, 'star_rating' => 5, 'city' => 'Leh', 'meal_plan' => 'MAP', 'phone' => '+91-1982-255266'],
            ['name' => 'Rambagh Heritage Haveli', 'destination_id' => $destinations['RJ']->id, 'supplier_id' => $suppliers['Royal Heritage Hotels RJ']->id, 'star_rating' => 4, 'city' => 'Jaipur', 'meal_plan' => 'CP', 'phone' => '+91-141-2385700'],
        ] as $h) {
            $hotel = Hotel::updateOrCreate(['name' => $h['name']], $h + ['is_active' => true]);
            $hotels[$h['name']] = $hotel;
            HotelPrice::firstOrCreate(
                ['hotel_id' => $hotel->id, 'room_type' => 'Deluxe Room'],
                ['meal_plan' => $h['meal_plan'], 'rate' => 8500, 'extra_bed_rate' => 2200, 'currency' => 'INR', 'season_start' => now()->startOfMonth(), 'season_end' => now()->addMonths(3)]
            );
        }

        $tr1 = TransportService::updateOrCreate(
            ['title' => 'Innova Crysta Kashmir Full Tour'],
            ['supplier_id' => $suppliers['Jammu Kashmir Cab Union']->id, 'destination_id' => $destinations['KSH']->id, 'cab_type_id' => $cabs['Innova Crysta']->id, 'capacity' => 6, 'description' => 'Srinagar Airport pickup/drop + Gulmarg + Pahalgam', 'is_active' => true]
        );
        TransportServicePrice::firstOrCreate(['transport_service_id' => $tr1->id], ['rate' => 4200, 'currency' => 'INR', 'notes' => 'Per day AC off in steep hills']);

        $act1 = TravelActivity::updateOrCreate(
            ['title' => 'Gulmarg Gondola Phase 1 & 2'],
            ['supplier_id' => $suppliers['Gulmarg Adventure & Gondola']->id, 'destination_id' => $destinations['KSH']->id, 'duration' => '3 Hours', 'description' => 'Cable car ride to Apharwat Peak', 'is_active' => true]
        );
        TravelActivityPrice::firstOrCreate(['travel_activity_id' => $act1->id], ['adult_rate' => 1850, 'child_rate' => 1200, 'currency' => 'INR']);

        Visa::updateOrCreate(['country' => 'UAE', 'visa_type' => '30 Days Tourist e-Visa'], [
            'supplier_id' => $suppliers['Global Visa Desk India']->id, 'processing_days' => 4, 'validity' => '60 Days', 'rate' => 6800, 'currency' => 'INR', 'is_active' => true,
        ]);
        Visa::updateOrCreate(['country' => 'Thailand', 'visa_type' => '60 Days Tourist Visa'], [
            'supplier_id' => $suppliers['Global Visa Desk India']->id, 'processing_days' => 5, 'validity' => '90 Days', 'rate' => 4200, 'currency' => 'INR', 'is_active' => true,
        ]);

        OrganizationItem::updateOrCreate(
            ['module' => 'data_drive', 'title' => 'Kashmir & Ladakh Winter Brochure 2026'],
            ['code' => 'Brochures', 'description' => 'Official B2C rate sheet & inclusions PDF', 'meta' => ['external_url' => 'https://justgroup.in/brochures/kashmir-2026'], 'is_active' => true, 'created_by' => 'Demo Agent']
        );

        foreach ([
            ['title' => 'Mr. Aarav Mehta', 'code' => '+91-9820112233', 'description' => 'aarav.mehta@gmail.com', 'meta' => ['city' => 'Mumbai', 'phone' => '+91-9820112233', 'email' => 'aarav.mehta@gmail.com']],
            ['title' => 'Ms. Kavya Nair', 'code' => '+91-9845099887', 'description' => 'kavya.nair@gmail.com', 'meta' => ['city' => 'Bengaluru', 'phone' => '+91-9845099887', 'email' => 'kavya.nair@gmail.com']],
            ['title' => 'Mr. Balram Sharma', 'code' => '+91-9811455667', 'description' => 'balram.sharma@gmail.com', 'meta' => ['city' => 'New Delhi', 'phone' => '+91-9811455667', 'email' => 'balram.sharma@gmail.com']],
        ] as $tourist) {
            OrganizationItem::updateOrCreate(['module' => 'tourists', 'title' => $tourist['title']], $tourist + ['is_active' => true, 'created_by' => 'Demo Agent']);
        }

        // 8. Accounts
        $icici = Account::updateOrCreate(['name' => 'ICICI - 1234'], ['type' => 'Company Account', 'association' => 'company', 'currency' => 'INR', 'balance' => 485000, 'account_number' => '001205001234', 'description' => 'Primary collection bank account', 'tags' => 'Bank, Primary', 'is_active' => true]);
        $hdfc = Account::updateOrCreate(['name' => 'HDFC - 2020'], ['type' => 'Company Account', 'association' => 'company', 'currency' => 'INR', 'balance' => 240000, 'account_number' => '502000112020', 'description' => 'Vendor settlement account', 'tags' => 'Bank', 'is_active' => true]);
        $cash = Account::updateOrCreate(['name' => 'Jammu Office Cash'], ['type' => 'Cash Payment', 'association' => 'company', 'currency' => 'INR', 'balance' => 45000, 'tags' => 'Cash', 'is_active' => true]);
        $tmAcc = Account::updateOrCreate(['name' => 'Rajesh Tour Account'], ['type' => 'Tour Manager Account', 'association' => 'employee', 'currency' => 'INR', 'balance' => 18500, 'tags' => 'Employee', 'is_active' => true]);

        // 9. Trips, Quotes, Bookings, Payments, Transactions, Tasks, Notifications, Mail
        $tripsSpec = [
            ['trip_code' => 'JG-91461', 'guest_name' => 'Mr. Aarav Mehta', 'email' => 'aarav.mehta@gmail.com', 'phone' => '+91-9820112233', 'destination' => 'Kashmir', 'destination_id' => $destinations['KSH']->id, 'trip_source_id' => $sources['Direct Call']->id, 'assigned_user_id' => $rajesh->id, 'status' => 'converted', 'start_date' => now()->addDays(12), 'end_date' => now()->addDays(17), 'nights' => 5, 'adults' => 2, 'children' => 1, 'total_amount' => 92000, 'received_amount' => 45000, 'due_amount' => 47000, 'notes' => 'Honeymoon decor at Gulmarg hotel'],
            ['trip_code' => 'JG-91420', 'guest_name' => 'Ms. Kavya Nair', 'email' => 'kavya.nair@gmail.com', 'phone' => '+91-9845099887', 'destination' => 'Ladakh', 'destination_id' => $destinations['LEH']->id, 'trip_source_id' => $sources['Website Leads']->id, 'assigned_user_id' => $niharika->id, 'status' => 'converted', 'start_date' => now()->addDays(20), 'end_date' => now()->addDays(26), 'nights' => 6, 'adults' => 4, 'children' => 0, 'total_amount' => 148000, 'received_amount' => 74000, 'due_amount' => 74000, 'notes' => 'Need oxygen cylinder in Innova'],
            ['trip_code' => 'JG-91296', 'guest_name' => 'Mr. Balram Sharma', 'email' => 'balram.sharma@gmail.com', 'phone' => '+91-9811455667', 'destination' => 'Jammu & Katra', 'destination_id' => $destinations['JMU']->id, 'trip_source_id' => $sources['WhatsApp Enquiry']->id, 'assigned_user_id' => $akash->id, 'status' => 'in_progress', 'start_date' => now()->addDays(8), 'end_date' => now()->addDays(11), 'nights' => 3, 'adults' => 4, 'children' => 2, 'total_amount' => 48500, 'received_amount' => 15000, 'due_amount' => 33500, 'notes' => 'Senior citizen helicopter assistance'],
            ['trip_code' => 'JG-91505', 'guest_name' => 'Mrs. Sunita Kapoor', 'email' => 'sunita.kapoor@gmail.com', 'phone' => '+91-9818077661', 'destination' => 'Rajasthan', 'destination_id' => $destinations['RJ']->id, 'trip_source_id' => $sources['B2B Agent']->id, 'assigned_user_id' => $rajesh->id, 'status' => 'quote_sent', 'start_date' => now()->addDays(25), 'end_date' => now()->addDays(30), 'nights' => 5, 'adults' => 6, 'children' => 0, 'total_amount' => 115000, 'received_amount' => 0, 'due_amount' => 115000, 'notes' => 'Heritage haveli preferred'],
            ['trip_code' => 'JG-91518', 'guest_name' => 'Mr. Rohit Deshmukh', 'email' => 'rohit.d@gmail.com', 'phone' => '+91-9823011445', 'destination' => 'Kashmir', 'destination_id' => $destinations['KSH']->id, 'trip_source_id' => $sources['Instagram Ads']->id, 'assigned_user_id' => $niharika->id, 'status' => 'new_query', 'start_date' => now()->addDays(35), 'end_date' => now()->addDays(40), 'nights' => 5, 'adults' => 2, 'children' => 0, 'total_amount' => 0, 'received_amount' => 0, 'due_amount' => 0, 'notes' => 'Fresh Instagram lead'],
            ['trip_code' => 'JG-91530', 'guest_name' => 'Mr. Siddharth Malhotra', 'email' => 'sid.m@gmail.com', 'phone' => '+91-9810223344', 'destination' => 'Goa', 'destination_id' => $destinations['GOA']->id, 'trip_source_id' => $sources['Direct Call']->id, 'assigned_user_id' => $rajesh->id, 'status' => 'converted', 'start_date' => now()->addDays(5), 'end_date' => now()->addDays(9), 'nights' => 4, 'adults' => 4, 'children' => 0, 'total_amount' => 68000, 'received_amount' => 34000, 'due_amount' => 34000, 'notes' => 'North Goa beach resort + cruise'],
            ['trip_code' => 'JG-91531', 'guest_name' => 'Mrs. Ananya Iyer', 'email' => 'ananya.iyer@gmail.com', 'phone' => '+91-9840055667', 'destination' => 'Kerala', 'destination_id' => $destinations['KL']->id, 'trip_source_id' => $sources['Website Leads']->id, 'assigned_user_id' => $niharika->id, 'status' => 'converted', 'start_date' => now()->addDays(14), 'end_date' => now()->addDays(20), 'nights' => 6, 'adults' => 2, 'children' => 2, 'total_amount' => 124000, 'received_amount' => 62000, 'due_amount' => 62000, 'notes' => 'Munnar + Alleppey premium houseboat'],
            ['trip_code' => 'JG-91532', 'guest_name' => 'Mr.Harpreet Gill', 'email' => 'harpreet.g@gmail.com', 'phone' => '+91-9814099887', 'destination' => 'Himachal Pradesh', 'destination_id' => $destinations['HP']->id, 'trip_source_id' => $sources['WhatsApp Enquiry']->id, 'assigned_user_id' => $akash->id, 'status' => 'in_progress', 'start_date' => now()->addDays(10), 'end_date' => now()->addDays(15), 'nights' => 5, 'adults' => 6, 'children' => 2, 'total_amount' => 86000, 'received_amount' => 25000, 'due_amount' => 61000, 'notes' => 'Shimla Manali Volvo + Innova'],
            ['trip_code' => 'JG-91533', 'guest_name' => 'Ms. Pooja Hegde', 'email' => 'pooja.h@gmail.com', 'phone' => '+91-9900112299', 'destination' => 'Andaman', 'destination_id' => $destinations['AND']->id, 'trip_source_id' => $sources['B2B Agent']->id, 'assigned_user_id' => $rajesh->id, 'status' => 'converted', 'start_date' => now()->addDays(18), 'end_date' => now()->addDays(23), 'nights' => 5, 'adults' => 2, 'children' => 0, 'total_amount' => 108000, 'received_amount' => 108000, 'due_amount' => 0, 'notes' => 'Full paid honeymoon Havelock'],
            ['trip_code' => 'JG-91534', 'guest_name' => 'Mr. Vivek Oberoi', 'email' => 'vivek.o@gmail.com', 'phone' => '+91-9820998877', 'destination' => 'Kashmir', 'destination_id' => $destinations['KSH']->id, 'trip_source_id' => $sources['Direct Call']->id, 'assigned_user_id' => $akash->id, 'status' => 'converted', 'start_date' => now()->subDays(1), 'end_date' => now()->addDays(4), 'nights' => 5, 'adults' => 3, 'children' => 1, 'total_amount' => 96000, 'received_amount' => 70000, 'due_amount' => 26000, 'notes' => 'Currently on trip in Srinagar'],
            ['trip_code' => 'JG-91535', 'guest_name' => 'Dr. Meera Kulkarni', 'email' => 'meera.k@gmail.com', 'phone' => '+91-9765432109', 'destination' => 'Ladakh', 'destination_id' => $destinations['LEH']->id, 'trip_source_id' => $sources['Website Leads']->id, 'assigned_user_id' => $niharika->id, 'status' => 'quote_sent', 'start_date' => now()->addDays(28), 'end_date' => now()->addDays(35), 'nights' => 7, 'adults' => 4, 'children' => 0, 'total_amount' => 165000, 'received_amount' => 0, 'due_amount' => 165000, 'notes' => 'Awaiting group confirmation'],
            ['trip_code' => 'JG-91536', 'guest_name' => 'Mr. Karan Johar', 'email' => 'karan.j@gmail.com', 'phone' => '+91-9821133445', 'destination' => 'Rajasthan', 'destination_id' => $destinations['RJ']->id, 'trip_source_id' => $sources['Direct Call']->id, 'assigned_user_id' => $rajesh->id, 'status' => 'converted', 'start_date' => now()->subDays(15), 'end_date' => now()->subDays(10), 'nights' => 5, 'adults' => 2, 'children' => 0, 'total_amount' => 84000, 'received_amount' => 84000, 'due_amount' => 0, 'notes' => 'Completed Udaipur Jaipur trip'],
        ];

        $trips = [];
        foreach ($tripsSpec as $tr) {
            $trips[$tr['trip_code']] = Trip::updateOrCreate(['trip_code' => $tr['trip_code']], $tr);
        }

        TripQuote::updateOrCreate(['quote_code' => 'QT-91461-1'], [
            'trip_id' => $trips['JG-91461']->id, 'title' => '5N/6D Kashmir Luxury Honeymoon', 'status' => 'accepted', 'total_amount' => 92000, 'valid_until' => now()->addDays(7),
        ]);
        TripQuote::updateOrCreate(['quote_code' => 'QT-91505-1'], [
            'trip_id' => $trips['JG-91505']->id, 'title' => '5N/6D Royal Rajasthan Circuit', 'status' => 'sent', 'total_amount' => 115000, 'valid_until' => now()->addDays(10),
        ]);

        TripPlanRequest::updateOrCreate(['request_code' => 'REQ-501'], [
            'guest_name' => 'Mr. Pankaj Tripathi', 'email' => 'pankaj.t@gmail.com', 'phone' => '+91-9839011223', 'destination_id' => $destinations['KSH']->id, 'trip_source_id' => $sources['Website Leads']->id, 'assigned_user_id' => $niharika->id, 'travel_date' => now()->addDays(40), 'nights' => 5, 'adults' => 4, 'children' => 1, 'status' => 'pending', 'notes' => 'Looking for April tulip garden package',
        ]);

        Booking::updateOrCreate(['booking_code' => 'BK-91461-H1'], [
            'trip_id' => $trips['JG-91461']->id, 'supplier_id' => $suppliers['Chinar Valley Hospitality']->id, 'hotel_id' => $hotels['The Khyber Himalayan Resort']->id, 'type' => 'hotel', 'service_name' => 'The Khyber Himalayan Resort', 'confirmation_no' => 'KHY-88412', 'check_in_date' => now()->addDays(12), 'check_out_date' => now()->addDays(15), 'nights' => 3, 'status' => 'booked', 'voucher_status' => 'sent', 'amount' => 48000,
        ]);
        Booking::updateOrCreate(['booking_code' => 'BK-91420-H1'], [
            'trip_id' => $trips['JG-91420']->id, 'supplier_id' => $suppliers['Himalayan Horizons DMC']->id, 'hotel_id' => $hotels['The Grand Dragon Ladakh']->id, 'type' => 'hotel', 'service_name' => 'The Grand Dragon Ladakh', 'confirmation_no' => 'GDL-44120', 'check_in_date' => now()->addDays(20), 'check_out_date' => now()->addDays(24), 'nights' => 4, 'status' => 'in_progress', 'voucher_status' => 'pending', 'amount' => 64000,
        ]);
        Booking::updateOrCreate(['booking_code' => 'BK-91296-H1'], [
            'trip_id' => $trips['JG-91296']->id, 'supplier_id' => $suppliers['Chinar Valley Hospitality']->id, 'hotel_id' => $hotels['Fortune Park Katra']->id, 'type' => 'hotel', 'service_name' => 'Fortune Park Katra', 'check_in_date' => now()->addDays(8), 'check_out_date' => now()->addDays(11), 'nights' => 3, 'status' => 'new', 'voucher_status' => 'pending', 'amount' => 24000,
        ]);

        // Payments (Incoming & Outgoing across all tabs: Upcoming, Past 7 Days, Unverified, Paid, Overdue)
        $paymentRows = [
            ['trip_id' => $trips['JG-91461']->id, 'account_id' => $icici->id, 'direction' => 'incoming', 'amount' => 45000, 'currency' => 'INR', 'due_date' => now()->subDays(2), 'paid_at' => now()->subDays(2), 'status' => 'paid', 'is_verified' => true, 'verified_by' => 'Rajesh Saini', 'reference_no' => 'UTR402918273', 'notes' => 'Advance 50% received'],
            ['trip_id' => $trips['JG-91461']->id, 'account_id' => $icici->id, 'direction' => 'incoming', 'amount' => 47000, 'currency' => 'INR', 'due_date' => now()->addDays(1), 'status' => 'due', 'notes' => 'Balance before check-in'],
            ['trip_id' => $trips['JG-91420']->id, 'account_id' => $icici->id, 'direction' => 'incoming', 'amount' => 74000, 'currency' => 'INR', 'due_date' => now(), 'status' => 'due', 'notes' => 'First instalment due today'],
            ['trip_id' => $trips['JG-91530']->id, 'account_id' => $icici->id, 'direction' => 'incoming', 'amount' => 34000, 'currency' => 'INR', 'due_date' => now()->subDays(3), 'paid_at' => now()->subDays(3), 'status' => 'paid', 'is_verified' => false, 'reference_no' => 'UPI-91530-ADV', 'notes' => 'Goa booking advance (pending verification)'],
            ['trip_id' => $trips['JG-91530']->id, 'account_id' => $icici->id, 'direction' => 'incoming', 'amount' => 34000, 'currency' => 'INR', 'due_date' => now()->addDays(2), 'status' => 'due', 'notes' => 'Goa final balance due in 2 days'],
            ['trip_id' => $trips['JG-91531']->id, 'account_id' => $hdfc->id, 'direction' => 'incoming', 'amount' => 62000, 'currency' => 'INR', 'due_date' => now()->subDays(4), 'paid_at' => now()->subDays(4), 'status' => 'paid', 'is_verified' => true, 'verified_by' => 'Demo Agent', 'reference_no' => 'NEFT-91531-01', 'notes' => 'Kerala 50% advance verified'],
            ['trip_id' => $trips['JG-91531']->id, 'account_id' => $hdfc->id, 'direction' => 'incoming', 'amount' => 62000, 'currency' => 'INR', 'due_date' => now()->addDays(5), 'status' => 'due', 'notes' => 'Kerala 2nd instalment'],
            ['trip_id' => $trips['JG-91533']->id, 'account_id' => $icici->id, 'direction' => 'incoming', 'amount' => 108000, 'currency' => 'INR', 'due_date' => now()->subDays(5), 'paid_at' => now()->subDays(5), 'status' => 'paid', 'is_verified' => true, 'verified_by' => 'Rajesh Saini', 'reference_no' => 'IMPS-91533-FULL', 'notes' => 'Andaman full payment received'],
            ['trip_id' => $trips['JG-91534']->id, 'account_id' => $icici->id, 'direction' => 'incoming', 'amount' => 26000, 'currency' => 'INR', 'due_date' => now()->subDays(3), 'status' => 'due', 'notes' => 'Kashmir overdue balance'],
            ['trip_id' => $trips['JG-91536']->id, 'account_id' => $cash->id, 'direction' => 'incoming', 'amount' => 84000, 'currency' => 'INR', 'due_date' => now()->subDays(16), 'paid_at' => now()->subDays(16), 'status' => 'paid', 'is_verified' => true, 'verified_by' => 'Demo Agent', 'reference_no' => 'CASH-91536', 'notes' => 'Rajasthan full payment'],
            ['trip_id' => $trips['JG-91461']->id, 'supplier_id' => $suppliers['Chinar Valley Hospitality']->id, 'account_id' => $hdfc->id, 'direction' => 'outgoing', 'amount' => 24000, 'currency' => 'INR', 'due_date' => now()->addDays(2), 'status' => 'due', 'notes' => 'Hotel 50% advance'],
            ['trip_id' => $trips['JG-91420']->id, 'supplier_id' => $suppliers['Leh Ladakh Fleet Services']->id, 'account_id' => $hdfc->id, 'direction' => 'outgoing', 'amount' => 32000, 'currency' => 'INR', 'due_date' => now(), 'status' => 'due', 'notes' => 'Ladakh fleet advance due today'],
            ['trip_id' => $trips['JG-91531']->id, 'supplier_id' => $suppliers['Himalayan Horizons DMC']->id, 'account_id' => $hdfc->id, 'direction' => 'outgoing', 'amount' => 41000, 'currency' => 'INR', 'due_date' => now()->subDays(2), 'status' => 'due', 'notes' => 'Overdue Kerala DMC payout'],
            ['trip_id' => $trips['JG-91533']->id, 'supplier_id' => $suppliers['Royal Heritage Hotels RJ']->id, 'account_id' => $icici->id, 'direction' => 'outgoing', 'amount' => 54000, 'currency' => 'INR', 'due_date' => now()->subDays(4), 'paid_at' => now()->subDays(4), 'status' => 'paid', 'is_verified' => false, 'reference_no' => 'OUT-91533-01', 'notes' => 'Supplier payout (unverified)'],
            ['trip_id' => $trips['JG-91296']->id, 'supplier_id' => $suppliers['Jammu Kashmir Cab Union']->id, 'account_id' => $cash->id, 'direction' => 'outgoing', 'amount' => 8500, 'currency' => 'INR', 'due_date' => now()->subDay(), 'paid_at' => now()->subDay(), 'status' => 'paid', 'is_verified' => true, 'verified_by' => 'Demo Agent', 'reference_no' => 'CASH-201', 'notes' => 'Cab advance settled'],
        ];

        foreach ($paymentRows as $pmt) {
            Payment::firstOrCreate(
                ['trip_id' => $pmt['trip_id'], 'direction' => $pmt['direction'], 'notes' => $pmt['notes']],
                $pmt
            );
        }

        if (Transaction::count() === 0) {
            Transaction::create(['account_id' => $icici->id, 'trip_id' => $trips['JG-91461']->id, 'type' => 'credit', 'amount' => 45000, 'currency' => 'INR', 'transaction_date' => now()->subDays(2)->toDateString(), 'reference_no' => 'UTR402918273', 'description' => 'Advance from Mr. Aarav Mehta']);
            Transaction::create(['account_id' => $cash->id, 'trip_id' => $trips['JG-91296']->id, 'type' => 'debit', 'amount' => 8500, 'currency' => 'INR', 'transaction_date' => now()->subDay()->toDateString(), 'reference_no' => 'CASH-201', 'description' => 'Cab advance to Jammu Kashmir Cab Union']);
        }

        // Tasks, Notifications, Mail Messages
        Task::firstOrCreate(['title' => 'Follow up with Mr. Aarav Mehta for balance INR 47,000'], ['trip_id' => $trips['JG-91461']->id, 'assigned_user_id' => $rajesh->id, 'due_at' => now()->addHours(4), 'priority' => 'high', 'status' => 'pending']);
        Task::firstOrCreate(['title' => 'Send Grand Dragon Ladakh voucher to Ms. Kavya Nair'], ['trip_id' => $trips['JG-91420']->id, 'assigned_user_id' => $akash->id, 'due_at' => now()->addDay(), 'priority' => 'normal', 'status' => 'pending']);
        Task::firstOrCreate(['title' => 'Call Mr. Rohit Deshmukh for Kashmir travel dates'], ['trip_id' => $trips['JG-91518']->id, 'assigned_user_id' => $niharika->id, 'due_at' => now()->addHours(2), 'priority' => 'high', 'status' => 'pending']);

        CrmNotification::firstOrCreate(['title' => 'New Instagram Lead: Mr. Rohit Deshmukh'], ['user_id' => $admin->id, 'trip_id' => $trips['JG-91518']->id, 'message' => '5N Kashmir query received from Instagram Ads.', 'type' => 'info']);
        CrmNotification::firstOrCreate(['title' => 'Payment Verified: INR 45,000 (JG-91461)'], ['user_id' => $admin->id, 'trip_id' => $trips['JG-91461']->id, 'message' => 'UTR402918273 verified by Rajesh Saini.', 'type' => 'success']);

        MailMessage::firstOrCreate(['subject' => 'JustGroup | JG-91461 | 5N/6D Kashmir Luxury Quote'], ['trip_id' => $trips['JG-91461']->id, 'user_id' => $rajesh->id, 'direction' => 'outbound', 'from_email' => 'hello@justgroup.in', 'to_email' => 'aarav.mehta@gmail.com', 'body' => 'Namaste Aarav ji, your Kashmir honeymoon package quote is attached.', 'status' => 'sent', 'sent_at' => now()->subDays(3)]);
    }
}
