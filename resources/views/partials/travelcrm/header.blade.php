<div class="notify" id="desktopNotifyBanner" style="display:none;">
    <i class="banner-icon"></i>
    <div>
        <strong>Turn on desktop notifications</strong>
        <p>Get notified of new leads, conversions, messages and followups immediately, even when this tab is closed or in the background.</p>
    </div>
    <div class="buttons">
        <button type="button" id="desktopNotifyEnable" style="background:#2563eb;color:#fff;border:0;border-radius:6px;padding:6px 14px;cursor:pointer;font-weight:500;">Enable</button>
        <button type="button" id="desktopNotifyDismiss" style="background:transparent;color:inherit;border:1px solid #cbd5e1;border-radius:6px;padding:6px 14px;cursor:pointer;">Not now</button>
    </div>
</div>
<div id="desktopNotifyToast" role="status" aria-live="polite" style="display:none;position:fixed;right:20px;bottom:20px;z-index:9999;background:#0f172a;color:#fff;padding:10px 16px;border-radius:8px;font-size:13px;box-shadow:0 8px 24px rgba(15,23,42,0.2);"></div>
<script>
    (function () {
        var STORAGE_KEY = 'travelcrm_notify_dismissed';
        var banner = document.getElementById('desktopNotifyBanner');
        var enableBtn = document.getElementById('desktopNotifyEnable');
        var dismissBtn = document.getElementById('desktopNotifyDismiss');
        var toast = document.getElementById('desktopNotifyToast');

        function showToast(message) {
            if (!toast) return;
            toast.textContent = message;
            toast.style.display = 'block';
            window.setTimeout(function () { toast.style.display = 'none'; }, 3500);
        }

        function hideBanner(persist) {
            if (banner) banner.style.display = 'none';
            if (persist) {
                try { localStorage.setItem(STORAGE_KEY, '1'); } catch (e) {}
            }
        }

        if (!banner) return;

        var dismissed = false;
        try { dismissed = localStorage.getItem(STORAGE_KEY) === '1'; } catch (e) {}

        var permission = ('Notification' in window) ? Notification.permission : 'unsupported';
        if (!dismissed && permission === 'default') {
            banner.style.display = '';
        }

        if (dismissBtn) {
            dismissBtn.addEventListener('click', function () {
                hideBanner(true);
            });
        }

        if (enableBtn) {
            enableBtn.addEventListener('click', function () {
                if (!('Notification' in window)) {
                    hideBanner(true);
                    showToast('Desktop notifications are not supported in this browser.');
                    return;
                }
                Notification.requestPermission().then(function (result) {
                    hideBanner(true);
                    if (result === 'granted') {
                        showToast('Desktop notifications enabled.');
                    } else if (result === 'denied') {
                        showToast('Desktop notifications blocked in browser settings.');
                    }
                }).catch(function () {
                    hideBanner(true);
                    showToast('Unable to enable desktop notifications.');
                });
            });
        }
    })();
