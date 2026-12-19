@extends('layouts.travelcrm')

@section('title', 'Trip Plan Requests Report')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-514">
                <div class="ui-515">
                    <nav class="ui-25">
                        <div class="ui-209"><a class="ui-516" href="{{ url('/screens/trip-plan-requests.html') }}">
                            <svg class="ui-517" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path class="ui-98" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                </path>
                            </svg></a>
                            <h1 class="ui-187">Trip Plan Requests Report
                            </h1>
                        </div>
                        <div class="ui-0">
                            <div class="ui-518"><a class="ui-138" href="{{ url('/screens/trip-plan-requests.html') }}">Trip Plan Requests</a>
                                <div class="ui-138">
                                    <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-9" d="M19 9l-7 7-7-7">
                                        </path>
                                    </svg>
                                </div><a class="ui-138" href="{{ url('/screens/trip-plan-requests-report.html') }}">Reports</a>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
            <div class="ui-1">
                <div class="ui-2">
                    <div class="ui-0">
                        <h2 class="ui-3">Trip Plan Request Report
                        </h2>
                    </div>
                    <div class="ui-4">
                        <div class="ui-5">
                            <section class="ui-0" aria-label="Primary">
                                <div class="ui-70">
                                    <div class="ui-7">
                                        <svg class="ui-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path class="ui-9" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                            </path>
                                        </svg>
                                    </div><input class="ui-10" placeholder="Search..." type="search"><a class="ui-11" title="Advanced Filters" href="#preview" role="button">
                                    <svg class="ui-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-13" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                                        </path>
                                    </svg></a>
                                </div>
                            </section>
                        </div>
                        <div class="ui-0">
                            <div class="ui-71"><a class="ui-72" aria-label="Previous interval" href="#preview" role="button">
                                <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path class="ui-34" d="M19 9l-7 7-7-7">
                                    </path>
                                </svg></a>
                                <div class="ui-73">
                                    <select class="ui-74">
                                        <option class="ui-75">Month
                                        </option>
                                        <option class="ui-75">Week
                                        </option>
                                        <option class="ui-75">Day
                                        </option>
                                    </select>
                                </div><a class="ui-72" aria-label="Next interval" href="#preview" role="button">
                                <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path class="ui-34" d="M19 9l-7 7-7-7">
                                    </path>
                                </svg></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ui-15">
                    <div class="ui-5">
                        <div class="ui-76">
                            <div class="ui-77">
                                <div class="ui-22">
                                    <div class="ui-79">
                                        <div class="ui-1202">
                                            <div class="ui-81">
                                                <p class="ui-78" title="Tue 1 Dec, 2026 - Thu 31 Dec, 2026">December 2026
                                                </p>
                                            </div>
                                            <div class="ui-1203">
                                                <div class="ui-1204">
                                                    <p class="ui-82">Total Lead
                                                    </p>
                                                    <div class="ui-1205">
                                                        <p class="ui-1205">22
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="ui-1204">
                                                    <p class="ui-82">
                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="currentColor">
                                                            <path class="ui-477" d="M9 4.5a.75.75 0 01.721.544l.813 2.846a3.75 3.75 0 002.576 2.576l2.846.813a.75.75 0 010 1.442l-2.846.813a3.75 3.75 0 00-2.576 2.576l-.813 2.846a.75.75 0 01-1.442 0l-.813-2.846a3.75 3.75 0 00-2.576-2.576l-2.846-.813a.75.75 0 010-1.442l2.846-.813A3.75 3.75 0 007.466 7.89l.813-2.846A.75.75 0 019 4.5zM18 1.5a.75.75 0 01.728.568l.258 1.036c.236.94.97 1.674 1.91 1.91l1.036.258a.75.75 0 010 1.456l-1.036.258c-.94.236-1.674.97-1.91 1.91l-.258 1.036a.75.75 0 01-1.456 0l-.258-1.036a2.625 2.625 0 00-1.91-1.91l-1.036-.258a.75.75 0 010-1.456l1.036-.258a2.625 2.625 0 001.91-1.91l.258-1.036A.75.75 0 0118 1.5zM16.5 15a.75.75 0 01.712.513l.394 1.183c.15.447.5.799.948.948l1.183.395a.75.75 0 010 1.422l-1.183.395c-.447.15-.799.5-.948.948l-.395 1.183a.75.75 0 01-1.422 0l-.395-1.183a1.5 1.5 0 00-.948-.948l-1.183-.395a.75.75 0 010-1.422l1.183-.395c.447-.15.799-.5.948-.948l.395-1.183A.75.75 0 0116.5 15z">
                                                            </path>
                                                        </svg> AI Leads
                                                    </p>
                                                    <div class="ui-1205">
                                                        <p class="ui-1205">11
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="ui-55">
                                                    <p class="ui-82">Active Follow-Up
                                                    </p>
                                                    <p class="ui-1205">0
                                                    </p>
                                                </div>
                                                <div class="ui-55">
                                                    <p class="ui-82">Pending Follow-Up
                                                    </p>
                                                    <p class="ui-1205">8
                                                    </p>
                                                </div>
                                                <div class="ui-55">
                                                    <p class="ui-82">Moved To Trips
                                                    </p>
                                                    <p class="ui-1205">12
                                                    </p>
                                                </div>
                                                <div class="ui-55">
                                                    <p class="ui-82">Archived
                                                    </p>
                                                    <p class="ui-1205">2
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="ui-15">
                                <ul class="ui-16">
                                    <li class="ui-17"><a class="ui-18" href="#preview">Trip Sources</a>
                                    </li>
                                    <li class="ui-19"><a class="ui-20" href="#preview">Sales Person</a>
                                    </li>
                                    <li class="ui-19"><a class="ui-20" href="#preview">UTM Source</a>
                                    </li>
                                    <li class="ui-19"><a class="ui-20" href="#preview">UTM Medium</a>
                                    </li>
                                    <li class="ui-19"><a class="ui-20" href="#preview">UTM Campaign</a>
                                    </li>
                                </ul>
                                <div class="ui-5">
                                    <div class="ui-21">
                                        <div class="ui-22">
                                            <div class="ui-23">
                                                <div class="ui-24">
                                                    <div class="ui-25">
                                                        <p class="ui-26">Showing 1 - 2 of 2 Items
                                                        </p><a class="ui-27" href="#preview" role="button">
                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                            </path>
                                                        </svg></a>
                                                    </div>
                                                    <div class="ui-30"><a class="ui-87" href="#preview" role="button">
                                                        <svg class="ui-88" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path class="ui-89" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                            </path>
                                                        </svg> Full Report</a>
                                                    </div>
                                                </div>
                                                <div class="ui-1">
                                                    <div class="ui-22">
                                                        <div class="ui-0">
                                                            <div class="ui-35">
                                                                <table class="ui-36">
                                                                    <thead class="ui-37">
                                                                        <tr class="ui-38">
                                                                            <th class="ui-39">Name
                                                                            </th>
                                                                            <th class="ui-90"><a class="ui-1206" href="#preview" role="button">Total 
                                                                                <svg class="ui-1182" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-29" d="m3 16 4 4 4-4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="M7 20V4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="m21 8-4-4-4 4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="M17 4v16">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </th>
                                                                            <th class="ui-90"><a class="ui-1206" href="#preview" role="button">Active Follow-Up 
                                                                                <svg class="ui-1182" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-29" d="m3 16 4 4 4-4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="M7 20V4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="m21 8-4-4-4 4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="M17 4v16">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </th>
                                                                            <th class="ui-90"><a class="ui-1206" href="#preview" role="button">Pending Follow-Up 
                                                                                <svg class="ui-1182" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-29" d="m3 16 4 4 4-4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="M7 20V4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="m21 8-4-4-4 4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="M17 4v16">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </th>
                                                                            <th class="ui-90"><a class="ui-1206" href="#preview" role="button">Moved To Trips 
                                                                                <svg class="ui-1182" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-29" d="m3 16 4 4 4-4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="M7 20V4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="m21 8-4-4-4 4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="M17 4v16">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </th>
                                                                            <th class="ui-91"><a class="ui-1206" href="#preview" role="button">Archived 
                                                                                <svg class="ui-1182" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-29" d="m3 16 4 4 4-4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="M7 20V4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="m21 8-4-4-4 4">
                                                                                    </path>
                                                                                    <path class="ui-29" d="M17 4v16">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="ui-42">
                                                                        <tr class="ui-38">
                                                                            <td class="ui-43">
                                                                                <div class="ui-0">
                                                                                    <p class="ui-0">leadstacmecorp@gmail.com
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-99">
                                                                                <div class="ui-64">
                                                                                    <p class="ui-64">11
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-99">
                                                                                <p class="ui-64">0
                                                                                </p>
                                                                            </td>
                                                                            <td class="ui-99">
                                                                                <p class="ui-64">3
                                                                                </p>
                                                                            </td>
                                                                            <td class="ui-99">
                                                                                <p class="ui-64">8
                                                                                </p>
                                                                            </td>
                                                                            <td class="ui-107">
                                                                                <p class="ui-64">0
                                                                                </p>
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="ui-38">
                                                                            <td class="ui-340">
                                                                                <div class="ui-0">
                                                                                    <p class="ui-0">Website Leads
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-99">
                                                                                <div class="ui-64">
                                                                                    <p class="ui-64">11
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-99">
                                                                                <p class="ui-64">0
                                                                                </p>
                                                                            </td>
                                                                            <td class="ui-99">
                                                                                <p class="ui-64">5
                                                                                </p>
                                                                            </td>
                                                                            <td class="ui-99">
                                                                                <p class="ui-64">4
                                                                                </p>
                                                                            </td>
                                                                            <td class="ui-480">
                                                                                <p class="ui-64">2
                                                                                </p>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
