<?php

namespace App\Http\Controllers\Crm;

use App\Models\Booking;
use App\Models\CabType;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\HotelPrice;
use App\Models\OrganizationItem;
use App\Models\Supplier;
use App\Models\TransportService;
use App\Models\TransportServicePrice;
use App\Models\TravelActivity;
use App\Models\TravelActivityPrice;
use App\Models\Visa;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ServiceController extends BaseCrmController
{
    public function hotels(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $destinationId = $request->query('destination_id');

        $hotels = $this->safeCollection('hotels', function () use ($search, $destinationId) {
            $query = Hotel::with(['supplier', 'destination'])->orderBy('name');

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('meal_plan', 'like', "%{$search}%");
                });
            }
            if ($destinationId) {
                $query->where('destination_id', $destinationId);
            }

            return $query->get();
        });

        return $this->renderScreen('hotels', [
            'hotels' => $hotels,
            'search' => $search,
            'destinationId' => $destinationId,
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::orderBy('name')->get()),
            'destinations' => $this->safeCollection('destinations', fn () => Destination::orderBy('name')->get()),
        ]);
    }

    public function showHotel(Hotel $hotel): View
    {
        $hotel->load(['supplier', 'destination', 'prices' => fn ($q) => $q->latest()]);

        $recentBookings = $this->safeCollection('bookings', fn () => Booking::with('trip')
            ->where('type', 'hotel')
            ->where(function ($query) use ($hotel) {
                $query->where('hotel_id', $hotel->id)
                    ->orWhere(fn ($unlinked) => $unlinked->whereNull('hotel_id')->where('service_name', $hotel->name));
            })
            ->latest()
            ->take(10)
            ->get());

        return $this->renderScreen('hotels-show', [
            'hotel' => $hotel,
            'recentBookings' => $recentBookings,
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::orderBy('name')->get()),
            'destinations' => $this->safeCollection('destinations', fn () => Destination::orderBy('name')->get()),
        ]);
    }

    public function storeHotel(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'star_rating' => ['nullable', 'integer', 'min:1', 'max:7'],
            'city' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:500'],
            'meal_plan' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Hotel::create([
            'name' => $validated['name'],
            'supplier_id' => $validated['supplier_id'] ?? null,
            'destination_id' => $validated['destination_id'] ?? null,
            'star_rating' => $validated['star_rating'] ?? null,
            'city' => $validated['city'] ?? null,
            'address' => $validated['address'] ?? null,
            'meal_plan' => $validated['meal_plan'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Hotel created successfully.');
    }

    public function updateHotel(Request $request, Hotel $hotel): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'star_rating' => ['nullable', 'integer', 'min:1', 'max:7'],
            'city' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:500'],
            'meal_plan' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $hotel->update([
            'name' => $validated['name'],
            'supplier_id' => $validated['supplier_id'] ?? null,
            'destination_id' => $validated['destination_id'] ?? null,
            'star_rating' => $validated['star_rating'] ?? null,
            'city' => $validated['city'] ?? null,
            'address' => $validated['address'] ?? null,
            'meal_plan' => $validated['meal_plan'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Hotel updated successfully.');
    }

    public function destroyHotel(Hotel $hotel): RedirectResponse
    {
        $hotel->delete();

        return back()->with('success', 'Hotel deleted.');
    }

    public function hotelPrices(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $hotelId = $request->query('hotel_id');

        $prices = $this->safeCollection('hotel_prices', function () use ($search, $hotelId) {
            $query = HotelPrice::with('hotel')->latest();
            if ($hotelId) {
                $query->where('hotel_id', $hotelId);
            }
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('room_type', 'like', "%{$search}%")
                        ->orWhere('meal_plan', 'like', "%{$search}%")
                        ->orWhereHas('hotel', fn ($h) => $h->where('name', 'like', "%{$search}%"));
                });
            }

            return $query->get();
        });

        return $this->renderScreen('hotel-prices', [
            'prices' => $prices,
            'search' => $search,
            'hotelId' => $hotelId,
            'hotels' => $this->safeCollection('hotels', fn () => Hotel::orderBy('name')->get()),
        ]);
    }

    public function storeHotelPrice(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hotel_id' => ['required', 'exists:hotels,id'],
            'room_type' => ['required', 'string', 'max:120'],
            'meal_plan' => ['nullable', 'string', 'max:120'],
            'season_start' => ['nullable', 'date'],
            'season_end' => ['nullable', 'date'],
            'rate' => ['required', 'numeric', 'min:0'],
            'extra_bed_rate' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
        ]);

        HotelPrice::create([
            'hotel_id' => $validated['hotel_id'],
            'room_type' => $validated['room_type'],
            'meal_plan' => $validated['meal_plan'] ?? null,
            'season_start' => $validated['season_start'] ?? null,
            'season_end' => $validated['season_end'] ?? null,
            'rate' => $validated['rate'],
            'extra_bed_rate' => $validated['extra_bed_rate'] ?? 0,
            'currency' => strtoupper($validated['currency']),
        ]);

        return back()->with('success', 'Hotel price added.');
    }

    public function updateHotelPrice(Request $request, HotelPrice $hotelPrice): RedirectResponse
    {
        $validated = $request->validate([
            'hotel_id' => ['required', 'exists:hotels,id'],
            'room_type' => ['required', 'string', 'max:120'],
            'meal_plan' => ['nullable', 'string', 'max:120'],
            'season_start' => ['nullable', 'date'],
            'season_end' => ['nullable', 'date'],
            'rate' => ['required', 'numeric', 'min:0'],
            'extra_bed_rate' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
        ]);

        $hotelPrice->update([
            'hotel_id' => $validated['hotel_id'],
            'room_type' => $validated['room_type'],
            'meal_plan' => $validated['meal_plan'] ?? null,
            'season_start' => $validated['season_start'] ?? null,
            'season_end' => $validated['season_end'] ?? null,
            'rate' => $validated['rate'],
            'extra_bed_rate' => $validated['extra_bed_rate'] ?? 0,
            'currency' => strtoupper($validated['currency']),
        ]);

        return back()->with('success', 'Hotel price updated.');
    }

    public function destroyHotelPrice(HotelPrice $hotelPrice): RedirectResponse
    {
        $hotelPrice->delete();

        return back()->with('success', 'Hotel price deleted.');
    }

    public function transport(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $services = $this->safeCollection('transport_services', function () use ($search) {
            $query = TransportService::with(['supplier', 'destination', 'cabType'])->orderBy('title');
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }

            return $query->get();
        });

        return $this->renderScreen('transport-services', [
            'services' => $services,
            'search' => $search,
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::orderBy('name')->get()),
            'destinations' => $this->safeCollection('destinations', fn () => Destination::orderBy('name')->get()),
            'cabTypes' => $this->safeCollection('cab_types', fn () => CabType::orderBy('name')->get()),
        ]);
    }

    public function storeTransport(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'cab_type_id' => ['nullable', 'exists:cab_types,id'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        TransportService::create([
            'title' => $validated['title'],
            'supplier_id' => $validated['supplier_id'] ?? null,
            'destination_id' => $validated['destination_id'] ?? null,
            'cab_type_id' => $validated['cab_type_id'] ?? null,
            'capacity' => $validated['capacity'] ?? 4,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Transport service added.');
    }

    public function updateTransport(Request $request, TransportService $transportService): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'cab_type_id' => ['nullable', 'exists:cab_types,id'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $transportService->update([
            'title' => $validated['title'],
            'supplier_id' => $validated['supplier_id'] ?? null,
            'destination_id' => $validated['destination_id'] ?? null,
            'cab_type_id' => $validated['cab_type_id'] ?? null,
            'capacity' => $validated['capacity'] ?? 4,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Transport service updated.');
    }

    public function destroyTransport(TransportService $transportService): RedirectResponse
    {
        $transportService->delete();

        return back()->with('success', 'Transport service deleted.');
    }

    public function transportPrices(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $prices = $this->safeCollection('transport_service_prices', function () use ($search) {
            $query = TransportServicePrice::with('transportService')->latest();
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('notes', 'like', "%{$search}%")
                        ->orWhereHas('transportService', fn ($t) => $t->where('title', 'like', "%{$search}%"));
                });
            }

            return $query->get();
        });

        return $this->renderScreen('transport-service-prices', [
            'prices' => $prices,
            'search' => $search,
            'services' => $this->safeCollection('transport_services', fn () => TransportService::orderBy('title')->get()),
        ]);
    }

    public function storeTransportPrice(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'transport_service_id' => ['required', 'exists:transport_services,id'],
            'season_start' => ['nullable', 'date'],
            'season_end' => ['nullable', 'date'],
            'rate' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        TransportServicePrice::create([
            'transport_service_id' => $validated['transport_service_id'],
            'season_start' => $validated['season_start'] ?? null,
            'season_end' => $validated['season_end'] ?? null,
            'rate' => $validated['rate'],
            'currency' => strtoupper($validated['currency']),
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Transport price added.');
    }

    public function updateTransportPrice(Request $request, TransportServicePrice $transportServicePrice): RedirectResponse
    {
        $validated = $request->validate([
            'transport_service_id' => ['required', 'exists:transport_services,id'],
            'season_start' => ['nullable', 'date'],
            'season_end' => ['nullable', 'date'],
            'rate' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $transportServicePrice->update([
            'transport_service_id' => $validated['transport_service_id'],
            'season_start' => $validated['season_start'] ?? null,
            'season_end' => $validated['season_end'] ?? null,
            'rate' => $validated['rate'],
            'currency' => strtoupper($validated['currency']),
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Transport price updated.');
    }

    public function destroyTransportPrice(TransportServicePrice $transportServicePrice): RedirectResponse
    {
        $transportServicePrice->delete();

        return back()->with('success', 'Transport price deleted.');
    }

    public function activities(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $activities = $this->safeCollection('travel_activities', function () use ($search) {
            $query = TravelActivity::with(['supplier', 'destination'])->orderBy('title');
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('duration', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }

            return $query->get();
        });

        return $this->renderScreen('travel-activities', [
            'activities' => $activities,
            'search' => $search,
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::orderBy('name')->get()),
            'destinations' => $this->safeCollection('destinations', fn () => Destination::orderBy('name')->get()),
        ]);
    }

    public function storeActivity(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'duration' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        TravelActivity::create([
            'title' => $validated['title'],
            'supplier_id' => $validated['supplier_id'] ?? null,
            'destination_id' => $validated['destination_id'] ?? null,
            'duration' => $validated['duration'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Activity added.');
    }

    public function updateActivity(Request $request, TravelActivity $travelActivity): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'duration' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $travelActivity->update([
            'title' => $validated['title'],
            'supplier_id' => $validated['supplier_id'] ?? null,
            'destination_id' => $validated['destination_id'] ?? null,
            'duration' => $validated['duration'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Activity updated.');
    }

    public function destroyActivity(TravelActivity $travelActivity): RedirectResponse
    {
        $travelActivity->delete();

        return back()->with('success', 'Activity deleted.');
    }

    public function activityPrices(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $prices = $this->safeCollection('travel_activity_prices', function () use ($search) {
            $query = TravelActivityPrice::with('travelActivity')->latest();
            if ($search !== '') {
                $query->whereHas('travelActivity', fn ($a) => $a->where('title', 'like', "%{$search}%"));
            }

            return $query->get();
        });

        return $this->renderScreen('travel-activity-prices', [
            'prices' => $prices,
            'search' => $search,
            'activities' => $this->safeCollection('travel_activities', fn () => TravelActivity::orderBy('title')->get()),
        ]);
    }

    public function storeActivityPrice(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'travel_activity_id' => ['required', 'exists:travel_activities,id'],
            'season_start' => ['nullable', 'date'],
            'season_end' => ['nullable', 'date'],
            'adult_rate' => ['required', 'numeric', 'min:0'],
            'child_rate' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
        ]);

        TravelActivityPrice::create([
            'travel_activity_id' => $validated['travel_activity_id'],
            'season_start' => $validated['season_start'] ?? null,
            'season_end' => $validated['season_end'] ?? null,
            'adult_rate' => $validated['adult_rate'],
            'child_rate' => $validated['child_rate'] ?? 0,
            'currency' => strtoupper($validated['currency']),
        ]);

        return back()->with('success', 'Activity price added.');
    }

    public function updateActivityPrice(Request $request, TravelActivityPrice $travelActivityPrice): RedirectResponse
    {
        $validated = $request->validate([
            'travel_activity_id' => ['required', 'exists:travel_activities,id'],
            'season_start' => ['nullable', 'date'],
            'season_end' => ['nullable', 'date'],
            'adult_rate' => ['required', 'numeric', 'min:0'],
            'child_rate' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
        ]);

        $travelActivityPrice->update([
            'travel_activity_id' => $validated['travel_activity_id'],
            'season_start' => $validated['season_start'] ?? null,
            'season_end' => $validated['season_end'] ?? null,
            'adult_rate' => $validated['adult_rate'],
            'child_rate' => $validated['child_rate'] ?? 0,
            'currency' => strtoupper($validated['currency']),
        ]);

        return back()->with('success', 'Activity price updated.');
    }

    public function destroyActivityPrice(TravelActivityPrice $travelActivityPrice): RedirectResponse
    {
        $travelActivityPrice->delete();

        return back()->with('success', 'Activity price deleted.');
    }

    public function dataDrive(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $folder = trim((string) $request->query('folder', ''));

        $items = $this->safeCollection('organization_items', function () use ($search, $folder) {
            $query = OrganizationItem::where('module', 'data_drive')->latest();
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }
            if ($folder !== '') {
                $query->where('code', $folder);
            }

            return $query->get();
        });

        return $this->renderScreen('data-drive', [
            'items' => $items,
            'search' => $search,
            'folder' => $folder,
        ]);
    }

    public function storeDataDrive(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'folder' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'external_url' => ['nullable', 'url', 'max:500'],
            'file' => ['nullable', 'file', 'max:10240'],
        ]);

        $meta = [
            'external_url' => $validated['external_url'] ?? null,
            'file_path' => null,
            'file_name' => null,
            'file_size' => null,
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $meta['file_path'] = $file->store('data-drive', 'public');
            $meta['file_name'] = $file->getClientOriginalName();
            $meta['file_size'] = $file->getSize();
        }

        OrganizationItem::create([
            'module' => 'data_drive',
            'title' => $validated['title'],
            'code' => $validated['folder'] ?? 'General',
            'description' => $validated['description'] ?? null,
            'meta' => $meta,
            'is_active' => true,
            'created_by' => auth()->user()?->name ?? 'System',
        ]);

        return back()->with('success', 'Document saved to Data Drive.');
    }

    public function downloadDataDrive(OrganizationItem $item): StreamedResponse|RedirectResponse
    {
        abort_unless($item->module === 'data_drive', 404);
        $path = $item->meta['file_path'] ?? null;
        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->download($path, $item->meta['file_name'] ?? basename($path));
        }

        $url = $item->meta['external_url'] ?? null;
        if ($url) {
            return redirect()->away($url);
        }

        return back()->withErrors(['file' => 'No downloadable file attached to this item.']);
    }

    public function destroyDataDrive(OrganizationItem $item): RedirectResponse
    {
        abort_unless($item->module === 'data_drive', 404);
        $path = $item->meta['file_path'] ?? null;
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
        $item->delete();

        return back()->with('success', 'Document deleted from Data Drive.');
    }

    public function visa(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $visas = $this->safeCollection('visas', function () use ($search) {
            $query = Visa::with('supplier')->orderBy('country');
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('country', 'like', "%{$search}%")
                        ->orWhere('visa_type', 'like', "%{$search}%");
                });
            }

            return $query->get();
        });

        return $this->renderScreen('visa', [
            'visas' => $visas,
            'search' => $search,
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::orderBy('name')->get()),
        ]);
    }

    public function storeVisa(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'country' => ['required', 'string', 'max:120'],
            'visa_type' => ['required', 'string', 'max:120'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'processing_days' => ['nullable', 'integer', 'min:1'],
            'validity' => ['nullable', 'string', 'max:120'],
            'rate' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Visa::create([
            'country' => $validated['country'],
            'visa_type' => $validated['visa_type'],
            'supplier_id' => $validated['supplier_id'] ?? null,
            'processing_days' => $validated['processing_days'] ?? 7,
            'validity' => $validated['validity'] ?? null,
            'rate' => $validated['rate'],
            'currency' => strtoupper($validated['currency']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Visa service added.');
    }

    public function updateVisa(Request $request, Visa $visa): RedirectResponse
    {
        $validated = $request->validate([
            'country' => ['required', 'string', 'max:120'],
            'visa_type' => ['required', 'string', 'max:120'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'processing_days' => ['nullable', 'integer', 'min:1'],
            'validity' => ['nullable', 'string', 'max:120'],
            'rate' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $visa->update([
            'country' => $validated['country'],
            'visa_type' => $validated['visa_type'],
            'supplier_id' => $validated['supplier_id'] ?? null,
            'processing_days' => $validated['processing_days'] ?? 7,
            'validity' => $validated['validity'] ?? null,
            'rate' => $validated['rate'],
            'currency' => strtoupper($validated['currency']),
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Visa service updated.');
    }

    public function destroyVisa(Visa $visa): RedirectResponse
    {
        $visa->delete();

        return back()->with('success', 'Visa service deleted.');
    }

    public function screen(string $screen): View
    {
        return $this->renderScreen($screen);
    }
}
