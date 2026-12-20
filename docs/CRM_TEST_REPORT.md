# Travel CRM परीक्षण रिपोर्ट

**स्थानीय CRM खोलें** — [XAMPP पर Travel CRM](http://localhost/travelcrmjammu/)

## 1. जाँच के परिणाम

| जाँच | परिणाम |
| --- | --- |
| Laravel automated suite (SQLite) | 52 tests, 1,855 assertions पास हुए (0 failures)। |
| Laravel automated suite (MySQL `jammutravel_test`) | अलग MySQL test database (`jammutravel_test`) पर सभी 52 tests, 1,855 assertions पास हुए (0 failures)। |
| Screen rendering | सभी 166 Blade screen URLs (`/screens/*.html`) HTTP 200 और shared layout (`appbar`, `basefoot`, `screens.css`) के साथ render हुए। |
| XAMPP Browser जाँच (Desktop `1280×800` & Mobile `390×844`) | `DEMO` (`demo@sembark.com`) login, Dashboard, Trips, New Query, Bookings, Accounting, Services, Suppliers, Tasks, Notifications, Organization, Settings और `/guide` पर 0 console errors, 0 HTTP 4xx/5xx errors, और `/guide` के सभी 28 `/screens/*.html` links पर 0 `#preview` links। |
| End-to-End Tourist Workflow (`FullWorkflowRegressionTest`) | Admin व Staff login, Destination/Supplier/Hotel creation, Tourist → Trip Enquiry (extra phones, child ages, tags, validation error `old()` retention) → Quote → Accept & Convert → Hotel Booking (`confirmation_no`, `voucher_status`) → Incoming Payment (`Log Payment` + PDF proof + duplicate submit idempotency) → Outgoing Payment → Account Transfer → Balance integrity (`total_amount - received_amount = due_amount`) सब verified। |
| Password Reset & External Integrations | **Pending** — `.env` में `MAIL_MAILER=log` है और live SMTP / external integration credentials उपलब्ध नहीं हैं। |

## 2. इस जाँच में क्या खराब मिला और क्या बदला

| समस्या (क्या खराब था) | क्या बदला | कैसे Verify किया |
| --- | --- | --- |
| Mobile (`390×844`) पर `/crm/trips` में `.trp-head` / `.trp-card` / `.trp-table` (`498px`) और `All Destinations` select दाईं ओर overflow हो रहे थे, और sidebar main content को ~600px नीचे धकेल रहा था। | [responsive.blade.php](file:///c:/xampp/htdocs/travelcrmjammu/resources/views/partials/travelcrm/responsive.blade.php) में `.trp-sidebar` को horizontal scrollable tab bar और `.trp-card` को horizontal scroll + `100%` search width दिया गया। | `php artisan view:cache` और full test suite (`TravelCrmTest`) से verified। |
| Mobile पर `/crm/trips/new` में **Destination and Duration** की 3-column grid (`1fr 1fr 130px`) और **Guest Details** की 2-column grid (`160px minmax(0,1fr)`) stack नहीं हो रही थीं, जिससे `No. of Nights` कट रहा था। | [trips-new.blade.php](file:///c:/xampp/htdocs/travelcrmjammu/resources/views/crm/screens/trips-new.blade.php) में `.nq-grid-3` व `.nq-grid-2` classes जोड़ीं और [responsive.blade.php](file:///c:/xampp/htdocs/travelcrmjammu/resources/views/partials/travelcrm/responsive.blade.php) में `<= 768px` पर `1fr` किया। | `TripsModuleTest` व `FullWorkflowRegressionTest` से verified। |
| Mobile पर `/crm/settings` (`.crm-settings-shell`, `.crm-form-grid`, `.crm-input`) `736px` तक overflow हो रहा था। | [responsive.blade.php](file:///c:/xampp/htdocs/travelcrmjammu/resources/views/partials/travelcrm/responsive.blade.php) में settings shell, horizontal tabs, `1fr` form grid और `max-width: 100%; box-sizing: border-box` जोड़ा। | `SettingsModuleTest` और `view:cache` से verified। |
| `Services → Hotels` व `Suppliers` के filter `<select>` (`All Destinations`, `All Status`) दो लाइनों में wrap हो रहे थे और mobile modals (`+ Add Hotel`) की ऊँचाई `90vh` से अधिक होकर buttons नीचे कट रहे थे। | [services-styles.blade.php](file:///c:/xampp/htdocs/travelcrmjammu/resources/views/crm/partials/services-styles.blade.php) व [suppliers-workspace.blade.php](file:///c:/xampp/htdocs/travelcrmjammu/resources/views/crm/partials/suppliers-workspace.blade.php) में `white-space: nowrap` और [responsive.blade.php](file:///c:/xampp/htdocs/travelcrmjammu/resources/views/partials/travelcrm/responsive.blade.php) में modal `max-height: 84vh` सेट किया। | `ServicesModuleTest` व `SuppliersModuleTest` से verified। |
| पहले से मौजूद `/screens/hotels.html` आदि links और form edge-cases (duplicate payment, booking confirmation, unchecked checkboxes, validation `old()` values)। | [routes/web.php](file:///c:/xampp/htdocs/travelcrmjammu/routes/web.php) व [header.blade.php](file:///c:/xampp/htdocs/travelcrmjammu/resources/views/partials/travelcrm/header.blade.php) में सभी module routes जुड़े; [FullWorkflowRegressionTest.php](file:///c:/xampp/htdocs/travelcrmjammu/tests/Feature/FullWorkflowRegressionTest.php) में E2E regression test जोड़ा गया। | SQLite और MySQL `jammutravel_test` दोनों पर 52/52 tests पास। |

## 3. “Static preview” (`#preview`) वाले पुराने Demo Screens (Backend / Business Rule आवश्यक)

मुख्य CRM modules और `/guide` के सभी active links अब live controllers से जुड़े हैं। नीचे दिए गए पुराने static snapshot screens में अभी `#preview` placeholder buttons हैं जिनके लिए अलग backend या business rule तय करना बाकी है:

| Screen URL | मुख्य Buttons / Actions (`#preview`) | आवश्यक निर्णय |
| --- | --- | --- |
| `/screens/trips-90252-new-quote-dcd1d583.blade.php` व `/screens/trips-90252-quotes-209722-edit-itinerary.blade.php` | Day-wise itinerary builder, hotel/room/cab rate auto-pick, markup & PDF quote export | क्या day-wise itinerary builder को `TripQuote` JSON/table में save करना है या मौजूदा simple quote form ही रखना है? |
| `/screens/trips-90252-services-bookings.blade.php` व `/screens/trips-91356-services-bookings-hotels.blade.php` | Trip के अंदर से inline hotel/cab booking status & voucher send | क्या inline trip-booking drawer बनाना है या `Bookings → Hotel Bookings` (`/crm/bookings/hotels`) से manage करना है? |
| `/screens/trips-90252-docs.blade.php` व `/screens/trips-90252-emails.blade.php` | Trip-level document checklist upload और threaded email reply | Document checklist को `OrganizationItem` / `DataDrive` से जोड़ना है या `TripsShow` में tab जोड़ना है? |
| `/screens/hotel-bookings-calendar.blade.php` व `/screens/operational-bookings-calendar.blade.php` | Calendar cell quick-edit / drag-reschedule | Live calendar controller `BookingController::operationalCalendar` में date-range filter व quick-edit जोड़ना है या read-only रखना है? |
| `/screens/trip-plan-requests-report.blade.php` व `/screens/latest-release-notes.blade.php` | Report export filter / Release notes feedback link | Report CSV export जोड़ना है और release notes feedback URL तय करना है। |

## 4. आपके लिए बाकी Manual Checks

इन checks के लिए अपने test/staging account और test records इस्तेमाल करें:

| प्राथमिकता | क्या करें | क्या दिखना चाहिए / Pending स्थिति |
| --- | --- | --- |
| 1 | Live SMTP credentials (`.env` में `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_USERNAME`, `MAIL_PASSWORD`) सेट करके **Forgot Password** (`/forgot-password`) और Trip Mail भेजें। | **Pending** — Test inbox में password-reset व trip email की वास्तविक delivery जाँचें। |
| 2 | यदि कोई external webhook / WhatsApp / payment gateway integration सक्रिय किया है, तो उसका live sandbox endpoint टेस्ट करें। | **Pending** — External service के sandbox log में payload पहुँचना चाहिए। |
| 3 | Mobile (`390×844`) पर `Trips`, `New Query`, `Settings` और `Services → Hotels` खोलकर `Save` / `Cancel` और horizontal scroll जाँचें। | कोई horizontal page overflow न हो और सभी form buttons आसानी से click हों। |
| 4 | किसी भी अलग server (`foundida.in` आदि) पर deploy करते समय `php artisan migrate --force; php artisan optimize:clear; php artisan route:cache; php artisan view:cache` चलाएँ। | सभी नए routes और columns (`confirmation_no`, `is_verified`, `accounts` fields) active मिलें। |
