<?php

namespace App\Http\Controllers\Crm;

use App\Models\Hotel;
use App\Models\HotelPrice;
use App\Models\TransportService;
use App\Models\TransportServicePrice;
use App\Models\TravelActivity;
use App\Models\TravelActivityPrice;
use App\Models\Visa;
use Illuminate\Contracts\View\View;

class ServiceController extends BaseCrmController
{
    public function hotels(): View
    {
        return $this->renderScreen('hotels', [
            'hotels' => $this->safeCollection('hotels', fn () => Hotel::with(['supplier', 'destination'])->orderBy('name')->get()),
        ]);
    }

    public function hotelPrices(): View
    {
        return $this->renderScreen('hotel-prices', [
            'prices' => $this->safeCollection('hotel_prices', fn () => HotelPrice::with('hotel')->latest()->get()),
        ]);
    }

    public function transport(): View
    {
        return $this->renderScreen('transport-services', [
            'services' => $this->safeCollection('transport_services', fn () => TransportService::with(['supplier', 'destination', 'cabType'])->orderBy('title')->get()),
        ]);
    }

    public function transportPrices(): View
    {
        return $this->renderScreen('transport-service-prices', [
            'prices' => $this->safeCollection('transport_service_prices', fn () => TransportServicePrice::with('transportService')->latest()->get()),
        ]);
    }

    public function activities(): View
    {
        return $this->renderScreen('travel-activities', [
            'activities' => $this->safeCollection('travel_activities', fn () => TravelActivity::with(['supplier', 'destination'])->orderBy('title')->get()),
        ]);
    }

    public function activityPrices(): View
    {
        return $this->renderScreen('travel-activity-prices', [
            'prices' => $this->safeCollection('travel_activity_prices', fn () => TravelActivityPrice::with('travelActivity')->latest()->get()),
        ]);
    }

    public function dataDrive(): View
    {
        return $this->renderScreen('data-drive');
    }

    public function visa(): View
    {
        return $this->renderScreen('visa', [
            'visas' => $this->safeCollection('visas', fn () => Visa::with('supplier')->orderBy('country')->get()),
        ]);
    }

    public function screen(string $screen): View
    {
        return $this->renderScreen($screen);
    }
}
