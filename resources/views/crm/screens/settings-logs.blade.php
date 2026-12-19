@extends('layouts.travelcrm')

@section('title', 'Security Logs | Settings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    @include('partials.travelcrm.settings-styles')
@endpush

@section('content')
    @php
        $currentUser = $user ?? Auth::user();
    @endphp

    <div class="replica">
        <main class="crm-settings-shell">
            <div class="crm-settings-header">
                <h1>Account Settings</h1>
                <p>Manage your profile, password, active security session, and workspace appearance.</p>
            </div>

            <div class="crm-settings-layout">
                @include('partials.travelcrm.settings-tabs', ['activeTab' => 'logs'])

                <div class="crm-settings-content">

            <section class="crm-settings-card">
                <h2 class="crm-settings-card-title">Security Logs</h2>
                <p class="crm-settings-card-sub">Active session and authentication details for <strong>{{ $currentUser?->email }}</strong>.</p>

                <div style="overflow-x:auto;">
                    <table class="ui-36" style="width:100%;">
                        <thead class="ui-37">
                            <tr class="ui-38">
                                <th class="ui-39">Event</th>
                                <th class="ui-40">IP Address</th>
                                <th class="ui-40">Device / Browser</th>
                                <th class="ui-40">Status</th>
                            </tr>
                        </thead>
                        <tbody class="ui-42">
                            <tr class="ui-38">
                                <td class="ui-43"><strong>Active CRM Session</strong></td>
                                <td class="ui-49">
                                    <code style="background:#f1f5f9;padding:2px 7px;border-radius:4px;font-size:12px;">{{ $currentIp ?? request()->ip() }}</code>
                                </td>
                                <td class="ui-49" style="max-width:380px;word-break:break-word;">{{ $userAgent ?? request()->userAgent() }}</td>
                                <td class="ui-49">
                                    <span style="display:inline-block;padding:3px 10px;border-radius:999px;background:#ecfdf5;color:#065f46;font-size:12px;font-weight:600;">Active</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
                </div>
            </div>
        </main>
    </div>
@endsection
