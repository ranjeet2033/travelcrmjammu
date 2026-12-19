@extends('layouts.travelcrm')

@section('title', 'Hotels')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-1">
                <div class="ui-2">
                    <div class="ui-0">
                        <h2 class="ui-3">Hotels
                        </h2>
                    </div>
                    <div class="ui-4">
                        <div class="ui-5">
                            <section class="ui-0" aria-label="Primary">
                                <div class="ui-409">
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
                            <div class="ui-119"><a class="ui-120" href="{{ url('/screens/hotels-new.html') }}">Add New</a>
                                <div class="ui-1"><a class="ui-410" href="#preview" role="button">
                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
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
                                            <p class="ui-26">Showing 1 - 15 of 1926 Items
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
                                                <div class="ui-35">
                                                    <table class="ui-36">
                                                        <thead class="ui-37">
                                                            <tr class="ui-38">
                                                                <th class="ui-39">Name
                                                                </th>
                                                                <th class="ui-40">Meal Plans
                                                                </th>
                                                                <th class="ui-40">Room Type
                                                                </th>
                                                                <th class="ui-40">Check-In/Out
                                                                </th>
                                                                <th class="ui-40">Rate Validity
                                                                </th>
                                                                <th class="ui-40">Child EB Age
                                                                </th>
                                                                <th class="ui-41">Payment Preference
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="ui-42">
                                                            <tr class="ui-38">
                                                                <td class="ui-43">
                                                                    <div class="ui-119"><a class="ui-47" href="{{ url('/screens/hotels-192894.html') }}">
                                                                        <div class="ui-411">
                                                                            <svg class="ui-412" viewBox="0 0 24 24" fill="currentColor">
                                                                                <path class="ui-413" d="M5.252 12.742h15.181a.51.51 0 01.394.173.64.64 0 01.173.393v3.937h-2.252v-2.252H5.252v2.252H3V6.568a.56.56 0 01.173-.41.49.49 0 01.394-.157h1.118c.158 0 .289.053.394.158a.61.61 0 01.173.41v6.173zm5.055-2.804c0-.62-.22-1.15-.661-1.59a2.169 2.169 0 00-1.59-.662c-.62 0-1.15.22-1.591.662a2.11 2.11 0 00-.646 1.59c.01.62.226 1.15.646 1.59.42.442.95.662 1.59.662.64 0 1.17-.22 1.59-.661.42-.441.641-.971.662-1.59zM21 12.19v-.567c0-.934-.33-1.732-.992-2.393-.662-.662-1.454-.987-2.378-.977h-6.19a.534.534 0 00-.393.158.593.593 0 00-.173.393v3.386H21z">
                                                                                </path>
                                                                            </svg>
                                                                        </div></a>
                                                                        <div class="ui-55"><a class="ui-47" href="{{ url('/screens/hotels-192894.html') }}">
                                                                            <div class="ui-47">Fun and Joy Hotel
                                                                            </div></a>
                                                                            <div class="ui-138">
                                                                                <div class="ui-414">
                                                                                    <div class="ui-415">
                                                                                        <div class="ui-416">Gangtok
                                                                                        </div>
                                                                                        <p class="ui-138">•
                                                                                        </p>
                                                                                        <div class="ui-417">4 
                                                                                            <div class="ui-138">
                                                                                                <svg class="ui-418" viewBox="0 0 20 20" fill="currentColor">
                                                                                                    <path class="ui-419" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                        </div>
                                                                                        <p class="ui-138">•
                                                                                        </p>
                                                                                        <svg class="ui-8" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-9" d="m13.62 38.11 14.36-29.35c.62-1.18 2.08-1.64 3.26-1.02l2.44 1.28c1.18.62 1.63 2.08 1.01 3.26l-12.63 25.83">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m10.53 44.41-2.27 4.65 6.72 3.53 3.89-7.95">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m34.04 13.52-6.68-3.5">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m14.97 52.59-6.35 3.95-.36-7.48">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m29.1 23.7 2.33 1.02c.82.36 1.53.9 2.1 1.59l3.54 4.34c1.06 1.3 2.64 2.05 4.31 2.05h2.83">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m27.36 38.11h-16.36c-1.74 0-3.15 1.41-3.15 3.15v.04c0 1.81 1.52 3.24 3.33 3.14 3.18-.16 7.58-.36 9.92.89 4.94 2.64 5.91 4.8 12.32 4.8h11.28">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m21.58 21.82-2.91-.05c-2.32 0-4.43 1.38-5.35 3.51l-8.66 15.53c-1.11 2.27-.13 5.01 2.17 6.07l2.03.94">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m56.32 51.74h-8.71c-1.92 0-3.47-1.55-3.47-3.47v-14.58c0-1.92 1.55-3.47 3.47-3.47h8.71c1.92 0 3.47 1.55 3.47 3.47v14.58c.01 1.91-1.55 3.47-3.47 3.47z">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m44.21 40.98h7.76">
                                                                                            </path>
                                                                                        </svg>
                                                                                    </div>
                                                                                    <div class="ui-336">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-129">MAP
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-420">
                                                                        <div class="ui-0">
                                                                            <div class="ui-131">
                                                                                <div class="ui-0">A/c Deluxe Villa
                                                                                </div>
                                                                                <div class="ui-0">Deluxe [[Standard 10PAX]]
                                                                                </div>
                                                                            </div>
                                                                            <div class="ui-0">
                                                                                <p class="ui-326">View More
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-55">
                                                                        <div class="ui-236">
                                                                            <p class="ui-239">12:00 hrs
                                                                            </p>-
                                                                            <p class="ui-239">11:00 hrs
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-55">
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-0">6-12yo
                                                                    </div>
                                                                </td>
                                                                <td class="ui-63">
                                                                    <div class="ui-0">
                                                                        <div class="ui-0">
                                                                            <div class="ui-131">
                                                                                <div class="ui-0">100% 2 days before Checkin  Date
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="ui-38">
                                                                <td class="ui-43">
                                                                    <div class="ui-119"><a class="ui-47" href="{{ url('/screens/hotels-191731.html') }}">
                                                                        <div class="ui-411">
                                                                            <svg class="ui-412" viewBox="0 0 24 24" fill="currentColor">
                                                                                <path class="ui-413" d="M5.252 12.742h15.181a.51.51 0 01.394.173.64.64 0 01.173.393v3.937h-2.252v-2.252H5.252v2.252H3V6.568a.56.56 0 01.173-.41.49.49 0 01.394-.157h1.118c.158 0 .289.053.394.158a.61.61 0 01.173.41v6.173zm5.055-2.804c0-.62-.22-1.15-.661-1.59a2.169 2.169 0 00-1.59-.662c-.62 0-1.15.22-1.591.662a2.11 2.11 0 00-.646 1.59c.01.62.226 1.15.646 1.59.42.442.95.662 1.59.662.64 0 1.17-.22 1.59-.661.42-.441.641-.971.662-1.59zM21 12.19v-.567c0-.934-.33-1.732-.992-2.393-.662-.662-1.454-.987-2.378-.977h-6.19a.534.534 0 00-.393.158.593.593 0 00-.173.393v3.386H21z">
                                                                                </path>
                                                                            </svg>
                                                                        </div></a>
                                                                        <div class="ui-55"><a class="ui-47" href="{{ url('/screens/hotels-191731.html') }}">
                                                                            <div class="ui-47">D Courtyard Resort
                                                                            </div></a>
                                                                            <div class="ui-138">
                                                                                <div class="ui-414">
                                                                                    <div class="ui-415">
                                                                                        <div class="ui-416">Kaziranga
                                                                                        </div>
                                                                                        <p class="ui-138">•
                                                                                        </p>
                                                                                        <div class="ui-417">2* Standard 
                                                                                        </div>
                                                                                        <p class="ui-138">•
                                                                                        </p>
                                                                                        <svg class="ui-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-9" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                            </path>
                                                                                            <path class="ui-9" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                            </path>
                                                                                            <path class="ui-9" d="M2 15h10">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m9 18 3-3-3-3">
                                                                                            </path>
                                                                                        </svg>
                                                                                    </div>
                                                                                    <div class="ui-336">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-129">CP • MAP • AP
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-420">
                                                                        <div class="ui-0">
                                                                            <div class="ui-131">
                                                                                <div class="ui-0">Deluxe Room
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-55">
                                                                        <div class="ui-236">
                                                                            <p class="ui-239">12:00 hrs
                                                                            </p>-
                                                                            <p class="ui-239">11:00 hrs
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-55"><time class="ui-239">31 Oct, 2027</time>
                                                                        <div class="ui-236">
                                                                            <div class="ui-0">
                                                                                <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-98" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                    </path>
                                                                                </svg>
                                                                            </div>
                                                                            <p class="ui-421">Sachin
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-0">6-11yo
                                                                    </div>
                                                                </td>
                                                                <td class="ui-63">
                                                                    <div class="ui-0">
                                                                        <p class="ui-138">N/A
                                                                        </p>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="ui-38">
                                                                <td class="ui-43">
                                                                    <div class="ui-119"><a class="ui-47" href="#preview">
                                                                        <div class="ui-411">
                                                                            <svg class="ui-412" viewBox="0 0 24 24" fill="currentColor">
                                                                                <path class="ui-413" d="M5.252 12.742h15.181a.51.51 0 01.394.173.64.64 0 01.173.393v3.937h-2.252v-2.252H5.252v2.252H3V6.568a.56.56 0 01.173-.41.49.49 0 01.394-.157h1.118c.158 0 .289.053.394.158a.61.61 0 01.173.41v6.173zm5.055-2.804c0-.62-.22-1.15-.661-1.59a2.169 2.169 0 00-1.59-.662c-.62 0-1.15.22-1.591.662a2.11 2.11 0 00-.646 1.59c.01.62.226 1.15.646 1.59.42.442.95.662 1.59.662.64 0 1.17-.22 1.59-.661.42-.441.641-.971.662-1.59zM21 12.19v-.567c0-.934-.33-1.732-.992-2.393-.662-.662-1.454-.987-2.378-.977h-6.19a.534.534 0 00-.393.158.593.593 0 00-.173.393v3.386H21z">
                                                                                </path>
                                                                            </svg>
                                                                        </div></a>
                                                                        <div class="ui-55"><a class="ui-47" href="#preview">
                                                                            <div class="ui-47">Sopa Lodge
                                                                            </div></a>
                                                                            <div class="ui-138">
                                                                                <div class="ui-414">
                                                                                    <div class="ui-415">
                                                                                        <div class="ui-416">Maasai Mara
                                                                                        </div>
                                                                                        <p class="ui-138">•
                                                                                        </p>
                                                                                        <div class="ui-417">4 
                                                                                            <div class="ui-138">
                                                                                                <svg class="ui-418" viewBox="0 0 20 20" fill="currentColor">
                                                                                                    <path class="ui-419" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                        </div>
                                                                                        <p class="ui-138">•
                                                                                        </p>
                                                                                        <svg class="ui-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-9" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                            </path>
                                                                                            <path class="ui-9" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                            </path>
                                                                                            <path class="ui-9" d="M2 15h10">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m9 18 3-3-3-3">
                                                                                            </path>
                                                                                        </svg>
                                                                                    </div>
                                                                                    <div class="ui-336">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-129">FB • HB
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-420">
                                                                        <div class="ui-0">
                                                                            <div class="ui-131">
                                                                                <div class="ui-0">Single
                                                                                </div>
                                                                                <div class="ui-0">Twin/Double
                                                                                </div>
                                                                            </div>
                                                                            <div class="ui-0">
                                                                                <p class="ui-326">View More
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-55">
                                                                        <div class="ui-236">
                                                                            <p class="ui-239">12:00 hrs
                                                                            </p>-
                                                                            <p class="ui-239">11:00 hrs
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-55"><time class="ui-239">01 Jan, 2028</time>
                                                                        <div class="ui-236">
                                                                            <div class="ui-0">
                                                                                <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-98" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                    </path>
                                                                                </svg>
                                                                            </div>
                                                                            <p class="ui-421">Niharika
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-0">4-12yo
                                                                    </div>
                                                                </td>
                                                                <td class="ui-63">
                                                                    <div class="ui-0">
                                                                        <p class="ui-138">N/A
                                                                        </p>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="ui-38">
                                                                <td class="ui-43">
                                                                    <div class="ui-119"><a class="ui-47" href="#preview">
                                                                        <div class="ui-411">
                                                                            <svg class="ui-412" viewBox="0 0 24 24" fill="currentColor">
                                                                                <path class="ui-413" d="M5.252 12.742h15.181a.51.51 0 01.394.173.64.64 0 01.173.393v3.937h-2.252v-2.252H5.252v2.252H3V6.568a.56.56 0 01.173-.41.49.49 0 01.394-.157h1.118c.158 0 .289.053.394.158a.61.61 0 01.173.41v6.173zm5.055-2.804c0-.62-.22-1.15-.661-1.59a2.169 2.169 0 00-1.59-.662c-.62 0-1.15.22-1.591.662a2.11 2.11 0 00-.646 1.59c.01.62.226 1.15.646 1.59.42.442.95.662 1.59.662.64 0 1.17-.22 1.59-.661.42-.441.641-.971.662-1.59zM21 12.19v-.567c0-.934-.33-1.732-.992-2.393-.662-.662-1.454-.987-2.378-.977h-6.19a.534.534 0 00-.393.158.593.593 0 00-.173.393v3.386H21z">
                                                                                </path>
                                                                            </svg>
                                                                        </div></a>
                                                                        <div class="ui-55"><a class="ui-47" href="#preview">
                                                                            <div class="ui-47">DOUBLE SIX
                                                                            </div></a>
                                                                            <div class="ui-138">
                                                                                <div class="ui-414">
                                                                                    <div class="ui-415">
                                                                                        <div class="ui-416">Seminyak
                                                                                        </div>
                                                                                        <p class="ui-138">•
                                                                                        </p>
                                                                                        <div class="ui-417">5 
                                                                                            <div class="ui-138">
                                                                                                <svg class="ui-418" viewBox="0 0 20 20" fill="currentColor">
                                                                                                    <path class="ui-419" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                        </div>
                                                                                        <p class="ui-138">•
                                                                                        </p>
                                                                                        <svg class="ui-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-9" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                            </path>
                                                                                            <path class="ui-9" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                            </path>
                                                                                            <path class="ui-9" d="M2 15h10">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m9 18 3-3-3-3">
                                                                                            </path>
                                                                                        </svg>
                                                                                    </div>
                                                                                    <div class="ui-336">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-129">BB
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-420">
                                                                        <div class="ui-0">
                                                                            <div class="ui-131">
                                                                                <div class="ui-0">Leisure Suite (book till 31 dec 26)
                                                                                </div>
                                                                                <div class="ui-0">Deluxe Suite Ocean View (book till 31 dec 26)
                                                                                </div>
                                                                            </div>
                                                                            <div class="ui-0">
                                                                                <p class="ui-326">View More
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-55">
                                                                        <div class="ui-236">
                                                                            <p class="ui-239">12:00 hrs
                                                                            </p>-
                                                                            <p class="ui-239">11:00 hrs
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-55"><time class="ui-239">30 Jun, 2027</time>
                                                                        <div class="ui-236">
                                                                            <div class="ui-0">
                                                                                <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-98" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                    </path>
                                                                                </svg>
                                                                            </div>
                                                                            <p class="ui-421">Niharika
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-0">6-11yo
                                                                    </div>
                                                                </td>
                                                                <td class="ui-63">
                                                                    <div class="ui-0">
                                                                        <p class="ui-138">N/A
                                                                        </p>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="ui-38">
                                                                <td class="ui-43">
                                                                    <div class="ui-119"><a class="ui-47" href="#preview">
                                                                        <div class="ui-411">
                                                                            <svg class="ui-412" viewBox="0 0 24 24" fill="currentColor">
                                                                                <path class="ui-413" d="M5.252 12.742h15.181a.51.51 0 01.394.173.64.64 0 01.173.393v3.937h-2.252v-2.252H5.252v2.252H3V6.568a.56.56 0 01.173-.41.49.49 0 01.394-.157h1.118c.158 0 .289.053.394.158a.61.61 0 01.173.41v6.173zm5.055-2.804c0-.62-.22-1.15-.661-1.59a2.169 2.169 0 00-1.59-.662c-.62 0-1.15.22-1.591.662a2.11 2.11 0 00-.646 1.59c.01.62.226 1.15.646 1.59.42.442.95.662 1.59.662.64 0 1.17-.22 1.59-.661.42-.441.641-.971.662-1.59zM21 12.19v-.567c0-.934-.33-1.732-.992-2.393-.662-.662-1.454-.987-2.378-.977h-6.19a.534.534 0 00-.393.158.593.593 0 00-.173.393v3.386H21z">
                                                                                </path>
                                                                            </svg>
                                                                        </div></a>
                                                                        <div class="ui-55"><a class="ui-47" href="#preview">
                                                                            <div class="ui-47">dibyendu inn
                                                                            </div></a>
                                                                            <div class="ui-138">
                                                                                <div class="ui-414">
                                                                                    <div class="ui-415">
                                                                                        <div class="ui-416">Shilong
                                                                                        </div>
                                                                                        <p class="ui-138">•
                                                                                        </p>
                                                                                        <div class="ui-417">4 
                                                                                            <div class="ui-138">
                                                                                                <svg class="ui-418" viewBox="0 0 20 20" fill="currentColor">
                                                                                                    <path class="ui-419" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                        </div>
                                                                                        <p class="ui-138">•
                                                                                        </p>
                                                                                        <svg class="ui-8" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-9" d="m13.62 38.11 14.36-29.35c.62-1.18 2.08-1.64 3.26-1.02l2.44 1.28c1.18.62 1.63 2.08 1.01 3.26l-12.63 25.83">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m10.53 44.41-2.27 4.65 6.72 3.53 3.89-7.95">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m34.04 13.52-6.68-3.5">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m14.97 52.59-6.35 3.95-.36-7.48">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m29.1 23.7 2.33 1.02c.82.36 1.53.9 2.1 1.59l3.54 4.34c1.06 1.3 2.64 2.05 4.31 2.05h2.83">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m27.36 38.11h-16.36c-1.74 0-3.15 1.41-3.15 3.15v.04c0 1.81 1.52 3.24 3.33 3.14 3.18-.16 7.58-.36 9.92.89 4.94 2.64 5.91 4.8 12.32 4.8h11.28">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m21.58 21.82-2.91-.05c-2.32 0-4.43 1.38-5.35 3.51l-8.66 15.53c-1.11 2.27-.13 5.01 2.17 6.07l2.03.94">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m56.32 51.74h-8.71c-1.92 0-3.47-1.55-3.47-3.47v-14.58c0-1.92 1.55-3.47 3.47-3.47h8.71c1.92 0 3.47 1.55 3.47 3.47v14.58c.01 1.91-1.55 3.47-3.47 3.47z">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m44.21 40.98h7.76">
                                                                                            </path>
                                                                                        </svg>
                                                                                    </div>
                                                                                    <div class="ui-336">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-129">AP
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-420">
                                                                        <div class="ui-0">
                                                                            <div class="ui-131">
                                                                                <div class="ui-0">A/c Deluxe Villa
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-55">
                                                                        <div class="ui-236">
                                                                            <p class="ui-239">12:00 hrs
                                                                            </p>-
                                                                            <p class="ui-239">11:00 hrs
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-55">
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-0">6-12yo
                                                                    </div>
                                                                </td>
                                                                <td class="ui-63">
                                                                    <div class="ui-0">
                                                                        <p class="ui-138">N/A
                                                                        </p>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="ui-38">
                                                                <td class="ui-43">
                                                                    <div class="ui-119"><a class="ui-47" href="#preview">
                                                                        <div class="ui-411">
                                                                            <svg class="ui-412" viewBox="0 0 24 24" fill="currentColor">
                                                                                <path class="ui-413" d="M5.252 12.742h15.181a.51.51 0 01.394.173.64.64 0 01.173.393v3.937h-2.252v-2.252H5.252v2.252H3V6.568a.56.56 0 01.173-.41.49.49 0 01.394-.157h1.118c.158 0 .289.053.394.158a.61.61 0 01.173.41v6.173zm5.055-2.804c0-.62-.22-1.15-.661-1.59a2.169 2.169 0 00-1.59-.662c-.62 0-1.15.22-1.591.662a2.11 2.11 0 00-.646 1.59c.01.62.226 1.15.646 1.59.42.442.95.662 1.59.662.64 0 1.17-.22 1.59-.661.42-.441.641-.971.662-1.59zM21 12.19v-.567c0-.934-.33-1.732-.992-2.393-.662-.662-1.454-.987-2.378-.977h-6.19a.534.534 0 00-.393.158.593.593 0 00-.173.393v3.386H21z">
                                                                                </path>
                                                                            </svg>
                                                                        </div></a>
                                                                        <div class="ui-55"><a class="ui-47" href="#preview">
                                                                            <div class="ui-47">Kd Hotel
                                                                            </div></a>
                                                                            <div class="ui-138">
                                                                                <div class="ui-414">
                                                                                    <div class="ui-415">
                                                                                        <div class="ui-416">Agra
                                                                                        </div>
                                                                                        <p class="ui-138">•
                                                                                        </p>
                                                                                        <div class="ui-417">3 
                                                                                            <div class="ui-138">
                                                                                                <svg class="ui-418" viewBox="0 0 20 20" fill="currentColor">
                                                                                                    <path class="ui-419" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                        </div>
                                                                                        <p class="ui-138">•
                                                                                        </p>
                                                                                        <svg class="ui-8" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-9" d="m13.62 38.11 14.36-29.35c.62-1.18 2.08-1.64 3.26-1.02l2.44 1.28c1.18.62 1.63 2.08 1.01 3.26l-12.63 25.83">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m10.53 44.41-2.27 4.65 6.72 3.53 3.89-7.95">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m34.04 13.52-6.68-3.5">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m14.97 52.59-6.35 3.95-.36-7.48">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m29.1 23.7 2.33 1.02c.82.36 1.53.9 2.1 1.59l3.54 4.34c1.06 1.3 2.64 2.05 4.31 2.05h2.83">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m27.36 38.11h-16.36c-1.74 0-3.15 1.41-3.15 3.15v.04c0 1.81 1.52 3.24 3.33 3.14 3.18-.16 7.58-.36 9.92.89 4.94 2.64 5.91 4.8 12.32 4.8h11.28">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m21.58 21.82-2.91-.05c-2.32 0-4.43 1.38-5.35 3.51l-8.66 15.53c-1.11 2.27-.13 5.01 2.17 6.07l2.03.94">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m56.32 51.74h-8.71c-1.92 0-3.47-1.55-3.47-3.47v-14.58c0-1.92 1.55-3.47 3.47-3.47h8.71c1.92 0 3.47 1.55 3.47 3.47v14.58c.01 1.91-1.55 3.47-3.47 3.47z">
                                                                                            </path>
                                                                                            <path class="ui-9" d="m44.21 40.98h7.76">
                                                                                            </path>
                                                                                        </svg>
                                                                                    </div>
                                                                                    <div class="ui-336">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-129">CP • MAP
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-420">
                                                                        <div class="ui-0">
                                                                            <div class="ui-131">
                                                                                <div class="ui-0">A/c Deluxe Villa
                                                                                </div>
                                                                                <div class="ui-0">Deluxe [[Standard 2PAX]]
                                                                                </div>
                                                                            </div>
                                                                            <div class="ui-0">
                                                                                <p class="ui-326">View More
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-55">
                                                                        <div class="ui-236">
                                                                            <p class="ui-239">12:00 hrs
                                                                            </p>-
                                                                            <p class="ui-239">11:00 hrs
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-55">
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-0">6-12yo
                                                                    </div>
                                                                </td>
                                                                <td class="ui-63">
                                                                    <div class="ui-0">
                                                                        <p class="ui-138">N/A
                                                                        </p>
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
