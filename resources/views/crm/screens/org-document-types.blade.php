@extends('layouts.travelcrm')

@section('title', 'Document Types | Organization')

@push('styles')
    @include('partials.travelcrm.org-styles')
    <style>
        .doc-tabs {
            display: flex;
            gap: 24px;
            border-bottom: 1px solid #e2e8f0;
            margin: 12px 0 20px;
            padding: 0;
            list-style: none;
        }
        .doc-tab {
            display: inline-block;
            padding: 10px 2px;
            font-size: 13.5px;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
        }
        .doc-tab.is-active {
            color: #1d4ed8;
            font-weight: 600;
            border-bottom-color: #2563eb;
        }
        .doc-dest-pill {
            display: inline-block;
            padding: 2px 9px;
            border-radius: 5px;
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 500;
            margin: 2px 4px 2px 0;
        }
    </style>
@endpush

@section('content')
    @php
        $tab = $activeTab ?? 'types';
        $typesList = $documentTypes ?? collect();
        $allDocs = $allDocumentTypes ?? $typesList;
        $groupsList = $documentGroups ?? collect();
        $docOptions = $allDocs->isNotEmpty()
            ? $allDocs->pluck('name')->all()
            : ['MDAC card', 'Govt. ID', 'Health Certificate', 'Voter ID', 'Driving License', 'PAN', 'Aadhaar', 'Visa', 'Passport'];
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'repository', 'activeItem' => 'document-types'])
        <h2 class="org-page-title">Document Types</h2>

        <ul class="doc-tabs" role="tablist">
            <li>
                <a class="doc-tab {{ $tab === 'types' ? 'is-active' : '' }}" href="{{ route('crm.organization.document-types', ['tab' => 'types']) }}">Document Types</a>
            </li>
            <li>
                <a class="doc-tab {{ $tab === 'groups' ? 'is-active' : '' }}" href="{{ route('crm.organization.document-types', ['tab' => 'groups']) }}">Document Groups</a>
            </li>
        </ul>

        @if ($tab === 'groups')
            <div class="org-toolbar">
                <h3 style="margin:0;font-size:17px;font-weight:700;color:#0f172a;">Document Groups</h3>
                <div class="org-toolbar-actions">
                    <form method="GET" action="{{ route('crm.organization.document-types') }}" style="margin:0;">
                        <input type="hidden" name="tab" value="groups">
                        <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                    </form>
                    <button type="button" onclick="document.getElementById('createDocGroupModal').style.display='flex'" style="height:36px;padding:0 16px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#1d4ed8;font-size:13px;font-weight:600;cursor:pointer;">
                        + Add Document Group
                    </button>
                </div>
            </div>

            <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
                Showing {{ $groupsList->count() }} {{ $groupsList->count() === 1 ? 'Item' : 'Items' }}
            </div>

            <div class="org-table-card">
                <table class="org-table">
                    <thead>
                        <tr>
                            <th>Group Name</th>
                            <th>Documents</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($groupsList as $group)
                            <tr>
                                <td><strong>{{ $group->title }}</strong></td>
                                <td>{{ $group->description ?: implode(', ', $group->meta['documents'] ?? []) }}</td>
                                <td style="text-align:right;">
                                    <form method="POST" action="{{ route('crm.organization.items.destroy', $group) }}" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:transparent;border:0;color:#dc2626;font-size:12.5px;cursor:pointer;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="padding:28px;text-align:center;color:#64748b;">
                                    No document groups added yet. Click <strong>+ Add Document Group</strong> to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="org-toolbar">
                <h3 style="margin:0;font-size:17px;font-weight:700;color:#0f172a;">Document Types</h3>
                <div class="org-toolbar-actions">
                    <form method="GET" action="{{ route('crm.organization.document-types') }}" style="margin:0;">
                        <input type="hidden" name="tab" value="types">
                        <input type="search" name="q" value="{{ $search ?? '' }}" placeholder="Search..." class="org-search-input">
                    </form>
                    <a href="{{ route('crm.organization.document-types.create') }}" style="display:inline-flex;align-items:center;gap:8px;height:36px;padding:0 14px;border:1px solid #bfdbfe;border-radius:6px;background:#fff;color:#2563eb;font-size:13px;font-weight:600;text-decoration:none;">
                        <span>Add Document Type</span>
                        <span class="org-new-badge">NEW</span>
                    </a>
                </div>
            </div>

            <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">
                Showing {{ $typesList->count() }} {{ $typesList->count() === 1 ? 'Item' : 'Items' }}
            </div>

            <div class="org-table-card">
                <table class="org-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Destinations</th>
                            <th style="text-align:right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($typesList as $doc)
                            <tr>
                                <td><strong>🪪 {{ $doc->name }}</strong></td>
                                <td>
                                    @if (!empty($doc->destinations))
                                        @foreach ($doc->destinations as $destName)
                                            <span class="doc-dest-pill">{{ $destName }}</span>
                                        @endforeach
                                    @else
                                        <span style="color:#94a3b8;">-</span>
                                    @endif
                                </td>
                                <td style="text-align:right;">
                                    <form method="POST" action="{{ route('crm.organization.document-types.destroy', $doc) }}" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:transparent;border:0;color:#dc2626;font-size:12.5px;cursor:pointer;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="padding:28px;text-align:center;color:#64748b;">
                                    No document types added yet. Click <strong>Add Document Type</strong> to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

        {{-- Create Document Group Modal --}}
        <div id="createDocGroupModal" class="org-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="createDocGroupTitle">
            <div class="org-modal" style="max-width:680px;padding:0;overflow:hidden;">
                <div style="display:flex;justify-content:space-between;align-items:center;padding:16px 22px;border-bottom:1px solid #e2e8f0;">
                    <h3 id="createDocGroupTitle" style="margin:0;font-size:16px;font-weight:700;">Create Document Group</h3>
                    <button type="button" onclick="document.getElementById('createDocGroupModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;font-size:16px;">×</button>
                </div>
                <form method="POST" action="{{ route('crm.organization.document-groups.store') }}" style="padding:20px 22px;">
                    @csrf

                    <div style="border:1px solid #e2e8f0;border-radius:8px;padding:14px;margin-bottom:16px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:10px;flex-wrap:wrap;">
                            <span style="padding:3px 10px;border-radius:6px;background:#eff6ff;color:#1d4ed8;font-size:12.5px;font-weight:600;">List of Documents</span>
                            <input type="search" id="docGroupSearchInput" placeholder="Search....." style="height:34px;width:220px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                        </div>
                        <div style="max-height:210px;overflow-y:auto;" id="docGroupOptionsList">
                            @foreach ($docOptions as $docName)
                                <label class="doc-group-option" data-doc-name="{{ strtolower($docName) }}" style="display:flex;align-items:center;gap:8px;padding:5px 4px;font-size:13px;cursor:pointer;">
                                    <input type="checkbox" name="documents[]" value="{{ $docName }}" class="js-doc-group-cb">
                                    <span>{{ $docName }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div style="border:1px solid #e2e8f0;border-radius:8px;padding:14px;margin-bottom:16px;">
                        <span style="display:inline-block;padding:3px 10px;border-radius:6px;background:#eff6ff;color:#1d4ed8;font-size:12.5px;font-weight:600;margin-bottom:10px;">
                            Selected Documents (<span id="selectedDocsCount">0</span>)
                        </span>
                        <div id="selectedDocsPreview" style="text-align:center;color:#64748b;font-size:13px;padding:10px;">
                            No Selected Documents
                        </div>
                    </div>

                    <div style="margin-bottom:18px;">
                        <label for="doc_group_title" style="display:block;font-size:12.5px;font-weight:600;margin-bottom:5px;">Group Name</label>
                        <input id="doc_group_title" name="title" type="text" required placeholder="e.g. Japan" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                    </div>

                    <div style="display:flex;gap:12px;align-items:center;">
                        <button type="submit" class="org-btn-primary">Save Details</button>
                        <button type="button" onclick="document.getElementById('createDocGroupModal').style.display='none'" style="background:transparent;border:0;color:#475569;font-size:13px;cursor:pointer;">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    @endcomponent
@endsection

@push('scripts')
    <script>
        (function () {
            var search = document.getElementById('docGroupSearchInput');
            var options = document.querySelectorAll('.doc-group-option');
            var checkboxes = document.querySelectorAll('.js-doc-group-cb');
            var countEl = document.getElementById('selectedDocsCount');
            var previewEl = document.getElementById('selectedDocsPreview');

            if (search) {
                search.addEventListener('input', function () {
                    var q = search.value.trim().toLowerCase();
                    options.forEach(function (opt) {
                        var name = opt.getAttribute('data-doc-name') || '';
                        opt.style.display = (!q || name.indexOf(q) !== -1) ? 'flex' : 'none';
                    });
                });
            }

            function refreshSelected() {
                var selected = [];
                checkboxes.forEach(function (cb) {
                    if (cb.checked) selected.push(cb.value);
                });
                if (countEl) countEl.textContent = String(selected.length);
                if (previewEl) {
                    if (selected.length === 0) {
                        previewEl.style.textAlign = 'center';
                        previewEl.textContent = 'No Selected Documents';
                    } else {
                        previewEl.style.textAlign = 'left';
                        previewEl.innerHTML = selected.map(function (name) {
                            return '<span class="doc-dest-pill">' + name + '</span>';
                        }).join('');
                    }
                }
            }

            checkboxes.forEach(function (cb) {
                cb.addEventListener('change', refreshSelected);
            });
        })();
    </script>
@endpush
