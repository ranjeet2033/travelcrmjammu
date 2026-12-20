<?php

namespace App\Http\Controllers\Crm;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Supplier;
use App\Models\Trip;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class BookingController extends BaseCrmController
{
    public function hotelBookings(Request $request): View
    {
        $tab = (string) $request->query('tab', 'new');
        $allowedTabs = ['new', 'in_progress', 'on_hold', 'booked', 'on_trip', 'past', 'dropped', 'all'];
        if (! in_array($tab, $allowedTabs, true)) {
            $tab = 'new';
        }

        $viewMode = $request->query('view', 'list') === 'calendar' ? 'calendar' : 'list';
        $search = trim((string) $request->query('q', ''));
        $offset = (int) $request->query('offset', 0);

        $allHotels = $this->safeCollection('bookings', fn () => Booking::with(['trip.assignedUser', 'trip.source', 'supplier', 'hotel'])
            ->where('type', 'hotel')
            ->latest()
            ->get());

        $today = Carbon::today();
        $tabFilter = function ($b) use ($tab, $today): bool {
            $st = strtolower((string) $b->status);
            $in = $b->check_in_date ? Carbon::parse($b->check_in_date) : null;
            $out = $b->check_out_date ? Carbon::parse($b->check_out_date) : null;

            return match ($tab) {
                'new' => in_array($st, ['pending', 'initialized', 'new'], true),
                'in_progress' => $st === 'in_progress',
                'on_hold' => $st === 'on_hold',
                'booked' => in_array($st, ['booked', 'confirmed'], true),
                'on_trip' => $in && $out && $today->betweenIncluded($in, $out),
                'past' => $out && $out->lt($today),
                'dropped' => in_array($st, ['dropped', 'cancelled'], true),
                default => true,
            };
        };

        $filtered = $allHotels->filter($tabFilter);
        if ($search !== '') {
            $needle = mb_strtolower($search);
            $filtered = $filtered->filter(function ($b) use ($needle) {
                return str_contains(mb_strtolower((string) $b->booking_code), $needle)
                    || str_contains(mb_strtolower((string) $b->service_name), $needle)
                    || str_contains(mb_strtolower((string) ($b->trip?->trip_code ?? '')), $needle)
                    || str_contains(mb_strtolower((string) ($b->trip?->guest_name ?? '')), $needle)
                    || str_contains(mb_strtolower((string) ($b->trip?->destination ?? '')), $needle);
            });
        }
        $filtered = $filtered->values();

        // Build 12-day calendar window
        $calStart = $today->copy()->addDays($offset * 7)->subDays(2);
        $calendarDays = [];
        for ($i = 0; $i < 12; $i++) {
            $day = $calStart->copy()->addDays($i);
            $dayStr = $day->toDateString();
            $checkIns = $allHotels->filter(fn ($b) => optional($b->check_in_date)->toDateString() === $dayStr)->count();
            $checkOuts = $allHotels->filter(fn ($b) => optional($b->check_out_date)->toDateString() === $dayStr)->count();
            $staying = $allHotels->filter(function ($b) use ($day) {
                if (! $b->check_in_date) {
                    return false;
                }
                $in = Carbon::parse($b->check_in_date);
                $out = $b->check_out_date ? Carbon::parse($b->check_out_date) : $in->copy()->addDays(max(1, (int) $b->nights));

                return $day->gte($in) && $day->lt($out);
            });
            $bookedCount = $staying->filter(fn ($b) => in_array($b->status, ['booked', 'confirmed'], true))->count();
            $pendingCount = $staying->count() - $bookedCount;

            $calendarDays[] = [
                'date' => $day,
                'is_today' => $day->isSameDay($today),
                'in' => $checkIns,
                'out' => $checkOuts,
                'booked' => $bookedCount,
                'pending' => $pendingCount,
                'total' => $staying->count(),
                'items' => $staying->values(),
            ];
        }

        $pendingAlertCount = $allHotels->filter(fn ($b) => ! in_array($b->status, ['booked', 'confirmed', 'dropped', 'cancelled'], true))->count();

        return $this->renderScreen('hotel-bookings', [
            'bookings' => $filtered,
            'allBookings' => $allHotels,
            'tab' => $tab,
            'viewMode' => $viewMode,
            'search' => $search,
            'offset' => $offset,
            'calendarDays' => $calendarDays,
            'pendingAlertCount' => $pendingAlertCount,
            'trips' => $this->safeCollection('trips', fn () => Trip::latest()->take(50)->get(['id', 'trip_code', 'guest_name', 'destination'])),
            'hotels' => $this->safeCollection('hotels', fn () => Hotel::orderBy('name')->get(['id', 'name', 'city', 'star_rating'])),
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::orderBy('name')->get(['id', 'name'])),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:hotel,transport,activity,visa,operational'],
            'trip_id' => ['nullable', 'integer'],
            'hotel_id' => ['nullable', 'integer'],
            'supplier_id' => ['nullable', 'integer'],
            'service_name' => ['nullable', 'string', 'max:255'],
            'check_in_date' => ['nullable', 'date'],
            'nights' => ['nullable', 'integer', 'min:0', 'max:180'],
            'status' => ['nullable', 'string', 'max:40'],
            'voucher_status' => ['nullable', 'string', 'max:40'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $serviceName = trim((string) ($validated['service_name'] ?? ''));
        if ($serviceName === '' && ! empty($validated['hotel_id']) && Schema::hasTable('hotels')) {
            $serviceName = (string) (Hotel::where('id', (int) $validated['hotel_id'])->value('name') ?? 'Hotel Booking');
        }
        if ($serviceName === '') {
            $serviceName = ucfirst($validated['type']).' Booking';
        }

        $nights = (int) ($validated['nights'] ?? 1);
        $checkIn = ! empty($validated['check_in_date']) ? Carbon::parse($validated['check_in_date']) : null;
        $checkOut = $checkIn ? $checkIn->copy()->addDays($nights) : null;

        if (Schema::hasTable('bookings')) {
            $next = (Booking::max('id') ?? 0) + 101;
            Booking::create([
                'booking_code' => 'BK-'.$next,
                'trip_id' => $validated['trip_id'] ?? null,
                'hotel_id' => $validated['hotel_id'] ?? null,
                'supplier_id' => $validated['supplier_id'] ?? null,
                'type' => $validated['type'],
                'service_name' => $serviceName,
                'check_in_date' => $checkIn,
                'check_out_date' => $checkOut,
                'nights' => $nights,
                'status' => $validated['status'] ?? 'initialized',
                'voucher_status' => $validated['voucher_status'] ?? 'pending',
                'amount' => (float) ($validated['amount'] ?? 0),
                'notes' => $validated['notes'] ?? null,
            ]);
        }

        return back()->with('status', 'Booking created successfully.');
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'confirmation_no' => ['nullable', 'string', 'max:120'],
            'service_name' => ['nullable', 'string', 'max:255'],
            'check_in_date' => ['nullable', 'date'],
            'nights' => ['nullable', 'integer', 'min:0', 'max:180'],
            'status' => ['nullable', 'string', 'max:40'],
            'voucher_status' => ['nullable', 'string', 'max:40'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $nights = array_key_exists('nights', $validated) ? (int) $validated['nights'] : (int) $booking->nights;
        $checkIn = array_key_exists('check_in_date', $validated)
            ? (! empty($validated['check_in_date']) ? Carbon::parse($validated['check_in_date']) : null)
            : $booking->check_in_date;
        $checkOut = $checkIn ? $checkIn->copy()->addDays($nights) : null;

        $booking->update([
            'confirmation_no' => array_key_exists('confirmation_no', $validated) ? $validated['confirmation_no'] : $booking->confirmation_no,
            'service_name' => ($validated['service_name'] ?? null) ?: $booking->service_name,
            'check_in_date' => $checkIn,
            'check_out_date' => $checkOut,
            'nights' => $nights,
            'status' => $validated['status'] ?? $booking->status,
            'voucher_status' => $validated['voucher_status'] ?? $booking->voucher_status,
            'amount' => array_key_exists('amount', $validated) ? (float) $validated['amount'] : $booking->amount,
            'notes' => array_key_exists('notes', $validated) ? $validated['notes'] : $booking->notes,
        ]);

        return back()->with('status', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return back()->with('status', 'Booking deleted.');
    }

    public function hotelCheckInOuts(): View
    {
        $bookings = $this->safeCollection('bookings', fn () => Booking::with(['trip', 'hotel'])
            ->where('type', 'hotel')
            ->orderBy('check_in_date')
            ->get());

        return $this->renderScreen('hotel-check-in-outs', [
            'bookings' => $bookings,
        ]);
    }

    public function operationalCalendar(Request $request): View
    {
        return $this->hotelBookings($request->merge(['view' => 'calendar']));
    }

    public function operational(): View
    {
        return $this->renderScreen('operational-bookings', [
            'bookings' => $this->safeCollection('bookings', fn () => Booking::with(['trip', 'supplier'])->whereIn('type', ['transport', 'activity', 'operational'])->latest()->get()),
            'trips' => $this->safeCollection('trips', fn () => Trip::latest()->take(50)->get(['id', 'trip_code', 'guest_name'])),
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::orderBy('name')->get(['id', 'name'])),
        ]);
    }

    public function visaBookings(): View
    {
        return $this->renderScreen('visa-bookings', [
            'bookings' => $this->safeCollection('bookings', fn () => Booking::with(['trip', 'supplier'])->where('type', 'visa')->latest()->get()),
            'trips' => $this->safeCollection('trips', fn () => Trip::latest()->take(50)->get(['id', 'trip_code', 'guest_name'])),
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::orderBy('name')->get(['id', 'name'])),
        ]);
    }

    public function show(Booking $booking): View
    {
        $booking->load(['trip', 'supplier']);

        return $this->renderScreen('bookings-show', [
            'booking' => $booking,
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::orderBy('name')->get(['id', 'name'])),
        ]);
    }

    public function screen(string $screen): View
    {
        return $this->renderScreen($screen);
    }
}
