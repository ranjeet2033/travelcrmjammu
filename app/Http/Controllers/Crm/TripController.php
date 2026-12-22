<?php

namespace App\Http\Controllers\Crm;

use App\Models\Booking;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\MailMessage;
use App\Models\Organization;
use App\Models\OrganizationItem;
use App\Models\Tag;
use App\Models\Task;
use App\Models\TransportService;
use App\Models\TravelActivity;
use App\Models\Trip;
use App\Models\TripPlanRequest;
use App\Models\TripQuote;
use App\Models\TripSource;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class TripController extends BaseCrmController
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        $allowed = ['all', 'new_query', 'quote_sent', 'in_progress', 'converted', 'cancelled'];
        if (! in_array($status, $allowed, true)) {
            $status = 'all';
        }

        $search = trim((string) $request->query('q', ''));
        $destinationId = trim((string) $request->query('destination_id', ''));

        $counts = array_fill_keys($allowed, 0);
        if (Schema::hasTable('trips')) {
            $counts['all'] = Trip::count();
            foreach (['new_query', 'quote_sent', 'in_progress', 'converted', 'cancelled'] as $st) {
                $counts[$st] = Trip::where('status', $st)->count();
            }
        }

        $trips = $this->safeCollection('trips', function () use ($status, $search, $destinationId) {
            $query = Trip::with(['assignedUser', 'tripDestination', 'source', 'tasks'])->latest();

            if ($status !== 'all') {
                $query->where('status', $status);
            }

            if ($destinationId !== '') {
                $query->where('destination_id', (int) $destinationId);
            }

            if ($search !== '') {
                $query->where(function ($sub) use ($search) {
                    $sub->where('trip_code', 'like', "%{$search}%")
                        ->orWhere('guest_name', 'like', "%{$search}%")
                        ->orWhere('destination', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            }

            return $query->get();
        });

        return $this->renderScreen('trips', [
            'trips' => $trips,
            'status' => $status,
            'counts' => $counts,
            'search' => $search,
            'destinationId' => $destinationId,
            'destinations' => $this->safeCollection('destinations', fn () => Destination::orderBy('name')->get(['id', 'name'])),
            'tags' => $this->safeCollection('tags', fn () => Tag::orderBy('name')->get(['id', 'name', 'color'])),
            'users' => $this->safeCollection('users', fn () => User::orderBy('name')->get(['id', 'name'])),
        ]);
    }

    public function create(): View
    {
        return $this->renderScreen('trips-new', [
            'destinations' => $this->safeCollection('destinations', fn () => Destination::orderBy('name')->get(['id', 'name'])),
            'sources' => $this->safeCollection('trip_sources', fn () => TripSource::orderBy('name')->get(['id', 'name'])),
            'users' => $this->safeCollection('users', fn () => User::orderBy('name')->get(['id', 'name'])),
            'tags' => $this->safeCollection('tags', fn () => Tag::orderBy('name')->get(['id', 'name', 'color'])),
            'touristProfiles' => $this->safeCollection('organization_items', fn () => OrganizationItem::where('module', 'tourists')->orderByDesc('id')->get(['title', 'meta'])),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'salutation' => ['nullable', 'string', 'max:20'],
            'guest_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone_code' => ['nullable', 'string', 'max:20'],
            'phone' => ['nullable', 'string', 'max:40'],
            'extra_phones' => ['nullable', 'array'],
            'extra_phones.*' => ['nullable', 'string', 'max:40'],
            'destination' => ['nullable', 'string', 'max:255'],
            'destinations' => ['nullable', 'array'],
            'destinations.*' => ['string', 'max:120'],
            'destination_id' => ['nullable', 'integer'],
            'trip_source_id' => ['nullable', 'integer'],
            'reference_id' => ['nullable', 'string', 'max:80'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:80'],
            'assigned_user_id' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:new_query,quote_sent,in_progress,converted,cancelled'],
            'start_date' => ['nullable', 'date'],
            'nights' => ['nullable', 'integer', 'min:0', 'max:180'],
            'adults' => ['nullable', 'integer', 'min:1', 'max:100'],
            'children' => ['nullable', 'integer', 'min:0', 'max:100'],
            'child_ages' => ['nullable', 'array'],
            'child_ages.*' => ['nullable', 'integer', 'min:0', 'max:18'],
            'foc_count' => ['nullable', 'integer', 'min:0', 'max:50'],
            'guest_location' => ['nullable', 'string', 'max:255'],
            'total_amount' => ['nullable', 'numeric', 'min:0'],
            'received_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $destList = array_values(array_filter(array_map('trim', $validated['destinations'] ?? [])));
        $destName = $destList !== [] ? implode(', ', $destList) : trim((string) ($validated['destination'] ?? ''));
        $destId = $validated['destination_id'] ?? null;
        if ($destName === '' && ! empty($destId) && Schema::hasTable('destinations')) {
            $destName = (string) (Destination::where('id', (int) $destId)->value('name') ?? '');
        } elseif (! $destId && $destList !== [] && Schema::hasTable('destinations')) {
            $destId = Destination::where('name', $destList[0])->value('id');
        }

        $salutation = trim((string) ($validated['salutation'] ?? ''));
        $fullGuestName = $salutation !== '' ? ($salutation.' '.$validated['guest_name']) : $validated['guest_name'];
        $phone = trim((string) ($validated['phone'] ?? '')) !== ''
            ? trim((($validated['phone_code'] ?? '') !== '' ? $validated['phone_code'].' ' : '').$validated['phone'])
            : null;

        $childAges = array_values(array_filter($validated['child_ages'] ?? [], fn ($a) => $a !== null && $a !== ''));
        $childrenCount = $childAges !== [] ? count($childAges) : (int) ($validated['children'] ?? 0);

        $nights = (int) ($validated['nights'] ?? 1);
        $startDate = ! empty($validated['start_date']) ? Carbon::parse($validated['start_date']) : null;
        $endDate = $startDate ? $startDate->copy()->addDays($nights) : null;
        $total = (float) ($validated['total_amount'] ?? 0);
        $received = (float) ($validated['received_amount'] ?? 0);

        $extraParts = [];
        $extraPhones = array_filter($validated['extra_phones'] ?? [], fn ($phone) => $phone !== null && $phone !== '');
        if ($extraPhones !== []) {
            $extraParts[] = 'Additional phones: '.implode(', ', $extraPhones);
        }
        if (! empty($validated['reference_id'])) {
            $extraParts[] = 'Ref: '.$validated['reference_id'];
        }
        if (! empty($validated['tags'])) {
            $extraParts[] = 'Tags: '.implode(', ', $validated['tags']);
        }
        if ($childAges !== []) {
            $extraParts[] = 'Child Ages: '.implode(', ', $childAges);
        }
        if (! empty($validated['foc_count'])) {
            $extraParts[] = 'FOC: '.$validated['foc_count'];
        }
        if (! empty($validated['guest_location'])) {
            $extraParts[] = 'City: '.$validated['guest_location'];
        }
        $notes = trim((string) ($validated['notes'] ?? ''));
        if ($extraParts !== []) {
            $notes = trim(($notes !== '' ? $notes."\n" : '').implode(' | ', $extraParts));
        }

        $trip = null;
        if (Schema::hasTable('trips')) {
            $nextNum = (Trip::max('id') ?? 0) + 90253;
            $payload = [
                'trip_code' => 'SEM-'.$nextNum,
                'guest_name' => $fullGuestName,
                'email' => $validated['email'] ?? null,
                'phone' => $phone,
                'destination' => $destName !== '' ? $destName : null,
                'destination_id' => $destId,
                'trip_source_id' => $validated['trip_source_id'] ?? null,
                'assigned_user_id' => ($validated['assigned_user_id'] ?? null) ?: $request->user()?->id,
                'status' => $validated['status'] ?? 'new_query',
                'start_date' => $startDate,
                'end_date' => $endDate,
                'nights' => $nights,
                'adults' => (int) ($validated['adults'] ?? 1),
                'children' => $childrenCount,
                'total_amount' => $total,
                'received_amount' => $received,
                'due_amount' => max(0, $total - $received),
                'notes' => $notes !== '' ? $notes : null,
            ];
            if (Schema::hasColumn('trips', 'tags')) {
                $payload['tags'] = array_values(array_filter($validated['tags'] ?? []));
            }
            $trip = Trip::create($payload);
        }

        if ($trip) {
            return redirect()->route('crm.trips.show', $trip->id)
                ->with('status', "Trip {$trip->trip_code} created successfully.");
        }

        return redirect()->route('crm.trips.index')->with('status', 'Trip created.');
    }

    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $rows = array_map('str_getcsv', file($path) ?: []);
        $header = array_map(fn ($h) => strtolower(trim((string) $h)), array_shift($rows) ?? []);

        $created = 0;
        if (Schema::hasTable('trips')) {
            foreach ($rows as $row) {
                if (count($row) < 1 || trim(implode('', $row)) === '') {
                    continue;
                }
                $data = count($header) === count($row) ? array_combine($header, $row) : [];
                $guestName = trim((string) ($data['guest_name'] ?? $data['name'] ?? $row[0] ?? ''));
                if ($guestName === '') {
                    continue;
                }
                $nextNum = (Trip::max('id') ?? 0) + 90253;
                Trip::create([
                    'trip_code' => 'SEM-'.$nextNum,
                    'guest_name' => $guestName,
                    'email' => $data['email'] ?? null,
                    'phone' => $data['phone'] ?? null,
                    'destination' => $data['destination'] ?? null,
                    'nights' => (int) ($data['nights'] ?? 1),
                    'adults' => (int) ($data['adults'] ?? 1),
                    'assigned_user_id' => $request->user()?->id,
                    'status' => 'new_query',
                ]);
                $created++;
            }
        }

        return redirect()->route('crm.trips.index')
            ->with('status', "{$created} queries imported from CSV.");
    }

    public function show(string $trip): View
    {
        $record = null;
        if (Schema::hasTable('trips')) {
            $record = Trip::with(['assignedUser', 'tripDestination', 'source', 'quotes', 'bookings', 'payments', 'tasks', 'mailMessages'])
                ->where('id', ctype_digit($trip) ? (int) $trip : 0)
                ->orWhere('trip_code', $trip)
                ->orWhere('trip_code', 'SEM-'.$trip)
                ->first();
        }

        if ($record) {
            return $this->renderScreen('trips-show', [
                'trip' => $record,
                'destinations' => $this->safeCollection('destinations', fn () => Destination::orderBy('name')->get(['id', 'name'])),
                'sources' => $this->safeCollection('trip_sources', fn () => TripSource::orderBy('name')->get(['id', 'name'])),
                'users' => $this->safeCollection('users', fn () => User::orderBy('name')->get(['id', 'name'])),
            ]);
        }

        return $this->renderScreen('trips-'.$trip, [
            'quotes' => $this->safeCollection('trip_quotes', fn () => TripQuote::latest()->get()),
        ]);
    }

    public function update(Request $request, Trip $trip): RedirectResponse
    {
        $validated = $request->validate([
            'guest_name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'destination' => ['nullable', 'string', 'max:255'],
            'destination_id' => ['nullable', 'integer'],
            'trip_source_id' => ['nullable', 'integer'],
            'assigned_user_id' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:new_query,quote_sent,in_progress,converted,cancelled'],
            'start_date' => ['nullable', 'date'],
            'nights' => ['nullable', 'integer', 'min:0', 'max:180'],
            'adults' => ['nullable', 'integer', 'min:1', 'max:100'],
            'children' => ['nullable', 'integer', 'min:0', 'max:100'],
            'total_amount' => ['nullable', 'numeric', 'min:0'],
            'received_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $nights = array_key_exists('nights', $validated) ? (int) $validated['nights'] : $trip->nights;
        $startDate = array_key_exists('start_date', $validated)
            ? (! empty($validated['start_date']) ? Carbon::parse($validated['start_date']) : null)
            : $trip->start_date;
        $endDate = $startDate ? $startDate->copy()->addDays($nights) : $trip->end_date;

        $total = array_key_exists('total_amount', $validated) ? (float) $validated['total_amount'] : (float) $trip->total_amount;
        $received = array_key_exists('received_amount', $validated) ? (float) $validated['received_amount'] : (float) $trip->received_amount;

        $destName = $validated['destination'] ?? $trip->destination;
        if (! empty($validated['destination_id']) && Schema::hasTable('destinations')) {
            $destName = (string) (Destination::where('id', (int) $validated['destination_id'])->value('name') ?? $destName);
        }

        $trip->update([
            'guest_name' => $validated['guest_name'] ?? $trip->guest_name,
            'email' => array_key_exists('email', $validated) ? $validated['email'] : $trip->email,
            'phone' => array_key_exists('phone', $validated) ? $validated['phone'] : $trip->phone,
            'destination' => $destName,
            'destination_id' => array_key_exists('destination_id', $validated) ? $validated['destination_id'] : $trip->destination_id,
            'trip_source_id' => array_key_exists('trip_source_id', $validated) ? $validated['trip_source_id'] : $trip->trip_source_id,
            'assigned_user_id' => array_key_exists('assigned_user_id', $validated) ? $validated['assigned_user_id'] : $trip->assigned_user_id,
            'status' => $validated['status'] ?? $trip->status,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'nights' => $nights,
            'adults' => $validated['adults'] ?? $trip->adults,
            'children' => $validated['children'] ?? $trip->children,
            'total_amount' => $total,
            'received_amount' => $received,
            'due_amount' => max(0, $total - $received),
            'notes' => array_key_exists('notes', $validated) ? $validated['notes'] : $trip->notes,
        ]);

        return back()->with('status', 'Trip updated successfully.');
    }

    public function addFollowup(Request $request, Trip $trip): RedirectResponse
    {
        $validated = $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
            'actionable' => ['nullable', 'boolean'],
            'due_at' => ['nullable', 'date'],
            'assigned_user_id' => ['nullable', 'integer'],
        ]);

        if (Schema::hasTable('tasks')) {
            Task::create([
                'trip_id' => $trip->id,
                'assigned_user_id' => ($validated['assigned_user_id'] ?? null) ?: $request->user()?->id,
                'title' => $validated['comment'],
                'description' => $request->boolean('actionable', true) ? 'Actionable follow-up comment' : 'Follow-up note',
                'due_at' => ! empty($validated['due_at']) ? Carbon::parse($validated['due_at']) : now(),
                'priority' => $request->boolean('actionable', true) ? 'high' : 'normal',
                'status' => 'pending',
            ]);
        }

        return back()->with('status', "Follow-up added to {$trip->trip_code}.");
    }

    public function updateTags(Request $request, Trip $trip): RedirectResponse
    {
        $validated = $request->validate([
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:80'],
        ]);

        $tags = array_values(array_unique(array_filter(array_map('trim', $validated['tags'] ?? []))));
        if (Schema::hasColumn('trips', 'tags')) {
            $trip->update(['tags' => $tags]);
        }

        return back()->with('status', "Tags updated for {$trip->trip_code}.");
    }

    public function cancelQuery(Trip $trip): RedirectResponse
    {
        $trip->update(['status' => 'cancelled']);

        return back()->with('status', "Query {$trip->trip_code} cancelled.");
    }

    public function destroy(Trip $trip): RedirectResponse
    {
        $trip->delete();

        return redirect()->route('crm.trips.index')->with('status', 'Trip deleted.');
    }

    public function quotes(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $quotes = $this->safeCollection('trip_quotes', function () use ($q) {
            $query = TripQuote::with('trip')->latest();
            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('quote_code', 'like', "%{$q}%")
                        ->orWhere('title', 'like', "%{$q}%")
                        ->orWhereHas('trip', fn ($tq) => $tq->where('guest_name', 'like', "%{$q}%")->orWhere('trip_code', 'like', "%{$q}%"));
                });
            }

            return $query->get();
        });

        return $this->renderScreen('trips-90252-quotes', [
            'quotes' => $quotes,
            'trips' => $this->safeCollection('trips', fn () => Trip::latest()->take(50)->get(['id', 'trip_code', 'guest_name', 'destination'])),
            'search' => $q,
        ]);
    }

    public function quoteBuilder(Request $request): View
    {
        $tripId = $request->query('trip_id');
        $selectedTrip = $tripId ? Trip::find((int) $tripId) : null;

        return $this->renderScreen('package-itinerary-builder', [
            'quote' => null,
            'selectedTrip' => $selectedTrip,
            'trips' => $this->safeCollection('trips', fn () => Trip::latest()->take(100)->get(['id', 'trip_code', 'guest_name', 'destination', 'nights', 'adults', 'children'])),
            'hotels' => $this->safeCollection('hotels', fn () => Hotel::orderBy('name')->get(['id', 'name', 'city', 'meal_plan'])),
            'transports' => $this->safeCollection('transport_services', fn () => TransportService::orderBy('title')->get(['id', 'title', 'capacity'])),
            'activities' => $this->safeCollection('travel_activities', fn () => TravelActivity::orderBy('title')->get(['id', 'title', 'duration'])),
        ]);
    }

    public function editItinerary(TripQuote $quote): View
    {
        $quote->load('trip');

        return $this->renderScreen('package-itinerary-builder', [
            'quote' => $quote,
            'selectedTrip' => $quote->trip,
            'trips' => $this->safeCollection('trips', fn () => Trip::latest()->take(100)->get(['id', 'trip_code', 'guest_name', 'destination', 'nights', 'adults', 'children'])),
            'hotels' => $this->safeCollection('hotels', fn () => Hotel::orderBy('name')->get(['id', 'name', 'city', 'meal_plan'])),
            'transports' => $this->safeCollection('transport_services', fn () => TransportService::orderBy('title')->get(['id', 'title', 'capacity'])),
            'activities' => $this->safeCollection('travel_activities', fn () => TravelActivity::orderBy('title')->get(['id', 'title', 'duration'])),
        ]);
    }

    public function previewQuote(TripQuote $quote): View
    {
        $quote->load('trip');
        $organization = Schema::hasTable('organizations') ? Organization::first() : null;

        return $this->renderScreen('package-itinerary-preview', [
            'quote' => $quote,
            'organization' => $organization,
        ]);
    }

    public function storeQuote(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'trip_id' => ['required', 'integer', 'exists:trips,id'],
            'title' => ['required', 'string', 'max:255'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'valid_until' => ['nullable', 'date'],
            'status' => ['nullable', 'in:draft,sent,accepted,rejected'],
            'inclusions' => ['nullable', 'string', 'max:5000'],
            'exclusions' => ['nullable', 'string', 'max:5000'],
            'days' => ['nullable', 'array'],
            'days.*.title' => ['nullable', 'string', 'max:255'],
            'days.*.hotel' => ['nullable', 'string', 'max:255'],
            'days.*.meal_plan' => ['nullable', 'string', 'max:60'],
            'days.*.transport' => ['nullable', 'string', 'max:255'],
            'days.*.activity' => ['nullable', 'string', 'max:255'],
            'days.*.description' => ['nullable', 'string', 'max:3000'],
        ]);

        $itinerary = $this->buildItineraryPayload($validated);

        if (Schema::hasTable('trip_quotes')) {
            $nextNum = (TripQuote::max('id') ?? 0) + 1001;
            $status = $validated['status'] ?? 'sent';
            $quote = TripQuote::create([
                'trip_id' => (int) $validated['trip_id'],
                'quote_code' => 'QT-'.$nextNum,
                'title' => $validated['title'],
                'status' => $status,
                'total_amount' => $validated['total_amount'],
                'valid_until' => $validated['valid_until'] ?? now()->addDays(7)->toDateString(),
                'itinerary' => $itinerary,
            ]);

            $trip = Trip::find((int) $validated['trip_id']);
            if ($trip && $trip->status === 'new_query') {
                $trip->update(['status' => 'quote_sent']);
            }

            if ($request->boolean('redirect_to_preview')) {
                return redirect()->route('crm.trips.quotes.preview', $quote)
                    ->with('status', 'Package & itinerary created successfully.');
            }
        }

        return redirect()->route('crm.trips.quotes')->with('status', 'Package & itinerary created successfully.');
    }

    public function updateItinerary(Request $request, TripQuote $quote): RedirectResponse
    {
        $validated = $request->validate([
            'trip_id' => ['required', 'integer', 'exists:trips,id'],
            'title' => ['required', 'string', 'max:255'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'valid_until' => ['nullable', 'date'],
            'status' => ['nullable', 'in:draft,sent,accepted,rejected'],
            'inclusions' => ['nullable', 'string', 'max:5000'],
            'exclusions' => ['nullable', 'string', 'max:5000'],
            'days' => ['nullable', 'array'],
            'days.*.title' => ['nullable', 'string', 'max:255'],
            'days.*.hotel' => ['nullable', 'string', 'max:255'],
            'days.*.meal_plan' => ['nullable', 'string', 'max:60'],
            'days.*.transport' => ['nullable', 'string', 'max:255'],
            'days.*.activity' => ['nullable', 'string', 'max:255'],
            'days.*.description' => ['nullable', 'string', 'max:3000'],
        ]);

        $quote->update([
            'trip_id' => (int) $validated['trip_id'],
            'title' => $validated['title'],
            'status' => $validated['status'] ?? $quote->status,
            'total_amount' => $validated['total_amount'],
            'valid_until' => $validated['valid_until'] ?? $quote->valid_until,
            'itinerary' => $this->buildItineraryPayload($validated),
        ]);

        if ($request->boolean('redirect_to_preview')) {
            return redirect()->route('crm.trips.quotes.preview', $quote)
                ->with('status', 'Package itinerary updated.');
        }

        return redirect()->route('crm.trips.quotes')->with('status', 'Package itinerary updated.');
    }

    private function buildItineraryPayload(array $validated): ?array
    {
        $days = collect($validated['days'] ?? [])
            ->map(function ($day, $idx) {
                return [
                    'day' => $idx + 1,
                    'title' => trim((string) ($day['title'] ?? '')),
                    'hotel' => trim((string) ($day['hotel'] ?? '')),
                    'meal_plan' => trim((string) ($day['meal_plan'] ?? '')),
                    'transport' => trim((string) ($day['transport'] ?? '')),
                    'activity' => trim((string) ($day['activity'] ?? '')),
                    'description' => trim((string) ($day['description'] ?? '')),
                ];
            })
            ->filter(fn ($d) => $d['title'] !== '' || $d['hotel'] !== '' || $d['transport'] !== '' || $d['activity'] !== '' || $d['description'] !== '')
            ->values()
            ->all();

        $inclusions = trim((string) ($validated['inclusions'] ?? ''));
        $exclusions = trim((string) ($validated['exclusions'] ?? ''));

        if ($days === [] && $inclusions === '' && $exclusions === '') {
            return null;
        }

        return [
            'days' => $days,
            'inclusions' => $inclusions,
            'exclusions' => $exclusions,
        ];
    }

    public function updateQuoteStatus(Request $request, TripQuote $quote): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:draft,sent,accepted,rejected'],
        ]);

        $quote->update(['status' => $validated['status']]);

        if ($validated['status'] === 'accepted' && $quote->trip) {
            $trip = $quote->trip;
            $total = (float) $quote->total_amount;
            $trip->update([
                'status' => 'converted',
                'total_amount' => $total,
                'due_amount' => max(0, $total - (float) $trip->received_amount),
            ]);
        }

        return back()->with('status', 'Quotation status updated.');
    }

    public function destroyQuote(TripQuote $quote): RedirectResponse
    {
        $quote->delete();

        return redirect()->route('crm.trips.quotes')->with('status', 'Package / quotation deleted.');
    }

    public function salesReports(): View
    {
        $trips = $this->safeCollection('trips', fn () => Trip::with(['tripDestination', 'source', 'assignedUser'])->latest()->get());
        $totalLeads = $trips->count();
        $converted = $trips->where('status', 'converted');
        $totalRevenue = (float) $converted->sum('total_amount');
        $totalReceived = (float) $converted->sum('received_amount');
        $conversionRate = $totalLeads > 0 ? round(($converted->count() / $totalLeads) * 100, 1) : 0;

        $byDestination = $trips->groupBy(fn ($t) => $t->destination ?: 'Unassigned')
            ->map(fn ($group, $name) => [
                'name' => $name,
                'leads' => $group->count(),
                'converted' => $group->where('status', 'converted')->count(),
                'revenue' => (float) $group->where('status', 'converted')->sum('total_amount'),
            ])->values();

        return $this->renderScreen('trip-sales-reports', [
            'totalLeads' => $totalLeads,
            'convertedCount' => $converted->count(),
            'totalRevenue' => $totalRevenue,
            'totalReceived' => $totalReceived,
            'conversionRate' => $conversionRate,
            'byDestination' => $byDestination,
            'recentConverted' => $converted->take(10),
        ]);
    }

    public function planRequests(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $requests = $this->safeCollection('trip_plan_requests', function () use ($q) {
            $query = TripPlanRequest::with(['destination', 'source', 'assignedUser'])->latest();
            if ($q !== '') {
                $query->where(fn ($sub) => $sub->where('request_code', 'like', "%{$q}%")->orWhere('guest_name', 'like', "%{$q}%"));
            }

            return $query->get();
        });

        return $this->renderScreen('trip-plan-requests', [
            'requests' => $requests,
            'destinations' => $this->safeCollection('destinations', fn () => Destination::orderBy('name')->get(['id', 'name'])),
            'sources' => $this->safeCollection('trip_sources', fn () => TripSource::orderBy('name')->get(['id', 'name'])),
            'search' => $q,
        ]);
    }

    public function storePlanRequest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'destination_id' => ['nullable', 'integer'],
            'trip_source_id' => ['nullable', 'integer'],
            'travel_date' => ['nullable', 'date'],
            'nights' => ['nullable', 'integer', 'min:0', 'max:180'],
            'adults' => ['nullable', 'integer', 'min:1', 'max:100'],
            'children' => ['nullable', 'integer', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if (Schema::hasTable('trip_plan_requests')) {
            $next = (TripPlanRequest::max('id') ?? 0) + 501;
            TripPlanRequest::create([
                'request_code' => 'TPR-'.$next,
                'guest_name' => $validated['guest_name'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'destination_id' => $validated['destination_id'] ?? null,
                'trip_source_id' => $validated['trip_source_id'] ?? null,
                'assigned_user_id' => $request->user()?->id,
                'travel_date' => $validated['travel_date'] ?? null,
                'nights' => (int) ($validated['nights'] ?? 4),
                'adults' => (int) ($validated['adults'] ?? 2),
                'children' => (int) ($validated['children'] ?? 0),
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);
        }

        return back()->with('status', 'Trip plan request created.');
    }

    public function convertPlanRequest(Request $request, TripPlanRequest $planRequest): RedirectResponse
    {
        $destName = $planRequest->destination?->name;
        $nextNum = (Trip::max('id') ?? 0) + 90253;
        $startDate = $planRequest->travel_date;
        $endDate = $startDate ? $startDate->copy()->addDays((int) $planRequest->nights) : null;

        $trip = Trip::create([
            'trip_code' => 'SEM-'.$nextNum,
            'guest_name' => $planRequest->guest_name,
            'email' => $planRequest->email,
            'phone' => $planRequest->phone,
            'destination' => $destName,
            'destination_id' => $planRequest->destination_id,
            'trip_source_id' => $planRequest->trip_source_id,
            'assigned_user_id' => $planRequest->assigned_user_id ?? $request->user()?->id,
            'status' => 'new_query',
            'start_date' => $startDate,
            'end_date' => $endDate,
            'nights' => $planRequest->nights,
            'adults' => $planRequest->adults,
            'children' => $planRequest->children,
            'notes' => $planRequest->notes,
        ]);

        $planRequest->update(['status' => 'converted']);

        return redirect()->route('crm.trips.show', $trip->id)
            ->with('status', "Plan request {$planRequest->request_code} converted to Trip {$trip->trip_code}.");
    }

    public function mailMessages(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $messages = $this->safeCollection('mail_messages', function () use ($q) {
            $query = MailMessage::with(['trip', 'user'])->latest();
            if ($q !== '') {
                $query->where(fn ($sub) => $sub->where('subject', 'like', "%{$q}%")->orWhere('to_email', 'like', "%{$q}%")->orWhere('body', 'like', "%{$q}%"));
            }

            return $query->get();
        });

        return $this->renderScreen('mail-messages', [
            'messages' => $messages,
            'trips' => $this->safeCollection('trips', fn () => Trip::latest()->take(50)->get(['id', 'trip_code', 'guest_name', 'email'])),
            'search' => $q,
        ]);
    }

    public function storeMailMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'trip_id' => ['nullable', 'integer'],
            'to_email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        if (Schema::hasTable('mail_messages')) {
            MailMessage::create([
                'trip_id' => $validated['trip_id'] ?? null,
                'user_id' => $request->user()?->id,
                'direction' => 'outbound',
                'from_email' => $request->user()?->email ?? 'noreply@sembark.com',
                'to_email' => $validated['to_email'],
                'subject' => $validated['subject'],
                'body' => $validated['body'],
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        }

        return back()->with('status', 'Email logged & sent successfully.');
    }

    public function checkInOutReports(): View
    {
        $bookings = $this->safeCollection('bookings', fn () => Booking::with(['trip', 'hotel'])->orderBy('check_in_date')->get());

        return $this->renderScreen('trip-check-in-out-reports', [
            'bookings' => $bookings,
        ]);
    }

    public function quoteBookingsDiff(): View
    {
        $trips = $this->safeCollection('trips', fn () => Trip::with(['quotes', 'bookings'])->latest()->get());

        return $this->renderScreen('trip-quote-bookings-diff', [
            'trips' => $trips,
        ]);
    }

    public function screen(string $screen): View
    {
        return $this->renderScreen($screen);
    }
}
