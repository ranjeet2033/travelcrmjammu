@php $active = $active ?? 'hotels'; @endphp
<aside class="srv-sidebar">
  <div class="srv-sidebar-title">Services</div>
  <a href="{{ route('crm.services.hotels') }}" class="srv-tab {{ $active === 'hotels' ? 'active' : '' }}">Hotels</a>
  <a href="{{ route('crm.services.hotel-prices') }}" class="srv-tab {{ $active === 'hotel-prices' ? 'active' : '' }}">Hotel Prices</a>
  <a href="{{ route('crm.services.transport') }}" class="srv-tab {{ $active === 'transport' ? 'active' : '' }}">Transport</a>
  <a href="{{ route('crm.services.transport-prices') }}" class="srv-tab {{ $active === 'transport-prices' ? 'active' : '' }}">Transport Prices</a>
  <a href="{{ route('crm.services.activities') }}" class="srv-tab {{ $active === 'activities' ? 'active' : '' }}">Activities</a>
  <a href="{{ route('crm.services.activity-prices') }}" class="srv-tab {{ $active === 'activity-prices' ? 'active' : '' }}">Activity Prices</a>
  <a href="{{ route('crm.services.data-drive') }}" class="srv-tab {{ $active === 'data-drive' ? 'active' : '' }}">Data Drive</a>
  <a href="{{ route('crm.services.visa') }}" class="srv-tab {{ $active === 'visa' ? 'active' : '' }}">Visa</a>
</aside>
