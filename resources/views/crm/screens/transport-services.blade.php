@extends('layouts.travelcrm')

@section('title', 'Transport Services')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-1">
                <div class="ui-2">
                    <div class="ui-0">
                        <h2 class="ui-3">Transport Services
                        </h2>
                    </div>
                    <div class="ui-4">
                        <div class="ui-5">
                            <section class="ui-0" aria-label="Primary">
                                <div class="ui-423">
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
                            <div class="ui-321"><a class="ui-120" href="{{ url('/screens/transport-services-new.html') }}">New Service</a>
                                <div class="ui-1"><a class="ui-128" href="#preview" role="button">
                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-34" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                        </path>
                                    </svg></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ui-15">
                    <div class="ui-5">
                        <div class="ui-21">
                            <div class="ui-22">
                                <div class="ui-23">
                                    <div class="ui-24">
                                        <div class="ui-25">
                                            <p class="ui-26">Showing 30 Items
                                            </p><a class="ui-27" href="#preview" role="button">
                                            <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                </path>
                                            </svg></a>
                                        </div>
                                    </div>
                                    <div class="ui-1">
                                        <div class="ui-22">
                                            <div class="ui-0">
                                                <div class="ui-0">
                                                    <div class="ui-35">
                                                        <table class="ui-36">
                                                            <thead class="ui-37">
                                                                <tr class="ui-38">
                                                                    <th class="ui-39">
                                                                    </th>
                                                                    <th class="ui-40">
                                                                        <div class="ui-424">From
                                                                        </div>
                                                                    </th>
                                                                    <th class="ui-40">
                                                                        <div class="ui-424">To
                                                                        </div>
                                                                    </th>
                                                                    <th class="ui-41">
                                                                        <div class="ui-425">
                                                                            <div class="ui-424">Services
                                                                            </div>
                                                                            <div class="ui-426">Entry Method
                                                                            </div>
                                                                            <div class="ui-426">Rate Validity
                                                                            </div>
                                                                            <div class="ui-426">Last Updated
                                                                            </div>
                                                                        </div>
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="ui-42">
                                                                <tr class="ui-38">
                                                                    <td class="ui-43"><span class="ui-427" aria-label="Display"></span>
                                                                    </td>
                                                                    <td class="ui-49"><a class="ui-45" href="{{ url('/screens/transport-services-54693.html') }}">
                                                                        <p class="ui-47">Srinagar
                                                                        </p></a>
                                                                    </td>
                                                                    <td class="ui-49">
                                                                        <p class="ui-0">
                                                                        </p>
                                                                    </td>
                                                                    <td class="ui-63">
                                                                        <div class="ui-428">
                                                                            <div class="ui-429">
                                                                                <div class="ui-430">
                                                                                    <div class="ui-429">
                                                                                        <div class="ui-431">
                                                                                            <div class="ui-432">
                                                                                                <div class="ui-433">
                                                                                                    <p class="ui-429">Arrival &amp; Shikara Ride
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-436" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <div class="ui-437"><time class="ui-429">31 Mar, 2027</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-441">
                                                                                                <div class="ui-437"><time class="ui-429">22 Oct, 2026</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ui-429">
                                                                                        <div class="ui-431">
                                                                                            <div class="ui-432">
                                                                                                <div class="ui-433">
                                                                                                    <p class="ui-429">Arrival and Sightseeing
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-436" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <div class="ui-437"><time class="ui-429">31 Mar, 2027</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-441">
                                                                                                <div class="ui-437"><time class="ui-429">22 Oct, 2026</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-429">
                                                                                    <p class="ui-442">View More
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr class="ui-38">
                                                                    <td class="ui-43"><span class="ui-427" aria-label="Display"></span>
                                                                    </td>
                                                                    <td class="ui-49"><a class="ui-45" href="#preview">
                                                                        <p class="ui-47">Srinagar
                                                                        </p></a>
                                                                    </td>
                                                                    <td class="ui-49">
                                                                        <p class="ui-0">Gulmarg
                                                                        </p>
                                                                    </td>
                                                                    <td class="ui-63">
                                                                        <div class="ui-428">
                                                                            <div class="ui-429">
                                                                                <div class="ui-430">
                                                                                    <div class="ui-429">
                                                                                        <div class="ui-431">
                                                                                            <div class="ui-432">
                                                                                                <div class="ui-433">
                                                                                                    <p class="ui-429">Day Trip
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-436" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <div class="ui-437"><time class="ui-429">31 Mar, 2027</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-441">
                                                                                                <div class="ui-437"><time class="ui-429">27 Mar, 2026</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ui-429">
                                                                                        <div class="ui-431">
                                                                                            <div class="ui-432">
                                                                                                <div class="ui-433">
                                                                                                    <p class="ui-429">Transfer and Sightseeing
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-436" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <div class="ui-437"><time class="ui-429">31 Mar, 2027</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-441">
                                                                                                <div class="ui-437"><time class="ui-429">27 Mar, 2026</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-429">
                                                                                    <p class="ui-442">View More
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr class="ui-38">
                                                                    <td class="ui-43"><span class="ui-427" aria-label="Display"></span>
                                                                    </td>
                                                                    <td class="ui-49"><a class="ui-45" href="#preview">
                                                                        <p class="ui-47">Srinagar
                                                                        </p></a>
                                                                    </td>
                                                                    <td class="ui-49">
                                                                        <p class="ui-0">Pahalgam
                                                                        </p>
                                                                    </td>
                                                                    <td class="ui-63">
                                                                        <div class="ui-428">
                                                                            <div class="ui-429">
                                                                                <div class="ui-430">
                                                                                    <div class="ui-429">
                                                                                        <div class="ui-431">
                                                                                            <div class="ui-432">
                                                                                                <div class="ui-433">
                                                                                                    <p class="ui-429">Day Trip
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-436" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <div class="ui-437"><time class="ui-429">31 Mar, 2027</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-441">
                                                                                                <div class="ui-437"><time class="ui-429">27 Mar, 2026</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ui-429">
                                                                                        <div class="ui-431">
                                                                                            <div class="ui-432">
                                                                                                <div class="ui-433">
                                                                                                    <p class="ui-429">Transfer and Sightseeing
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-436" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <div class="ui-437"><time class="ui-429">31 Mar, 2027</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-441">
                                                                                                <div class="ui-437"><time class="ui-429">27 Mar, 2026</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-429">
                                                                                    <p class="ui-442">View More
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr class="ui-38">
                                                                    <td class="ui-43">
                                                                        <svg class="ui-443" viewBox="0 0 24 24" fill="currentColor">
                                                                            <path class="ui-92" d="M7.495 15.034c0-.354-.147-.656-.441-.904a1.576 1.576 0 00-1.05-.372c-.407 0-.764.124-1.072.372-.308.248-.455.55-.44.904.013.354.16.65.44.886s.637.36 1.071.372c.435.012.785-.112 1.05-.372.267-.26.414-.555.442-.886zm12.014 0c0-.354-.147-.656-.441-.904a1.606 1.606 0 00-1.072-.372c-.42 0-.77.124-1.05.372s-.427.55-.44.904c-.015.354.132.65.44.886s.658.36 1.05.372c.393.012.75-.112 1.072-.372.322-.26.469-.555.44-.886zm-.546-3.917l-.84-3.81a.644.644 0 00-.274-.372.809.809 0 00-.462-.142H6.613a.808.808 0 00-.462.142.644.644 0 00-.274.372l-.84 3.81c-.042.19.014.36.168.514a.77.77 0 00.567.23h12.456c.238 0 .427-.076.567-.23a.602.602 0 00.168-.514zm-2.647-6.06a.428.428 0 00-.168-.337.599.599 0 00-.399-.142H8.251a.599.599 0 00-.4.142.428.428 0 00-.167.337c0 .13.056.242.168.336a.599.599 0 00.399.142h7.498a.599.599 0 00.4-.142.428.428 0 00.167-.336zM21 12.234v5.954h-1.491v1.276c0 .343-.147.638-.441.887-.294.248-.651.372-1.072.372-.42 0-.77-.124-1.05-.372-.28-.249-.427-.544-.44-.887v-1.276H7.494v1.276c0 .343-.147.638-.441.887a1.576 1.576 0 01-1.05.372c-.407 0-.764-.124-1.072-.372-.308-.249-.455-.544-.44-.887v-1.276H3v-5.954c0-.744.098-1.483.294-2.215l1.197-4.484c.084-.52.47-.975 1.155-1.364.687-.39 1.583-.68 2.689-.869a23.015 23.015 0 013.675-.301c1.345-.012 2.563.089 3.655.301 1.092.213 1.988.502 2.689.869.7.366 1.085.82 1.155 1.364l1.218 4.484c.182.673.273 1.412.273 2.215z">
                                                                            </path>
                                                                        </svg>
                                                                    </td>
                                                                    <td class="ui-49"><a class="ui-45" href="#preview">
                                                                        <p class="ui-47">Srinagar
                                                                        </p></a>
                                                                    </td>
                                                                    <td class="ui-49">
                                                                        <p class="ui-0">Sonmarg
                                                                        </p>
                                                                    </td>
                                                                    <td class="ui-63">
                                                                        <div class="ui-428">
                                                                            <div class="ui-429">
                                                                                <div class="ui-430">
                                                                                    <div class="ui-429">
                                                                                        <div class="ui-431">
                                                                                            <div class="ui-432">
                                                                                                <div class="ui-433">
                                                                                                    <p class="ui-429">Transfer and Sightseeing
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-436" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <div class="ui-437"><time class="ui-429">31 Mar, 2027</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-441">
                                                                                                <div class="ui-437"><time class="ui-429">27 Mar, 2026</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ui-429">
                                                                                        <div class="ui-431">
                                                                                            <div class="ui-432">
                                                                                                <div class="ui-433">
                                                                                                    <p class="ui-429">Transfer and Sightseeing  with Zozi La Pass
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-436" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <div class="ui-437"><time class="ui-429">31 Mar, 2027</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-441">
                                                                                                <div class="ui-437"><time class="ui-429">27 Mar, 2026</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-429">
                                                                                    <p class="ui-442">View More
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr class="ui-38">
                                                                    <td class="ui-43">
                                                                        <svg class="ui-443" viewBox="0 0 24 24" fill="currentColor">
                                                                            <path class="ui-92" d="M7.495 15.034c0-.354-.147-.656-.441-.904a1.576 1.576 0 00-1.05-.372c-.407 0-.764.124-1.072.372-.308.248-.455.55-.44.904.013.354.16.65.44.886s.637.36 1.071.372c.435.012.785-.112 1.05-.372.267-.26.414-.555.442-.886zm12.014 0c0-.354-.147-.656-.441-.904a1.606 1.606 0 00-1.072-.372c-.42 0-.77.124-1.05.372s-.427.55-.44.904c-.015.354.132.65.44.886s.658.36 1.05.372c.393.012.75-.112 1.072-.372.322-.26.469-.555.44-.886zm-.546-3.917l-.84-3.81a.644.644 0 00-.274-.372.809.809 0 00-.462-.142H6.613a.808.808 0 00-.462.142.644.644 0 00-.274.372l-.84 3.81c-.042.19.014.36.168.514a.77.77 0 00.567.23h12.456c.238 0 .427-.076.567-.23a.602.602 0 00.168-.514zm-2.647-6.06a.428.428 0 00-.168-.337.599.599 0 00-.399-.142H8.251a.599.599 0 00-.4.142.428.428 0 00-.167.337c0 .13.056.242.168.336a.599.599 0 00.399.142h7.498a.599.599 0 00.4-.142.428.428 0 00.167-.336zM21 12.234v5.954h-1.491v1.276c0 .343-.147.638-.441.887-.294.248-.651.372-1.072.372-.42 0-.77-.124-1.05-.372-.28-.249-.427-.544-.44-.887v-1.276H7.494v1.276c0 .343-.147.638-.441.887a1.576 1.576 0 01-1.05.372c-.407 0-.764-.124-1.072-.372-.308-.249-.455-.544-.44-.887v-1.276H3v-5.954c0-.744.098-1.483.294-2.215l1.197-4.484c.084-.52.47-.975 1.155-1.364.687-.39 1.583-.68 2.689-.869a23.015 23.015 0 013.675-.301c1.345-.012 2.563.089 3.655.301 1.092.213 1.988.502 2.689.869.7.366 1.085.82 1.155 1.364l1.218 4.484c.182.673.273 1.412.273 2.215z">
                                                                            </path>
                                                                        </svg>
                                                                    </td>
                                                                    <td class="ui-49"><a class="ui-45" href="#preview">
                                                                        <p class="ui-47">Srinagar
                                                                        </p></a>
                                                                    </td>
                                                                    <td class="ui-49">
                                                                        <p class="ui-0">Doodhpathri
                                                                        </p>
                                                                    </td>
                                                                    <td class="ui-63">
                                                                        <div class="ui-428">
                                                                            <div class="ui-429">
                                                                                <div class="ui-430">
                                                                                    <div class="ui-429">
                                                                                        <div class="ui-431">
                                                                                            <div class="ui-432">
                                                                                                <div class="ui-433">
                                                                                                    <p class="ui-429">Day Trip
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-436" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <div class="ui-437"><time class="ui-429">31 Mar, 2027</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-441">
                                                                                                <div class="ui-437"><time class="ui-429">27 Mar, 2026</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr class="ui-38">
                                                                    <td class="ui-43">
                                                                        <svg class="ui-443" viewBox="0 0 24 24" fill="currentColor">
                                                                            <path class="ui-92" d="M7.495 15.034c0-.354-.147-.656-.441-.904a1.576 1.576 0 00-1.05-.372c-.407 0-.764.124-1.072.372-.308.248-.455.55-.44.904.013.354.16.65.44.886s.637.36 1.071.372c.435.012.785-.112 1.05-.372.267-.26.414-.555.442-.886zm12.014 0c0-.354-.147-.656-.441-.904a1.606 1.606 0 00-1.072-.372c-.42 0-.77.124-1.05.372s-.427.55-.44.904c-.015.354.132.65.44.886s.658.36 1.05.372c.393.012.75-.112 1.072-.372.322-.26.469-.555.44-.886zm-.546-3.917l-.84-3.81a.644.644 0 00-.274-.372.809.809 0 00-.462-.142H6.613a.808.808 0 00-.462.142.644.644 0 00-.274.372l-.84 3.81c-.042.19.014.36.168.514a.77.77 0 00.567.23h12.456c.238 0 .427-.076.567-.23a.602.602 0 00.168-.514zm-2.647-6.06a.428.428 0 00-.168-.337.599.599 0 00-.399-.142H8.251a.599.599 0 00-.4.142.428.428 0 00-.167.337c0 .13.056.242.168.336a.599.599 0 00.399.142h7.498a.599.599 0 00.4-.142.428.428 0 00.167-.336zM21 12.234v5.954h-1.491v1.276c0 .343-.147.638-.441.887-.294.248-.651.372-1.072.372-.42 0-.77-.124-1.05-.372-.28-.249-.427-.544-.44-.887v-1.276H7.494v1.276c0 .343-.147.638-.441.887a1.576 1.576 0 01-1.05.372c-.407 0-.764-.124-1.072-.372-.308-.249-.455-.544-.44-.887v-1.276H3v-5.954c0-.744.098-1.483.294-2.215l1.197-4.484c.084-.52.47-.975 1.155-1.364.687-.39 1.583-.68 2.689-.869a23.015 23.015 0 013.675-.301c1.345-.012 2.563.089 3.655.301 1.092.213 1.988.502 2.689.869.7.366 1.085.82 1.155 1.364l1.218 4.484c.182.673.273 1.412.273 2.215z">
                                                                            </path>
                                                                        </svg>
                                                                    </td>
                                                                    <td class="ui-49"><a class="ui-45" href="#preview">
                                                                        <p class="ui-47">Srinagar
                                                                        </p></a>
                                                                    </td>
                                                                    <td class="ui-49">
                                                                        <p class="ui-0">Yusmarg
                                                                        </p>
                                                                    </td>
                                                                    <td class="ui-63">
                                                                        <div class="ui-428">
                                                                            <div class="ui-429">
                                                                                <div class="ui-430">
                                                                                    <div class="ui-429">
                                                                                        <div class="ui-431">
                                                                                            <div class="ui-432">
                                                                                                <div class="ui-433">
                                                                                                    <p class="ui-429">Day Trip
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-436" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-436" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                            <div class="ui-434">
                                                                                                <div class="ui-437"><time class="ui-429">31 Mar, 2027</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-441">
                                                                                                <div class="ui-437"><time class="ui-429">27 Mar, 2026</time>
                                                                                                </div>
                                                                                                <div class="ui-438">
                                                                                                    <div class="ui-439">
                                                                                                        <svg class="ui-435" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-436" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                    <p class="ui-440">Manoj
                                                                                                    </p>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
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
                                <div class="ui-109">
                                    <nav class="ui-109">
                                        <ul class="ui-110">
                                            <li class="ui-111"><a class="ui-112" title="Previous Page" href="#preview" role="button">
                                                <svg class="ui-113" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path class="ui-114" d="M19 9l-7 7-7-7">
                                                    </path>
                                                </svg> Previous</a>
                                            </li>
                                            <li class="ui-111"><a class="ui-115" title="Next Page" href="#preview" role="button">Next 
                                                <svg class="ui-116" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path class="ui-117" d="M19 9l-7 7-7-7">
                                                    </path>
                                                </svg></a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
