@extends('layouts.travelcrm')

@section('title', 'Trip Sources | Organization')

@push('styles')
    @include('partials.travelcrm.org-styles')
    <style>
        .ts-edit-modal {
            width: 100%;
            max-width: 680px;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.28);
        }
        .ts-edit-type-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 18px;
        }
        @media (max-width: 640px) {
            .ts-edit-type-grid {
                grid-template-columns: 1fr;
            }
        }
        .ts-edit-type-card {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 14px 16px;
            cursor: pointer;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
        }
        .ts-edit-type-card:last-child {
            border-right: 0;
        }
        .ts-edit-type-card:has(input:checked) {
            background: #eff6ff;
        }
    </style>
@endpush

@section('content')
    @php
        $sourceList = $sources ?? collect();
        $teamList = $teams ?? collect();
        $availableTeams = $teamList->isNotEmpty()
            ? $teamList->pluck('name')->all()
            : ['Sales Team', 'FIT Team', 'Sneha Team', 'B2B Operations'];
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'repository', 'activeItem' => 'trip-sources'])
        <div class="org-toolbar">
            <h2 class="org-page-title">Trip Sources</h2>
            <div class="org-toolbar-actions">
                <form method="GET" action="{{ route('crm.organization.trip-sources') }}" style="margin:0;">
                    <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                </form>
                <a href="{{ route('crm.organization.trip-sources.create') }}" class="org-btn-primary">+ New Source</a>
                <div style="position:relative;" id="tsMoreMenuWrap">
                    <button type="button" id="tsMoreMenuBtn" aria-label="More Trip Source actions" style="height:36px;width:36px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;font-size:18px;line-height:1;">⋮</button>
                    <div id="tsMoreMenuDropdown" style="display:none;position:absolute;right:0;top:42px;z-index:200;min-width:265px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;box-shadow:0 12px 30px rgba(15,23,42,0.12);padding:6px 0;">
                        <a href="{{ route('crm.organization.trip-sources.tags') }}" style="display:block;padding:9px 16px;font-size:13.5px;color:#1e293b;text-decoration:none;">Trip Source Tags</a>
                        <a href="{{ route('crm.organization.trip-sources.merge.form') }}" style="display:block;padding:9px 16px;font-size:13.5px;color:#1e293b;text-decoration:none;">Merge Duplicate Sources</a>
                        <a href="{{ route('crm.organization.trip-sources.bulk-upload.form') }}" style="display:block;padding:9px 16px;font-size:13.5px;color:#1e293b;text-decoration:none;">Trip Source Bulk Upload</a>
                        <a href="{{ route('crm.organization.trip-sources.bulk-team-assign.form') }}" style="display:flex;align-items:center;justify-content:space-between;padding:9px 16px;font-size:13.5px;color:#1e293b;text-decoration:none;">
                            <span>Trip Source Bulk Team Assign</span>
                            <span class="org-new-badge">NEW</span>
                        </a>
                        <a href="{{ route('crm.organization.trip-sources.bulk-tag-assign.form') }}" style="display:flex;align-items:center;justify-content:space-between;padding:9px 16px;font-size:13.5px;color:#1e293b;text-decoration:none;">
                            <span>Trip Source Bulk Tag Assign</span>
                            <span class="org-new-badge">NEW</span>
                        </a>
                        <a href="{{ route('crm.organization.trip-sources.export') }}" style="display:block;padding:9px 16px;font-size:13.5px;color:#1e293b;text-decoration:none;border-top:1px solid #f1f5f9;">⬇ Download as CSV/Excel</a>
                    </div>
                </div>
            </div>
        </div>

        <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
            Showing {{ $sourceList->count() }} {{ $sourceList->count() === 1 ? 'Item' : 'Items' }}
        </div>

        <div class="org-table-card">
            <table class="org-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Short</th>
                        <th>Contact</th>
                        <th>Tags</th>
                        <th>Teams</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sourceList as $source)
                        <tr>
                            <td>
                                <strong style="color:#0284c7;">{{ $source->name }}</strong>
                                <div style="font-size:11.5px;color:#64748b;margin-top:2px;">
                                    {{ $source->city ? $source->city . ' • ' : '' }}{{ $source->source_type === 'direct' ? 'Direct' : 'B2B Agent' }}
                                </div>
                            </td>
                            <td>{{ $source->short_name ?: strtoupper(substr($source->name, 0, 6)) }}</td>
                            <td>
                                @if ($source->contact_name || $source->contact_phone)
                                    <div>{{ $source->contact_name ?: '—' }}</div>
                                    <div style="font-size:11.5px;color:#64748b;">{{ $source->contact_phone ? ($source->phone_code . ' ' . $source->contact_phone) : '' }}</div>
                                @else
                                    <span style="color:#94a3b8;">—</span>
                                @endif
                            </td>
                            <td>
                                @if (!empty($source->tags))
                                    @foreach ($source->tags as $t)
                                        <span style="display:inline-block;padding:2px 7px;border-radius:4px;border:1px solid #cbd5e1;background:#f8fafc;font-size:11.5px;margin-right:3px;">{{ $t }}</span>
                                    @endforeach
                                @else
                                    <span style="color:#94a3b8;">—</span>
                                @endif
                            </td>
                            <td>{{ !empty($source->teams) ? implode(', ', $source->teams) : '—' }}</td>
                            <td style="text-align:right;white-space:nowrap;">
                                <button
                                    type="button"
                                    class="js-edit-source"
                                    data-update-url="{{ route('crm.organization.trip-sources.update', $source) }}"
                                    data-name="{{ $source->name }}"
                                    data-short="{{ $source->short_name }}"
                                    data-type="{{ $source->source_type ?: 'b2b' }}"
                                    data-teams='@json($source->teams ?? [])'
                                    style="background:transparent;border:1px solid #cbd5e1;border-radius:5px;padding:3px 10px;font-size:12px;cursor:pointer;margin-right:6px;"
                                >Edit</button>
                                <form method="POST" action="{{ route('crm.organization.trip-sources.destroy', $source) }}" style="display:inline;margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background:transparent;border:0;color:#dc2626;font-size:12.5px;cursor:pointer;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:28px;text-align:center;color:#64748b;">
                                No trip sources added yet. Click <strong>+ New Source</strong> to add one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Edit Trip Source Modal --}}
        <div id="editTripSourceModal" class="org-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="editSourceModalTitle">
            <div class="ts-edit-modal">
                <div style="display:flex;justify-content:space-between;align-items:center;padding:16px 22px;border-bottom:1px solid #e2e8f0;">
                    <h3 id="editSourceModalTitle" style="margin:0;font-size:16px;font-weight:700;">Edit Source Details</h3>
                    <button type="button" onclick="document.getElementById('editTripSourceModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;font-size:16px;">×</button>
                </div>
                <form method="POST" id="editTripSourceForm" style="padding:20px 22px;">
                    @csrf
                    @method('PUT')

                    <div class="ts-edit-type-grid">
                        <label class="ts-edit-type-card">
                            <input type="radio" name="source_type" value="b2b" id="editTypeB2b" style="margin-top:3px;">
                            <div>
                                <div style="font-size:13px;font-weight:700;">B2B Agent / Online Marketplace</div>
                                <div style="font-size:11.5px;color:#475569;margin-top:3px;">Ex: ABC Holidays, Travel Triangle, Thrillophilia etc.</div>
                            </div>
                        </label>
                        <label class="ts-edit-type-card">
                            <input type="radio" name="source_type" value="direct" id="editTypeDirect" style="margin-top:3px;">
                            <div>
                                <div style="font-size:13px;font-weight:700;">Direct / Website / Referrals / Ads / Lead Sellers</div>
                                <div style="font-size:11.5px;color:#475569;margin-top:3px;">Ex: Direct Call / WhatsApp / Email, Website, Referrals etc.</div>
                            </div>
                        </label>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px;">
                        <div>
                            <label for="editSourceName" style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Full Name</label>
                            <input id="editSourceName" name="name" type="text" required style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                        <div>
                            <label for="editSourceShort" style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Short Name</label>
                            <input id="editSourceShort" name="short_name" type="text" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                    </div>

                    <div style="margin-bottom:18px;">
                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:6px;">Teams <span style="font-weight:400;color:#64748b;">(optional)</span></label>
                        <div style="display:flex;flex-wrap:wrap;gap:8px;" id="editSourceTeamsBox">
                            @foreach ($availableTeams as $teamName)
                                <label style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:6px;background:#f1f5f9;border:1px solid #e2e8f0;font-size:12.5px;cursor:pointer;">
                                    <input type="checkbox" name="teams[]" value="{{ $teamName }}" class="js-edit-team-checkbox">
                                    <span>{{ $teamName }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;align-items:center;">
                        <button type="submit" class="org-btn-primary">Save Details</button>
                        <button type="button" onclick="document.getElementById('editTripSourceModal').style.display='none'" style="background:transparent;border:0;color:#475569;font-size:13px;cursor:pointer;">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    @endcomponent
@endsection

@push('scripts')
    <script>
        (function () {
            var moreBtn = document.getElementById('tsMoreMenuBtn');
            var moreMenu = document.getElementById('tsMoreMenuDropdown');
            if (moreBtn && moreMenu) {
                moreBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    moreMenu.style.display = moreMenu.style.display === 'block' ? 'none' : 'block';
                });
                document.addEventListener('click', function () {
                    moreMenu.style.display = 'none';
                });
            }

            var modal = document.getElementById('editTripSourceModal');
            var form = document.getElementById('editTripSourceForm');
            var title = document.getElementById('editSourceModalTitle');
            var nameInput = document.getElementById('editSourceName');
            var shortInput = document.getElementById('editSourceShort');
            var b2bRadio = document.getElementById('editTypeB2b');
            var directRadio = document.getElementById('editTypeDirect');

            document.querySelectorAll('.js-edit-source').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var name = btn.getAttribute('data-name') || '';
                    var shortName = btn.getAttribute('data-short') || '';
                    var type = btn.getAttribute('data-type') || 'b2b';
                    var teams = [];
                    try { teams = JSON.parse(btn.getAttribute('data-teams') || '[]'); } catch (e) {}

                    form.action = btn.getAttribute('data-update-url');
                    title.textContent = 'Edit "' + name + '"\'s Details';
                    nameInput.value = name;
                    shortInput.value = shortName;
                    b2bRadio.checked = (type !== 'direct');
                    directRadio.checked = (type === 'direct');

                    document.querySelectorAll('.js-edit-team-checkbox').forEach(function (cb) {
                        cb.checked = teams.indexOf(cb.value) !== -1;
                    });

                    modal.style.display = 'flex';
                });
            });
        })();
    </script>
@endpush
