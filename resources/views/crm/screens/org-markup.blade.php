@extends('layouts.travelcrm')

@section('title', 'Markup Settings | Settings')

@push('styles')
    @include('partials.travelcrm.org-styles')
    <style>
        .mk-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 12px;
        }
        .mk-title {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
        }
        .mk-toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .mk-search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            height: 36px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            min-width: 260px;
        }
        .mk-search-box input {
            border: 0;
            outline: none;
            width: 100%;
            font-size: 13px;
            color: #0f172a;
        }
        .mk-btn-add {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 36px;
            padding: 0 16px;
            border-radius: 6px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .mk-btn-add:hover {
            background: #1d4ed8;
        }
        .mk-subbar {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12.5px;
            color: #64748b;
            margin-bottom: 10px;
        }
        .mk-pill {
            display: inline-block;
            padding: 3px 9px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            color: #0f172a;
            font-size: 12px;
            font-weight: 500;
            margin: 2px 4px 2px 0;
        }
        .mk-menu-wrap {
            position: relative;
            display: inline-block;
        }
        .mk-menu-btn {
            background: transparent;
            border: 0;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            color: #475569;
        }
        .mk-menu-btn:hover {
            background: #f1f5f9;
        }
        .mk-menu-pop {
            display: none;
            position: absolute;
            right: 0;
            top: 30px;
            min-width: 120px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
            z-index: 30;
            padding: 5px;
        }
        .mk-menu-pop.open {
            display: block;
        }
        .mk-menu-item {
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
        .mk-menu-item:hover {
            background: #f8fafc;
        }
    </style>
@endpush

@section('content')
    @php
        $list = $rules ?? collect();
        $total = $list->count();
    @endphp

    @component('partials.travelcrm.org-shell', ['organization' => $organization ?? null, 'activeSection' => 'settings', 'activeItem' => 'markup'])
        <div class="mk-head">
            <h2 class="mk-title">Markup Settings</h2>
            <div class="mk-toolbar">
                <form method="GET" action="{{ route('crm.organization.markup') }}" class="mk-search-box">
                    <span style="color:#94a3b8;font-size:13px;">&#128269;</span>
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="search by name...">
                </form>
                <a href="{{ route('crm.organization.markup.create') }}" class="mk-btn-add">+ Add Markup</a>
            </div>
        </div>

        <div class="mk-subbar">
            <span>Showing {{ $total > 0 ? 1 : 0 }} - {{ $total }} of {{ $total }} Items</span>
            <a href="{{ route('crm.organization.markup') }}" title="Refresh" style="color:#64748b;text-decoration:none;font-size:14px;">&#8635;</a>
        </div>

        <div class="org-table-card">
            <table class="org-table">
                <thead>
                    <tr>
                        <th>Rule Name</th>
                        <th>Destination</th>
                        <th>Pricing Strategy</th>
                        <th>Updated By</th>
                        <th style="text-align:right;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($list as $rule)
                        @php
                            $meta = is_array($rule->meta) ? $rule->meta : [];
                            $strategies = $meta['strategies'] ?? [];
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('crm.organization.markup.edit', $rule) }}" style="color:#0f172a;font-weight:500;text-decoration:none;">
                                    {{ $rule->title }}
                                </a>
                            </td>
                            <td>{{ $rule->description ?: 'All Destinations' }}</td>
                            <td>
                                @foreach ($strategies as $st)
                                    <span class="mk-pill">{{ $st }}</span>
                                @endforeach
                            </td>
                            <td>
                                <div>{{ optional($rule->updated_at)->diffForHumans() ?? 'recently' }}</div>
                                <div style="font-size:11.5px;color:#64748b;">by {{ $rule->created_by ?: 'Company Admin' }}</div>
                            </td>
                            <td style="text-align:right;">
                                <div class="mk-menu-wrap">
                                    <button type="button" class="mk-menu-btn" onclick="toggleMarkupMenu(this)">&#8942;</button>
                                    <div class="mk-menu-pop">
                                        <a href="{{ route('crm.organization.markup.edit', $rule) }}" class="mk-menu-item">Edit</a>
                                        <form method="POST" action="{{ route('crm.organization.items.destroy', $rule) }}" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="mk-menu-item" style="color:#dc2626;">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="padding:24px;text-align:center;color:#64748b;">No markup rules added yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endcomponent

    <script>
        function toggleMarkupMenu(btn) {
            const pop = btn.nextElementSibling;
            document.querySelectorAll('.mk-menu-pop').forEach(function (p) {
                if (p !== pop) p.classList.remove('open');
            });
            pop.classList.toggle('open');
        }
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.mk-menu-wrap')) {
                document.querySelectorAll('.mk-menu-pop').forEach(function (p) { p.classList.remove('open'); });
            }
        });
    </script>
@endsection