</script>
<nav class="appbar" aria-label="Main navigation">
    <a class="" href="{{ route('travelcrm.dashboard') }}">
        <span aria-label="Sembark dashboard" class="logo"></span>
    </a>
    <details class="" name="global-menu">
        <summary aria-label="Trips">Trips</summary>
        <div class="dropdown">
            <a class="" href="{{ url('/screens/trips.html') }}">Trips</a>
            <a class="" href="{{ url('/screens/trip-sales-reports.html') }}">Sales Reports</a>
            <a class="" href="{{ url('/screens/trip-plan-requests.html') }}">Trip Plan Requests</a>
            <a class="" href="{{ url('/screens/mail-messages.html') }}">Mail Messages</a>
        </div>
    </details>
    <details class="" name="global-menu">
        <summary aria-label="Bookings">Bookings</summary>
        <div class="dropdown">
            <a class="" href="{{ url('/screens/hotel-bookings.html') }}">Hotel Bookings</a>
            <a class="" href="{{ url('/screens/hotel-check-in-outs.html') }}">Hotel Check-In/Outs</a>
            <a class="" href="{{ url('/screens/operational-bookings-calendar.html') }}">Operational Bookings</a>
            <a class="" href="{{ url('/screens/trip-quote-bookings-diff.html') }}">Quote Bookings Diff</a>
            <a class="" href="{{ url('/screens/visa-bookings.html') }}">Visa Bookings NEW</a>
        </div>
    </details>
    <details class="" name="global-menu">
        <summary aria-label="Accounting">Accounting</summary>
        <div class="dropdown">
            <a class="" href="{{ url('/screens/payments-incoming.html') }}">Incoming Payments</a>
            <a class="" href="{{ url('/screens/payments-outgoing.html') }}">Outgoing Payments</a>
            <a class="" href="{{ url('/screens/trip-check-in-out-reports.html') }}">Trip Check In/Out Report</a>
            <a class="" href="{{ url('/screens/accounting-accounts.html') }}">Accounts</a>
            <a class="" href="{{ url('/screens/accounting-transactions.html') }}">Transactions</a>
            <a class="" href="{{ url('/screens/credit-consumption.html') }}">Credit Consumption</a>
        </div>
    </details>
    <a class="task-link" href="{{ url('/screens/all-tasks.html') }}">2</a>
    <div class="tripsearch">
        <input type="search" placeholder="Search for trips..." aria-label="Search for trips" list="quick-trips">
        <datalist id="quick-trips">
            <option value="90252">
            <option value="89649">
            <option value="89576">
            <option value="88898">
        </datalist>
        <div class="search-results">
            <a class="" href="{{ url('/screens/trips-90252.html') }}">90252 · Andaman</a>
            <a class="" href="{{ url('/screens/trips-89649.html') }}">89649 · North East</a>
            <a class="" href="{{ url('/screens/trips-89576.html') }}">89576 · Kashmir</a>
            <a class="" href="{{ url('/screens/trips-88898.html') }}">88898 · Kashmir</a>
        </div>
    </div>
    <details class="" name="global-menu">
        <summary aria-label="Services">Services</summary>
        <div class="dropdown">
            <a class="" href="{{ url('/screens/hotels.html') }}">Hotels</a>
            <a class="" href="{{ url('/screens/hotel-prices.html') }}">Hotel Prices</a>
            <a class="" href="{{ url('/screens/transport-services.html') }}">Transport</a>
            <a class="" href="{{ url('/screens/transport-service-prices.html') }}">Transport Prices</a>
            <a class="" href="{{ url('/screens/travel-activities.html') }}">Travel Activities</a>
            <a class="" href="{{ url('/screens/travel-activity-prices.html') }}">Travel Activity Prices</a>
            <a class="" href="{{ url('/screens/data-drive.html') }}">Data Drive</a>
            <a class="" href="{{ url('/screens/visa.html') }}">Visa NEW</a>
        </div>
    </details>
    <details class="" name="global-menu">
        <summary aria-label="Suppliers">Suppliers</summary>
        <div class="dropdown">
            <a class="" href="{{ url('/screens/suppliers-tour-package.html') }}">Package Suppliers</a>
            <a class="" href="{{ url('/screens/suppliers-transport.html') }}">Transport Suppliers</a>
            <a class="" href="{{ url('/screens/suppliers-activity.html') }}">Activity Suppliers</a>
            <a class="" href="{{ url('/screens/suppliers-hotel.html') }}">Hotel Suppliers</a>
            <a class="" href="{{ url('/screens/suppliers-visa.html') }}">Visa Suppliers</a>
        </div>
    </details>
    @php
        $navUnreadNotifications = 0;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('crm_notifications')) {
                $navUnreadNotifications = \App\Models\CrmNotification::unread()->count();
            }
        } catch (\Throwable) {
            $navUnreadNotifications = 0;
        }
    @endphp
    <a class="" href="{{ route('crm.notifications.index') }}" title="Notifications" style="position:relative;">
        <span class="bell-icon" aria-label="Notifications"></span>
        @if ($navUnreadNotifications > 0)
            <span data-unread-badge style="position:absolute;top:2px;right:0;min-width:16px;height:16px;padding:0 4px;border-radius:999px;background:#ef4444;color:#fff;font-size:10px;line-height:16px;text-align:center;font-weight:700;">{{ $navUnreadNotifications }}</span>
        @endif
    </a>
    <a class="release" href="{{ url('/screens/latest-release-notes.html') }}">What’s New</a>
    <a class="" href="{{ route('travelcrm.dashboard') }}">
        <span class="home-icon" aria-label="Home"></span>
    </a>
    <details class="end" name="global-menu">
        <summary aria-label="Profile">
            <span class="user-icon" aria-label="Profile"></span>
        </summary>
        <div class="dropdown">
            @auth
                <div style="padding:8px 14px;border-bottom:1px solid #e2e8f0;font-size:12px;">
                    <strong style="display:block;color:#0f172a;">{{ Auth::user()->name }}</strong>
                    <span style="color:#64748b;">{{ Auth::user()->email }}</span>
                </div>
            @endauth
            <a class="" href="{{ route('crm.settings.profile') }}">My Profile</a>
            <a class="" href="{{ url('/screens/org.html') }}">Organization</a>
            <a class="" href="{{ route('travelcrm.dashboard') }}">Dashboard</a>
            <a class="" href="{{ url('/screens/all-tasks.html') }}">All Tasks</a>
            <a class="" href="{{ route('crm.notifications.index') }}">Notifications</a>
            <a class="" href="{{ url('/screens/latest-release-notes.html') }}">What’s New</a>
            @guest
                <a class="" href="{{ route('login') }}">Login</a>
                <a class="" href="{{ route('register') }}">Register</a>
            @endguest
            @auth
                <a class="" href="{{ route('password.change') }}">Change Password</a>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" style="all:unset;display:block;width:100%;padding:8px 14px;cursor:pointer;font:inherit;color:#dc2626;text-align:left;">Logout</button>
                </form>
            @endauth
        </div>
    </details>
</nav>
