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
        <span aria-label="JustGroup dashboard" class="jg-brand-inline" style="display:inline-flex;align-items:center;gap:8px;color:#fff;font-weight:700;font-size:15px;letter-spacing:.01em;">
            <svg width="24" height="24" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                <rect width="32" height="32" rx="8" fill="#2563EB"/>
                <path d="M18 8v10.5a4.5 4.5 0 0 1-9 0h3a1.5 1.5 0 0 0 3 0V8h3Zm6 8.5c0 4.14-3.36 7.5-7.5 7.5H15v-3h1.5a4.5 4.5 0 0 0 4.5-4.5V14h3v2.5Z" fill="#fff"/>
            </svg>
            <span class="jg-brand-text">JustGroup</span>
        </span>
    </a>
    <details class="" name="global-menu">
        <summary aria-label="Trips">Trips</summary>
        <div class="dropdown">
            <a class="" href="{{ route('crm.trips.index') }}">Trips</a>
            <a class="" href="{{ route('crm.trips.quotes') }}">Packages &amp; Quotes</a>
            <a class="" href="{{ route('crm.trips.quotes.builder') }}">Create Package / Itinerary</a>
            <a class="" href="{{ route('crm.trips.sales-reports') }}">Sales Reports</a>
            <a class="" href="{{ route('crm.trips.plan-requests') }}">Trip Plan Requests</a>
            <a class="" href="{{ route('crm.trips.mail-messages') }}">Mail Messages</a>
        </div>
    </details>
    <details class="" name="global-menu">
        <summary aria-label="Bookings">
            <span class="desk-lbl">Bookings</span>
            <span class="mob-ico" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            </span>
        </summary>
        <div class="dropdown">
            <a class="" href="{{ route('crm.bookings.hotels') }}">Hotel Bookings</a>
            <a class="" href="{{ route('crm.bookings.check-in-outs') }}">Hotel Check-In/Outs</a>
            <a class="" href="{{ route('crm.bookings.operational-calendar') }}">Operational Bookings</a>
            <a class="" href="{{ route('crm.trips.quote-bookings-diff') }}">Quote Bookings Diff</a>
            <a class="" href="{{ route('crm.bookings.visa') }}">Visa Bookings NEW</a>
        </div>
    </details>
    <details class="" name="global-menu">
        <summary aria-label="Accounting">
            <span class="desk-lbl">Accounting</span>
            <span class="mob-ico" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/></svg>
            </span>
        </summary>
        <div class="dropdown">
            <a class="" href="{{ route('crm.accounting.incoming-payments') }}">Incoming Payments</a>
            <a class="" href="{{ route('crm.accounting.outgoing-payments') }}">Outgoing Payments</a>
            <a class="" href="{{ route('crm.trips.check-in-out-reports') }}">Trip Check In/Out Report</a>
            <a class="" href="{{ route('crm.accounting.accounts') }}">Accounts</a>
            <a class="" href="{{ route('crm.accounting.transactions') }}">Transactions</a>
            <a class="" href="{{ route('crm.accounting.credit-consumption') }}">Credit Consumption</a>
        </div>
    </details>
    <a class="task-link" href="{{ route('crm.tasks.index') }}">2</a>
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
        <summary aria-label="Services">
            <span class="desk-lbl">Services</span>
            <span class="mob-ico" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.77 1.02 1.51 1H21a2 2 0 0 1 0 4h-.09c-.74-.02-1.25.4-1.51 1Z"/></svg>
            </span>
        </summary>
        <div class="dropdown">
            <a class="" href="{{ route('crm.services.hotels') }}">Hotels</a>
            <a class="" href="{{ route('crm.services.hotel-prices') }}">Hotel Prices</a>
            <a class="" href="{{ route('crm.services.transport') }}">Transport</a>
            <a class="" href="{{ route('crm.services.transport-prices') }}">Transport Prices</a>
            <a class="" href="{{ route('crm.services.activities') }}">Travel Activities</a>
            <a class="" href="{{ route('crm.services.activity-prices') }}">Travel Activity Prices</a>
            <a class="" href="{{ route('crm.services.data-drive') }}">Data Drive</a>
            <a class="" href="{{ route('crm.services.visa') }}">Visa NEW</a>
        </div>
    </details>
    <details class="" name="global-menu">
        <summary aria-label="Suppliers">
            <span class="desk-lbl">Suppliers</span>
            <span class="mob-ico" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
        </summary>
        <div class="dropdown">
            <a class="" href="{{ route('crm.suppliers.tour-package') }}">Package Suppliers</a>
            <a class="" href="{{ route('crm.suppliers.transport') }}">Transport Suppliers</a>
            <a class="" href="{{ route('crm.suppliers.activity') }}">Activity Suppliers</a>
            <a class="" href="{{ route('crm.suppliers.hotel') }}">Hotel Suppliers</a>
            <a class="" href="{{ route('crm.suppliers.visa') }}">Visa Suppliers</a>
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
    <a class="release nav-hide-mob" href="{{ url('/screens/latest-release-notes.html') }}">What’s New</a>
    <a class="nav-hide-mob" href="{{ route('travelcrm.dashboard') }}">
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
            <a class="" href="{{ route('crm.organization.index') }}">Organization</a>
            <a class="" href="{{ route('travelcrm.dashboard') }}">Dashboard</a>
            <a class="" href="{{ route('crm.tasks.index') }}">All Tasks</a>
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
