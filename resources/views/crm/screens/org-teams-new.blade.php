@extends('layouts.travelcrm')

@section('title', 'New Team | Teams')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .tm-page {
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        .tm-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 28px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .tm-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .tm-crumb {
            font-size: 13px;
            color: #64748b;
            border-left: 1px solid #e2e8f0;
            padding-left: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .tm-crumb a {
            color: #64748b;
            text-decoration: none;
        }
        .tm-crumb a:hover {
            color: #2563eb;
        }
        .tm-container {
            max-width: 820px;
            margin: 28px auto 40px;
            padding: 0 16px;
        }
        .tm-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }
        .tm-section {
            display: grid;
            grid-template-columns: 230px minmax(0, 1fr);
            gap: 24px;
            padding: 26px 28px;
            border-bottom: 1px solid #e2e8f0;
        }
        @media (max-width: 720px) {
            .tm-section {
                grid-template-columns: 1fr;
            }
        }
        .tm-section-title {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 6px;
        }
        .tm-section-desc {
            font-size: 12.5px;
            line-height: 1.5;
            color: #64748b;
            margin: 0;
        }
        .tm-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 6px;
        }
        .tm-label span {
            font-weight: 400;
            color: #64748b;
        }
        .tm-input {
            width: 100%;
            height: 38px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 13px;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            box-sizing: border-box;
        }
        .tm-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .tm-multiselect {
            position: relative;
        }
        .tm-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 8px;
        }
        .tm-pills:empty {
            display: none;
        }
        .tm-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 9px;
            border-radius: 999px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 500;
        }
        .tm-pill button {
            border: 0;
            background: none;
            color: #1d4ed8;
            cursor: pointer;
            font-size: 13px;
            line-height: 1;
            padding: 0;
        }
        .tm-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            max-height: 210px;
            overflow-y: auto;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
            z-index: 40;
            padding: 4px 0;
        }
        .tm-dropdown.open {
            display: block;
        }
        .tm-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 12px;
            font-size: 13px;
            color: #0f172a;
            cursor: pointer;
        }
        .tm-option:hover {
            background: #f8fafc;
        }
        .tm-option-left {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }
        .tm-option-sub {
            font-size: 11.5px;
            color: #64748b;
            white-space: nowrap;
        }
        .tm-empty-opt {
            padding: 10px 12px;
            font-size: 12.5px;
            color: #94a3b8;
        }
        .tm-actions {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px 28px;
            background: #ffffff;
            border-radius: 0 0 8px 8px;
        }
        .tm-btn-save {
            height: 38px;
            padding: 0 18px;
            border: 0;
            border-radius: 6px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .tm-btn-save:hover {
            background: #1d4ed8;
        }
        .tm-btn-cancel {
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
        }
        .tm-btn-cancel:hover {
            color: #0f172a;
        }
        .tm-error {
            margin: 0 0 14px;
            padding: 10px 14px;
            border-radius: 6px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-size: 13px;
        }
    </style>
@endpush

@section('content')
    <div class="tm-page">
        <div class="tm-topbar">
            <a href="{{ route('crm.organization.teams') }}" class="tm-back">
                <span aria-hidden="true">&larr;</span>
                <span>New Team</span>
            </a>
            <div class="tm-crumb">
                <a href="{{ route('crm.organization.teams') }}">Teams</a>
                <span>&rsaquo;</span>
                <span>New</span>
            </div>
        </div>

        <div class="tm-container">
            @if($errors->any())
                <div class="tm-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('crm.organization.teams.store') }}" class="tm-card">
                @csrf

                <div class="tm-section">
                    <div>
                        <h2 class="tm-section-title">Basic Details</h2>
                        <p class="tm-section-desc">Please provide the name of the team</p>
                    </div>
                    <div>
                        <label for="team_name" class="tm-label">Name</label>
                        <input
                            id="team_name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="e.g. North Sales Wing"
                            required
                            class="tm-input"
                        >
                    </div>
                </div>

                <div class="tm-section">
                    <div>
                        <h2 class="tm-section-title">Team Members</h2>
                        <p class="tm-section-desc">Please select the members of this team.</p>
                    </div>
                    <div>
                        <div class="tm-multiselect" data-multiselect="members">
                            <div class="tm-pills" data-pills></div>
                            <input type="text" class="tm-input" placeholder="Type to search..." autocomplete="off" data-search>
                            <div class="tm-dropdown" data-dropdown>
                                @forelse(($users ?? collect()) as $member)
                                    @php $checked = in_array((string) $member->id, array_map('strval', old('members', []))); @endphp
                                    <label class="tm-option" data-label="{{ strtolower($member->name . ' ' . $member->email) }}">
                                        <span class="tm-option-left">
                                            <input type="checkbox" name="members[]" value="{{ $member->id }}" data-text="{{ $member->name }}" @checked($checked)>
                                            <span>{{ $member->name }}</span>
                                        </span>
                                        <span class="tm-option-sub">{{ $member->email }}</span>
                                    </label>
                                @empty
                                    <div class="tm-empty-opt">No users available.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tm-section">
                    <div>
                        <h2 class="tm-section-title">Team Managers</h2>
                        <p class="tm-section-desc">Please select the team managers</p>
                    </div>
                    <div>
                        <label class="tm-label">Managers <span>(optional)</span></label>
                        <div class="tm-multiselect" data-multiselect="managers">
                            <div class="tm-pills" data-pills></div>
                            <input type="text" class="tm-input" placeholder="Type to search..." autocomplete="off" data-search>
                            <div class="tm-dropdown" data-dropdown>
                                @forelse(($users ?? collect()) as $manager)
                                    @php $checked = in_array((string) $manager->id, array_map('strval', old('managers', []))); @endphp
                                    <label class="tm-option" data-label="{{ strtolower($manager->name . ' ' . $manager->email) }}">
                                        <span class="tm-option-left">
                                            <input type="checkbox" name="managers[]" value="{{ $manager->id }}" data-text="{{ $manager->name }}" @checked($checked)>
                                            <span>{{ $manager->name }}</span>
                                        </span>
                                        <span class="tm-option-sub">{{ $manager->role ?? 'Member' }}</span>
                                    </label>
                                @empty
                                    <div class="tm-empty-opt">No users available.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tm-section">
                    <div>
                        <h2 class="tm-section-title">Trip Destinations</h2>
                        <p class="tm-section-desc">The team members will have access to only selected destinations.</p>
                    </div>
                    <div>
                        <label class="tm-label">Select Destinations <span>(optional)</span></label>
                        <div class="tm-multiselect" data-multiselect="destinations">
                            <div class="tm-pills" data-pills></div>
                            <input type="text" class="tm-input" placeholder="Type to search..." autocomplete="off" data-search>
                            <div class="tm-dropdown" data-dropdown>
                                @forelse(($destinations ?? collect()) as $dest)
                                    @php $checked = in_array($dest->name, old('destinations', [])); @endphp
                                    <label class="tm-option" data-label="{{ strtolower($dest->name) }}">
                                        <span class="tm-option-left">
                                            <input type="checkbox" name="destinations[]" value="{{ $dest->name }}" data-text="{{ $dest->name }}" @checked($checked)>
                                            <span>{{ $dest->name }}</span>
                                        </span>
                                    </label>
                                @empty
                                    <div class="tm-empty-opt">No destinations configured.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tm-actions">
                    <button type="submit" class="tm-btn-save">Save Details</button>
                    <a href="{{ route('crm.organization.teams') }}" class="tm-btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const containers = document.querySelectorAll('[data-multiselect]');

            function renderPills(container) {
                const pillsBox = container.querySelector('[data-pills]');
                const checkboxes = container.querySelectorAll('input[type="checkbox"]');
                pillsBox.innerHTML = '';

                checkboxes.forEach(function (cb) {
                    if (!cb.checked) return;
                    const pill = document.createElement('span');
                    pill.className = 'tm-pill';
                    pill.textContent = cb.dataset.text || cb.value;

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.setAttribute('aria-label', 'Remove');
                    removeBtn.innerHTML = '&times;';
                    removeBtn.addEventListener('click', function () {
                        cb.checked = false;
                        renderPills(container);
                    });

                    pill.appendChild(removeBtn);
                    pillsBox.appendChild(pill);
                });
            }

            containers.forEach(function (container) {
                const search = container.querySelector('[data-search]');
                const dropdown = container.querySelector('[data-dropdown]');
                const options = container.querySelectorAll('.tm-option');

                renderPills(container);

                search.addEventListener('focus', function () {
                    containers.forEach(function (other) {
                        if (other !== container) {
                            other.querySelector('[data-dropdown]').classList.remove('open');
                        }
                    });
                    dropdown.classList.add('open');
                });

                search.addEventListener('input', function () {
                    const term = search.value.trim().toLowerCase();
                    dropdown.classList.add('open');
                    options.forEach(function (opt) {
                        const text = opt.dataset.label || '';
                        opt.style.display = text.includes(term) ? 'flex' : 'none';
                    });
                });

                container.querySelectorAll('input[type="checkbox"]').forEach(function (cb) {
                    cb.addEventListener('change', function () {
                        renderPills(container);
                    });
                });
            });

            document.addEventListener('click', function (e) {
                containers.forEach(function (container) {
                    if (!container.contains(e.target)) {
                        container.querySelector('[data-dropdown]').classList.remove('open');
                    }
                });
            });
        })();
    </script>
@endsection
