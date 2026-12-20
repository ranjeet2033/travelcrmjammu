@extends('layouts.travelcrm')

@section('title', 'Trip Destinations | Organization')

@push('styles')
    @include('partials.travelcrm.org-styles')
    <style>
        .dest-menu-wrap {
            position: relative;
            display: inline-block;
        }
        .dest-menu-btn {
            background: transparent;
            border: 0;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            color: #475569;
        }
        .dest-menu-btn:hover {
            background: #f1f5f9;
        }
        .dest-menu-pop {
            display: none;
            position: absolute;
            right: 0;
            top: 30px;
            min-width: 145px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
            z-index: 30;
            padding: 5px;
        }
        .dest-menu-pop.open {
            display: block;
        }
        .dest-menu-item {
            display: block;
            width: 100%;
            text-align: left;
            padding: 6px 10px;
            border: 0;
            background: transparent;
            border-radius: 6px;
            font-size: 12.5px;
            text-decoration: none;
            cursor: pointer;
            color: #0f172a;
        }
        .dest-menu-item:hover {
            background: #f8fafc;
        }
    </style>
@endpush

@section('content')
    @php
        $destItems = $destinations ?? collect();
        $currencyCodes = $currencies ?? ['INR', 'USD', 'EUR', 'AED', 'GBP', 'SGD', 'THB'];
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'repository', 'activeItem' => 'destinations'])
        <div class="org-toolbar">
            <h2 class="org-page-title">Destinations</h2>
            <div class="org-toolbar-actions">
                <form method="GET" action="{{ route('crm.organization.destinations') }}" style="margin:0;">
                    <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                </form>
                <a href="{{ route('crm.organization.destinations.create') }}" class="org-btn-primary">New Destination</a>
            </div>
        </div>

        <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
            Showing {{ $destItems->count() }} {{ $destItems->count() === 1 ? 'Item' : 'Items' }}
        </div>

        <div class="org-table-card">
            <table class="org-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Short</th>
                        <th>Currency</th>
                        <th>Created By</th>
                        <th style="text-align:right;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($destItems as $dest)
                        @php
                            $dMeta = is_array($dest->meta ?? null) ? $dest->meta : [];
                            $thumbPath = $dMeta['branding_image']['path'] ?? null;
                        @endphp
                        <tr>
                            <td>
                                @if ($thumbPath)
                                    <img src="{{ asset($thumbPath) }}" alt="{{ $dest->name }}" style="width:36px;height:44px;object-fit:cover;border-radius:6px;border:1px solid #e2e8f0;">
                                @else
                                    <span style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:44px;border-radius:6px;background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff;font-size:11px;font-weight:700;">
                                        {{ strtoupper(substr($dest->name, 0, 3)) }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('crm.organization.destinations.show', $dest) }}" style="color:#0284c7;font-weight:600;text-decoration:none;">
                                    {{ $dest->name }}
                                </a>
                            </td>
                            <td>{{ $dest->short_name ?: strtoupper(substr($dest->name, 0, 6)) }}</td>
                            <td>{{ $dest->currency ?: 'INR' }}</td>
                            <td>{{ $dest->created_by ?: 'Company Admin' }}</td>
                            <td style="text-align:right;">
                                <div class="dest-menu-wrap">
                                    <button type="button" class="dest-menu-btn" onclick="toggleDestMenu(this)">&#8942;</button>
                                    <div class="dest-menu-pop">
                                        <a href="{{ route('crm.organization.destinations.show', $dest) }}" class="dest-menu-item">View Details</a>
                                        <button
                                            type="button"
                                            class="dest-menu-item"
                                            onclick="openEditDestModal({{ $dest->id }}, @js($dest->name), @js($dest->short_name ?: strtoupper(substr($dest->name, 0, 6))), @js($dest->description ?? ''), @js($dest->currency ?: 'INR'), {{ (int) ($dest->child_age_min ?? 6) }}, {{ (int) ($dest->child_age_max ?? 18) }}, @js($dest->checkin_time ?: '12:00 PM'), @js($dest->checkout_time ?: '11:00 AM'))"
                                        >Edit Details</button>
                                        <form method="POST" action="{{ route('crm.organization.destinations.destroy', $dest) }}" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dest-menu-item" style="color:#dc2626;">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:28px;text-align:center;color:#64748b;">
                                No destinations added yet. Click <strong>New Destination</strong> to add one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Edit Destination Details Modal --}}
        <div id="editDestinationModal" class="org-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="editDestTitle">
            <div class="org-modal" style="max-width:740px;max-height:90vh;overflow-y:auto;">
                <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:12px;margin-bottom:16px;border-bottom:1px solid #e2e8f0;">
                    <h3 id="editDestTitle" style="margin:0;font-size:17px;font-weight:700;">Edit Destination Details</h3>
                    <button type="button" onclick="document.getElementById('editDestinationModal').style.display='none'" style="border:0;background:transparent;font-size:18px;cursor:pointer;color:#64748b;">&times;</button>
                </div>
                <form id="editDestForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div style="display:grid;grid-template-columns:1fr 180px;gap:16px;margin-bottom:14px;">
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Destination Name</label>
                            <input id="edName" name="name" type="text" required style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Short Name</label>
                            <input id="edShort" name="short_name" type="text" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                            <div style="font-size:11px;color:#64748b;margin-top:4px;">Used for displaying this destination across app</div>
                        </div>
                    </div>

                    <div style="margin-bottom:14px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Description</label>
                        <textarea id="edDesc" name="description" rows="2" placeholder="e.g. It includes Region X, and Region Y regions." style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;"></textarea>
                        <div style="font-size:11px;color:#64748b;margin-top:4px;">You can mention included regions and other useful info in this field</div>
                    </div>

                    <div style="display:grid;grid-template-columns:220px minmax(0,1fr);gap:20px;margin-bottom:14px;">
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Currency</label>
                            <select id="edCurrency" name="currency" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;background:#fff;">
                                @foreach ($currencyCodes as $code)
                                    <option value="{{ $code }}">{{ $code }}</option>
                                @endforeach
                            </select>
                            <div style="font-size:11px;color:#64748b;margin-top:4px;">Operations currency on this destination</div>
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Children Age range for Hotel Charges on Child No Bed / Child Extra Bed/Mattress</label>
                            <div style="display:flex;gap:10px;max-width:220px;margin-bottom:8px;">
                                <input id="edAgeMin" name="child_age_min" type="number" min="0" max="25" value="6" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                                <input id="edAgeMax" name="child_age_max" type="number" min="0" max="25" value="18" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                            </div>
                            <ul style="margin:0;padding-left:16px;font-size:11.5px;color:#64748b;line-height:1.5;">
                                <li>Below this range, children are counted as <strong>complementary kids.</strong></li>
                                <li>Above this range, children are counted as <strong>Adults.</strong></li>
                                <li>Between this range, charges for <strong>no extra beds, extra beds or meal</strong> will be applicable</li>
                            </ul>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:220px 220px;gap:20px;margin-bottom:20px;">
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Default Check-in Time</label>
                            <input id="edCheckin" name="checkin_time" type="text" value="12:00 PM" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Default Check-out Time</label>
                            <input id="edCheckout" name="checkout_time" type="text" value="11:00 AM" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;align-items:center;">
                        <button type="submit" class="org-btn-primary">&#10003; Save</button>
                        <button type="button" onclick="document.getElementById('editDestinationModal').style.display='none'" style="height:36px;padding:0 14px;border:0;background:transparent;color:#475569;font-size:13px;cursor:pointer;">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    @endcomponent

    <script>
        function toggleDestMenu(btn) {
            const pop = btn.nextElementSibling;
            document.querySelectorAll('.dest-menu-pop').forEach(function (p) {
                if (p !== pop) p.classList.remove('open');
            });
            pop.classList.toggle('open');
        }

        function openEditDestModal(id, name, shortName, desc, currency, ageMin, ageMax, checkin, checkout) {
            document.querySelectorAll('.dest-menu-pop').forEach(function (p) { p.classList.remove('open'); });
            document.getElementById('editDestForm').action = @js(route('crm.organization.destinations.update', '__id__')).replace('__id__', id);
            document.getElementById('edName').value = name || '';
            document.getElementById('edShort').value = shortName || '';
            document.getElementById('edDesc').value = desc || '';
            document.getElementById('edCurrency').value = currency || 'INR';
            document.getElementById('edAgeMin').value = ageMin ?? 6;
            document.getElementById('edAgeMax').value = ageMax ?? 18;
            document.getElementById('edCheckin').value = checkin || '12:00 PM';
            document.getElementById('edCheckout').value = checkout || '11:00 AM';
            document.getElementById('editDestinationModal').style.display = 'flex';
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.dest-menu-wrap')) {
                document.querySelectorAll('.dest-menu-pop').forEach(function (p) { p.classList.remove('open'); });
            }
        });
    </script>
@endsection
