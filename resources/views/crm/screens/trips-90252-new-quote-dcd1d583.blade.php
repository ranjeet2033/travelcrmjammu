@extends('layouts.travelcrm')

@section('title', 'Create Quote')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-514">
                <div class="ui-515">
                    <nav class="ui-25">
                        <div class="ui-209"><a class="ui-516" href="{{ url('/screens/trips-90252.html') }}">
                            <svg class="ui-517" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path class="ui-98" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                </path>
                            </svg></a>
                            <h1 class="ui-187">New Quote
                            </h1>
                        </div>
                        <div class="ui-0">
                            <div class="ui-518"><a class="ui-138" href="{{ url('/screens/trips.html') }}">Trips</a>
                                <div class="ui-138">
                                    <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-9" d="M19 9l-7 7-7-7">
                                        </path>
                                    </svg>
                                </div><a class="ui-138" href="{{ url('/screens/trips-90252.html') }}">90252 • Sembark Tech Pvt. Ltd. (Aditya Anand) • ANDAMAN • leadstacmecorp@gmail.com-7792@leadstacmecorp</a>
                                <div class="ui-138">
                                    <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-9" d="M19 9l-7 7-7-7">
                                        </path>
                                    </svg>
                                </div><a class="ui-138" href="#preview">Create Quote</a>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
            <div class="ui-0">
                <div class="ui-0">
                    <div class="ui-0"><a class="ui-854" title="Tasks &amp; Comments" href="#preview" role="button">
                        <svg class="ui-855" viewBox="96 96 448 448">
                            <path class="ui-856" d="M160 96H480C515.3 96 544 124.7 544 160V373.5L373.5 544H160C124.7 544 96 515.3 96 480V160C96 124.7 124.7 96 160 96Z" fill="currentColor">
                            </path>
                        </svg></a>
                    </div>
                    <div class="ui-358">
                        <div class="ui-23">
                            <div class="ui-44">
                                <h3 class="ui-3">Basic Details
                                </h3>
                                <p class="ui-138">Please review basic details for this quote. You can edit these details to provide a quote with different configuration, without changing the trip details.
                                </p>
                            </div>
                            <div class="ui-202">
                                <div class="ui-857">
                                    <div class="ui-0">
                                        <div class="ui-0">
                                            <div class="ui-601">
                                                <div class="ui-495">
                                                    <div class="ui-131">
                                                        <div class="ui-26">Destination
                                                        </div>
                                                        <p class="ui-858">Andaman
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="ui-495">
                                                    <div class="ui-131">
                                                        <div class="ui-26">Start Date
                                                        </div>
                                                        <p class="ui-858">19 Dec, 2026
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="ui-495">
                                                    <div class="ui-131">
                                                        <div class="ui-26">Duration
                                                        </div>
                                                        <p class="ui-858">4 Nights, 5 Days
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="ui-495">
                                                    <div class="ui-131">
                                                        <div class="ui-26">Pax
                                                        </div>
                                                        <p class="ui-858">4 Adults
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-0"><a class="ui-32" href="#preview" role="button">Edit Basic Details</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="ui-131">
                                    <div class="ui-528"><label class="ui-137">Costing Method</label>
                                    </div>
                                    <select class="ui-859">
                                        <option class="ui-75">Combined 
                                        </option>
                                        <option class="ui-75">Item Wise 
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ui-483">
                        <div class="ui-860">
                            <div class="ui-22">
                                <div class="ui-77">
                                    <header class="ui-119">
                                        <div class="ui-0">
                                            <div class="ui-861">
                                                <svg class="ui-862" viewBox="0 0 24 24" fill="currentColor">
                                                    <path class="ui-863" d="M5.252 12.742h15.181a.51.51 0 01.394.173.64.64 0 01.173.393v3.937h-2.252v-2.252H5.252v2.252H3V6.568a.56.56 0 01.173-.41.49.49 0 01.394-.157h1.118c.158 0 .289.053.394.158a.61.61 0 01.173.41v6.173zm5.055-2.804c0-.62-.22-1.15-.661-1.59a2.169 2.169 0 00-1.59-.662c-.62 0-1.15.22-1.591.662a2.11 2.11 0 00-.646 1.59c.01.62.226 1.15.646 1.59.42.442.95.662 1.59.662.64 0 1.17-.22 1.59-.661.42-.441.641-.971.662-1.59zM21 12.19v-.567c0-.934-.33-1.732-.992-2.393-.662-.662-1.454-.987-2.378-.977h-6.19a.534.534 0 00-.393.158.593.593 0 00-.173.393v3.386H21z">
                                                    </path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ui-131">
                                            <h4 class="ui-3">Hotels
                                            </h4>
                                            <p class="ui-138">Please add hotels details (if included in package) with services provided for each hotels and the selling cost price.
                                            </p>
                                            <p class="ui-51">
                                                <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path class="ui-54" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                                    </path>
                                                </svg> Tip: To speed up the process of adding multiple hotels, use <strong class="ui-864">Next Night</strong> or <strong class="ui-864">Duplicate</strong> actions.
                                            </p>
                                        </div>
                                    </header>
                                </div>
                                <div class="ui-865">
                                    <div class="ui-22">
                                        <div class="ui-77">
                                            <div class="ui-55">
                                                <div class="ui-0">
                                                    <section class="ui-0">
                                                        <div class="ui-0">
                                                            <div class="ui-866">
                                                                <div class="ui-556">
                                                                    <div class="ui-557">
                                                                        <div class="ui-867">
                                                                            <div class="ui-0">
                                                                                <div class="ui-484">
                                                                                    <div class="ui-868">
                                                                                        <div class="ui-0">
                                                                                            <div class="ui-484">
                                                                                                <div class="ui-495">
                                                                                                    <div class="ui-131">
                                                                                                        <div class="ui-528"><label class="ui-137">Stay Nights</label>
                                                                                                        </div>
                                                                                                        <div class="ui-0">
                                                                                                            <div class="ui-1"><input class="ui-869" placeholder="Select night(s)..." type="search">
                                                                                                            </div>
                                                                                                            <ul class="ui-870">
                                                                                                                <li class="ui-871" title="Click to unselect">
                                                                                                                    <div class="ui-872"><input class="ui-873" type="checkbox">
                                                                                                                        <div class="ui-874">1st N (Sat 19 Dec)
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </li>
                                                                                                                <li class="ui-871" title="Click to unselect">
                                                                                                                    <div class="ui-872"><input class="ui-873" type="checkbox">
                                                                                                                        <div class="ui-874">2nd N (Sun 20 Dec)
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </li>
                                                                                                                <li class="ui-871" title="Click to unselect">
                                                                                                                    <div class="ui-872"><input class="ui-873" type="checkbox">
                                                                                                                        <div class="ui-874">3rd N (Mon 21 Dec)
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </li>
                                                                                                                <li class="ui-871" title="Click to unselect">
                                                                                                                    <div class="ui-872"><input class="ui-873" type="checkbox">
                                                                                                                        <div class="ui-874">4th N (Tue 22 Dec)
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </li>
                                                                                                            </ul>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-875">
                                                                                                    <div class="ui-219">
                                                                                                        <div class="ui-5">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Hotel</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-876" placeholder="Type to search..." type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <p class="ui-51">Neil Island<span class="ui-253">•</span>4 Star<span class="ui-253">•</span>
                                                                                                                    <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                        <path class="ui-54" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                                        </path>
                                                                                                                        <path class="ui-54" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                                        </path>
                                                                                                                        <path class="ui-54" d="M2 15h10">
                                                                                                                        </path>
                                                                                                                        <path class="ui-54" d="m9 18 3-3-3-3">
                                                                                                                        </path>
                                                                                                                    </svg>
                                                                                                                </p>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-131">
                                                                                                            <p class="ui-0"> 
                                                                                                            </p><a class="ui-72" href="#preview" role="button">
                                                                                                            <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                <path class="ui-34" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                                                                                                                </path>
                                                                                                            </svg></a>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-495">
                                                                                                    <div class="ui-131">
                                                                                                        <div class="ui-528"><label class="ui-137">Meal Plan</label>
                                                                                                        </div>
                                                                                                        <div class="ui-0">
                                                                                                            <div class="ui-1"><input class="ui-876" placeholder="Type to search..." type="search">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-495">
                                                                                                    <div class="ui-131">
                                                                                                        <div class="ui-528"><label class="ui-137">Room Type</label>
                                                                                                            <div class="ui-51">(<a class="ui-877" href="#preview" role="button">
                                                                                                                <svg class="ui-261" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                                    <path class="ui-262" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                    </path>
                                                                                                                </svg></a>)
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-0">
                                                                                                            <div class="ui-1"><input class="ui-869" placeholder="Type to search..." type="search">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ui-868">
                                                                                        <div class="ui-484">
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-528"><label class="ui-137">Pax/room</label>
                                                                                                    <div class="ui-51">(WoEB)
                                                                                                    </div>
                                                                                                </div><input class="ui-878" placeholder="2" type="number">
                                                                                            </div>
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-528"><label class="ui-137">No. of rooms</label>
                                                                                                </div><input class="ui-541" type="number">
                                                                                                <div class="ui-51">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-528"><label class="ui-137">AWEB</label>
                                                                                                </div><input class="ui-879" type="number">
                                                                                            </div>
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-528"><label class="ui-137">CWEB</label>
                                                                                                </div><input class="ui-879" type="number">
                                                                                            </div>
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-528"><label class="ui-137">CNB</label>
                                                                                                </div><input class="ui-879" type="number">
                                                                                            </div>
                                                                                            <div class="ui-131" title="Complimentary Child Age">
                                                                                                <p class="ui-137">Comp Child
                                                                                                </p>
                                                                                                <div class="ui-691"><b class="ui-678">Upto 5y</b> (0C)
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="ui-880">
                                                                                <div class="ui-22">
                                                                                </div>
                                                                            </div>
                                                                            <div class="ui-881">
                                                                            </div>
                                                                            <div class="ui-191"><a class="ui-128" href="#preview" role="button">Add Similar Hotels</a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-882">
                                                                            <div class="ui-143">
                                                                                <div class="ui-55">
                                                                                    <div class="ui-202">
                                                                                        <p class="ui-187">Prices
                                                                                        </p>
                                                                                        <div class="ui-209"><a class="ui-492" title="Add Comments" href="#preview" role="button">
                                                                                            <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                <path class="ui-29" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                </path>
                                                                                            </svg></a><a class="ui-584" title="Refresh Prices" href="#preview" role="button">
                                                                                            <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ui-35">
                                                                                        <table class="ui-36">
                                                                                            <thead class="ui-37">
                                                                                                <tr class="ui-38">
                                                                                                    <th class="ui-39">Date
                                                                                                    </th>
                                                                                                    <th class="ui-883">
                                                                                                        <div class="ui-884">
                                                                                                            <p class="ui-885">Rate
                                                                                                            </p>
                                                                                                            <p class="ui-886"><span class="ui-887" title="INR 76,000"><sup class="ui-888">INR</sup>76,000</span>
                                                                                                            </p>
                                                                                                        </div>
                                                                                                    </th>
                                                                                                    <th class="ui-40">
                                                                                                    </th>
                                                                                                    <th class="ui-41">
                                                                                                        <div class="ui-889">
                                                                                                            <p class="ui-424">Given
                                                                                                            </p>
                                                                                                            <p class="ui-890"><span class="ui-891" title="INR 76,000"><sup class="ui-892">INR</sup>76,000</span>
                                                                                                            </p>
                                                                                                        </div>
                                                                                                    </th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody class="ui-42">
                                                                                                <tr class="ui-38">
                                                                                                    <td class="ui-43">
                                                                                                        <div class="ui-55">
                                                                                                            <div class="ui-398">19 Dec
                                                                                                            </div>
                                                                                                            <div class="ui-893">Saturday
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td class="ui-894"><span class="ui-13"><span class="ui-13" title="9,500 x 2 Room"><sup class="ui-895">INR</sup>19,000</span></span>
                                                                                                    </td>
                                                                                                    <td class="ui-49"><a class="ui-146" title="Match with Rate" href="#preview" role="button">
                                                                                                        <svg class="ui-28" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                                                            <path class="ui-29" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            </path>
                                                                                                        </svg></a>
                                                                                                    </td>
                                                                                                    <td class="ui-63">
                                                                                                        <div class="ui-0"><a class="ui-145" href="#preview" role="button">
                                                                                                            <div class="ui-896"><span class="ui-897" title="9,500 x 2 Room"><sup class="ui-898">INR</sup>19,000</span>
                                                                                                            </div></a>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                </tr>
                                                                                                <tr class="ui-38">
                                                                                                    <td class="ui-43">
                                                                                                        <div class="ui-55">
                                                                                                            <div class="ui-398">20 Dec
                                                                                                            </div>
                                                                                                            <div class="ui-893">Sunday
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td class="ui-894"><span class="ui-13"><span class="ui-13" title="9,500 x 2 Room"><sup class="ui-895">INR</sup>19,000</span></span>
                                                                                                    </td>
                                                                                                    <td class="ui-49"><a class="ui-146" title="Match with Rate" href="#preview" role="button">
                                                                                                        <svg class="ui-28" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                                                            <path class="ui-29" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            </path>
                                                                                                        </svg></a>
                                                                                                    </td>
                                                                                                    <td class="ui-63">
                                                                                                        <div class="ui-0"><a class="ui-145" href="#preview" role="button">
                                                                                                            <div class="ui-896"><span class="ui-897" title="9,500 x 2 Room"><sup class="ui-898">INR</sup>19,000</span>
                                                                                                            </div></a>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                </tr>
                                                                                                <tr class="ui-38">
                                                                                                    <td class="ui-43">
                                                                                                        <div class="ui-55">
                                                                                                            <div class="ui-398">21 Dec
                                                                                                            </div>
                                                                                                            <div class="ui-893">Monday
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td class="ui-894"><span class="ui-13"><span class="ui-13" title="9,500 x 2 Room"><sup class="ui-895">INR</sup>19,000</span></span>
                                                                                                    </td>
                                                                                                    <td class="ui-49"><a class="ui-146" title="Match with Rate" href="#preview" role="button">
                                                                                                        <svg class="ui-28" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                                                            <path class="ui-29" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            </path>
                                                                                                        </svg></a>
                                                                                                    </td>
                                                                                                    <td class="ui-63">
                                                                                                        <div class="ui-0"><a class="ui-145" href="#preview" role="button">
                                                                                                            <div class="ui-896"><span class="ui-897" title="9,500 x 2 Room"><sup class="ui-898">INR</sup>19,000</span>
                                                                                                            </div></a>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                </tr>
                                                                                                <tr class="ui-38">
                                                                                                    <td class="ui-340">
                                                                                                        <div class="ui-55">
                                                                                                            <div class="ui-398">22 Dec
                                                                                                            </div>
                                                                                                            <div class="ui-893">Tuesday
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                    <td class="ui-894"><span class="ui-13"><span class="ui-13" title="9,500 x 2 Room"><sup class="ui-895">INR</sup>19,000</span></span>
                                                                                                    </td>
                                                                                                    <td class="ui-49"><a class="ui-146" title="Match with Rate" href="#preview" role="button">
                                                                                                        <svg class="ui-28" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                                                            <path class="ui-29" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            </path>
                                                                                                        </svg></a>
                                                                                                    </td>
                                                                                                    <td class="ui-341">
                                                                                                        <div class="ui-0"><a class="ui-145" href="#preview" role="button">
                                                                                                            <div class="ui-896"><span class="ui-897" title="9,500 x 2 Room"><sup class="ui-898">INR</sup>19,000</span>
                                                                                                            </div></a>
                                                                                                        </div>
                                                                                                    </td>
                                                                                                </tr>
                                                                                            </tbody>
                                                                                        </table>
                                                                                    </div>
                                                                                </div>
                                                                            </div><hr class="ui-777">
                                                                            <div class="ui-899"><a class="ui-145" href="#preview" role="button">
                                                                                <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-34" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                                                    </path>
                                                                                </svg> Duplicate</a><a class="ui-492" href="#preview" role="button">
                                                                                <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-29" d="M6 18L18 6M6 6l12 12">
                                                                                    </path>
                                                                                </svg> Remove</a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="ui-900"><a class="ui-901" href="#preview" role="button">Get Prices</a>
                                                        </div>
                                                    </section>
                                                </div><hr class="ui-777">
                                                <div class="ui-22">
                                                    <div class="ui-131">
                                                        <h5 class="ui-187">Any special inclusions in hotels
                                                        </h5>
                                                        <p class="ui-138">Add any extra services for hotels e.g. special dinner, honeymoon cake etc.
                                                        </p>
                                                    </div>
                                                    <section class="ui-0">
                                                        <div class="ui-22">
                                                            <div class="ui-0"><a class="ui-128" href="#preview" role="button">
                                                                <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                    <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                    </path>
                                                                </svg> Add Service</a>
                                                            </div>
                                                        </div>
                                                        <div class="ui-902"><a class="ui-901" href="#preview" role="button">Get Prices</a>
                                                        </div>
                                                    </section>
                                                </div>
                                                <footer class="ui-64">
                                                    <div class="ui-903">Accommodations Total: <span class="ui-904" title="INR 76,000"><sup class="ui-905">INR</sup>76,000</span>
                                                    </div>
                                                </footer>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ui-906">
                            <div class="ui-55">
                                <div class="ui-22">
                                    <header class="ui-119">
                                        <div class="ui-0">
                                            <div class="ui-861">
                                                <svg class="ui-862" viewBox="0 0 24 24" fill="currentColor">
                                                    <path class="ui-863" d="M7.495 15.034c0-.354-.147-.656-.441-.904a1.576 1.576 0 00-1.05-.372c-.407 0-.764.124-1.072.372-.308.248-.455.55-.44.904.013.354.16.65.44.886s.637.36 1.071.372c.435.012.785-.112 1.05-.372.267-.26.414-.555.442-.886zm12.014 0c0-.354-.147-.656-.441-.904a1.606 1.606 0 00-1.072-.372c-.42 0-.77.124-1.05.372s-.427.55-.44.904c-.015.354.132.65.44.886s.658.36 1.05.372c.393.012.75-.112 1.072-.372.322-.26.469-.555.44-.886zm-.546-3.917l-.84-3.81a.644.644 0 00-.274-.372.809.809 0 00-.462-.142H6.613a.808.808 0 00-.462.142.644.644 0 00-.274.372l-.84 3.81c-.042.19.014.36.168.514a.77.77 0 00.567.23h12.456c.238 0 .427-.076.567-.23a.602.602 0 00.168-.514zm-2.647-6.06a.428.428 0 00-.168-.337.599.599 0 00-.399-.142H8.251a.599.599 0 00-.4.142.428.428 0 00-.167.337c0 .13.056.242.168.336a.599.599 0 00.399.142h7.498a.599.599 0 00.4-.142.428.428 0 00.167-.336zM21 12.234v5.954h-1.491v1.276c0 .343-.147.638-.441.887-.294.248-.651.372-1.072.372-.42 0-.77-.124-1.05-.372-.28-.249-.427-.544-.44-.887v-1.276H7.494v1.276c0 .343-.147.638-.441.887a1.576 1.576 0 01-1.05.372c-.407 0-.764-.124-1.072-.372-.308-.249-.455-.544-.44-.887v-1.276H3v-5.954c0-.744.098-1.483.294-2.215l1.197-4.484c.084-.52.47-.975 1.155-1.364.687-.39 1.583-.68 2.689-.869a23.015 23.015 0 013.675-.301c1.345-.012 2.563.089 3.655.301 1.092.213 1.988.502 2.689.869.7.366 1.085.82 1.155 1.364l1.218 4.484c.182.673.273 1.412.273 2.215z">
                                                    </path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ui-131">
                                            <h4 class="ui-3">Transports and Activities
                                            </h4>
                                            <p class="ui-138">Please add the transportation services and Activites (if included) details and the selling cost price for each service.
                                            </p>
                                            <p class="ui-51">
                                                <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path class="ui-54" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                                    </path>
                                                </svg> Tip: To speed up the process of adding multiple services, use <strong class="ui-864">Next Day</strong> or <strong class="ui-864">Duplicate</strong> actions.
                                            </p>
                                        </div>
                                    </header>
                                    <div class="ui-0">
                                        <section class="ui-0">
                                            <div class="ui-907">
                                                <div class="ui-908">
                                                    <div class="ui-0">
                                                        <div class="ui-0">
                                                            <div class="ui-25"><label class="ui-909"><input class="ui-237" type="checkbox"><span class="ui-137">Same Cab Type for All</span></label><a class="ui-151" title="Selected cab types. Click to Edit" href="#preview" role="button">
                                                                <p class="ui-897">1-Innova
                                                                </p>
                                                                <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                    <path class="ui-34" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                    </path>
                                                                </svg></a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="ui-0">
                                                        <div class="ui-131">
                                                            <div class="ui-119">
                                                                <div class="ui-0"><input class="ui-910" type="checkbox">
                                                                </div>
                                                                <div class="ui-131">
                                                                    <div class="ui-119"><label class="ui-137">Add Prices at Once</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ui-22">
                                                <div class="ui-866">
                                                    <div class="ui-643">
                                                        <div class="ui-0">
                                                            <div class="ui-911">
                                                                <div class="ui-0">
                                                                    <div class="ui-131">
                                                                        <div class="ui-528"><label class="ui-137">Days</label>
                                                                        </div>
                                                                        <div class="ui-0">
                                                                            <div class="ui-1"><input class="ui-912" placeholder="Select day(s)..." type="search">
                                                                            </div>
                                                                            <ul class="ui-870">
                                                                                <li class="ui-871" title="Click to unselect">
                                                                                    <div class="ui-872"><input class="ui-873" type="checkbox">
                                                                                        <div class="ui-874">1st Day (Sat 19 Dec)
                                                                                        </div>
                                                                                    </div>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="ui-5">
                                                            <div class="ui-22">
                                                                <div class="ui-0">
                                                                    <div class="ui-131">
                                                                        <div class="ui-15">
                                                                            <div class="ui-913">
                                                                                <svg class="ui-914" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-915" d="M10 2h4">
                                                                                    </path>
                                                                                    <path class="ui-915" d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M7 14h.01">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M17 14h.01">
                                                                                    </path>
                                                                                    <rect class="ui-915" x="3" y="10">
                                                                                    </rect>
                                                                                    <path class="ui-915" d="M5 18v2">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M19 18v2">
                                                                                    </path>
                                                                                </svg> Transport Service
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-916">
                                                                            <div class="ui-0">
                                                                                <div class="ui-917">
                                                                                    <div class="ui-918">
                                                                                        <div class="ui-919">
                                                                                            <div class="ui-0">
                                                                                                <div class="ui-920">
                                                                                                    <div class="ui-921">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-528"><label class="ui-137">Service Locations</label>
                                                                                                            </div>
                                                                                                            <div class="ui-0">
                                                                                                                <div class="ui-1"><input class="ui-922" placeholder="Type to search..." type="search">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-495">
                                                                                                        <div class="ui-119">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Service Type</label>
                                                                                                                    <div class="ui-51">(<a class="ui-877" href="#preview" role="button">
                                                                                                                        <svg class="ui-261" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                                            <path class="ui-262" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                            </path>
                                                                                                                        </svg></a>)
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-534" placeholder="Type to search..." type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="ui-51">
                                                                                                                    <div class="ui-923">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="ui-924">
                                                                                                                <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                    <path class="ui-98" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="M2 15h10">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="m9 18 3-3-3-3">
                                                                                                                    </path>
                                                                                                                </svg>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-925">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Start Time</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-926" placeholder="14:00" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Duration (Mins)</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-926" placeholder="60 Mins" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ui-927">
                                                                                        <div class="ui-273">
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-755">
                                                                                                    <p class="ui-137">Transportation and Prices - Saturday, 19 Dec
                                                                                                    </p>
                                                                                                    <div class="ui-25"><a class="ui-584" href="#preview" role="button">
                                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                            <path class="ui-29" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            </path>
                                                                                                        </svg> Comments</a><a class="ui-584" title="Refresh Prices" href="#preview" role="button">
                                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                                                                            </path>
                                                                                                        </svg></a>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-143">
                                                                                                    <table class="ui-36">
                                                                                                        <thead class="ui-37">
                                                                                                            <tr class="ui-38">
                                                                                                                <th class="ui-322">Transportation
                                                                                                                </th>
                                                                                                                <th class="ui-323">Rate
                                                                                                                </th>
                                                                                                                <th class="ui-324">Given
                                                                                                                </th>
                                                                                                            </tr>
                                                                                                        </thead>
                                                                                                        <tbody class="ui-42">
                                                                                                            <tr class="ui-38">
                                                                                                                <td class="ui-340">
                                                                                                                    <p class="ui-0">1 - Innova
                                                                                                                    </p>
                                                                                                                </td>
                                                                                                                <td class="ui-49"><span class="ui-98" title="INR 1,000"><sup class="ui-473">INR</sup>1,000</span>
                                                                                                                </td>
                                                                                                                <td class="ui-341">
                                                                                                                    <div class="ui-131"><input class="ui-928" placeholder="1" type="number">
                                                                                                                        <div class="ui-51">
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
                                                                            <div class="ui-929">
                                                                                <div class="ui-22">
                                                                                    <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                        <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-34" d="M6 18L18 6M6 6l12 12">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                    <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                        <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-34" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-0">
                                                                    <div class="ui-143">
                                                                        <div class="ui-15">
                                                                            <div class="ui-913">
                                                                                <svg class="ui-914" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                                                    <path class="ui-915" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" stroke-linecap="round" stroke-linejoin="round">
                                                                                    </path>
                                                                                </svg> Activity/Ticket
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-930">
                                                                            <div class="ui-931">
                                                                                <div class="ui-932">
                                                                                    <div class="ui-932">
                                                                                        <div class="ui-629">
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-528"><label class="ui-137">Name</label>
                                                                                                </div>
                                                                                                <div class="ui-0">
                                                                                                    <div class="ui-1"><input class="ui-529" placeholder="Type to search..." type="search">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-51">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-484">
                                                                                                <div class="ui-119">
                                                                                                    <div class="ui-131">
                                                                                                        <div class="ui-528"><label class="ui-137">Ticket/Package Type</label>
                                                                                                            <div class="ui-51">(<a class="ui-877" href="#preview" role="button">
                                                                                                                <svg class="ui-261" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                                    <path class="ui-262" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                    </path>
                                                                                                                </svg></a>)
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-0">
                                                                                                            <div class="ui-1"><input class="ui-534" placeholder="Type to search..." type="search">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-51">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-924">
                                                                                                        <svg class="ui-193" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-98" d="m13.62 38.11 14.36-29.35c.62-1.18 2.08-1.64 3.26-1.02l2.44 1.28c1.18.62 1.63 2.08 1.01 3.26l-12.63 25.83">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m10.53 44.41-2.27 4.65 6.72 3.53 3.89-7.95">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m34.04 13.52-6.68-3.5">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m14.97 52.59-6.35 3.95-.36-7.48">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m29.1 23.7 2.33 1.02c.82.36 1.53.9 2.1 1.59l3.54 4.34c1.06 1.3 2.64 2.05 4.31 2.05h2.83">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m27.36 38.11h-16.36c-1.74 0-3.15 1.41-3.15 3.15v.04c0 1.81 1.52 3.24 3.33 3.14 3.18-.16 7.58-.36 9.92.89 4.94 2.64 5.91 4.8 12.32 4.8h11.28">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m21.58 21.82-2.91-.05c-2.32 0-4.43 1.38-5.35 3.51l-8.66 15.53c-1.11 2.27-.13 5.01 2.17 6.07l2.03.94">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m56.32 51.74h-8.71c-1.92 0-3.47-1.55-3.47-3.47v-14.58c0-1.92 1.55-3.47 3.47-3.47h8.71c1.92 0 3.47 1.55 3.47 3.47v14.58c.01 1.91-1.55 3.47-3.47 3.47z">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m44.21 40.98h7.76">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-321">
                                                                                                    <div class="ui-0">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-528"><label class="ui-137">Slot</label>
                                                                                                            </div>
                                                                                                            <div class="ui-0">
                                                                                                                <div class="ui-1"><input class="ui-933" placeholder="14:00" type="search">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-321">
                                                                                                        <div class="ui-0">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Duration</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-933" placeholder="60 Mins" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="ui-131">
                                                                                            <div class="ui-24">
                                                                                                <p class="ui-137">Tickets and Prices - Saturday, 19 Dec
                                                                                                </p>
                                                                                                <div class="ui-25">
                                                                                                    <div class="ui-236" title="Free of Cost">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-119">
                                                                                                                <div class="ui-0"><input class="ui-934" type="checkbox">
                                                                                                                </div>
                                                                                                                <div class="ui-131">
                                                                                                                    <div class="ui-119"><label class="ui-137">FOC</label>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div><a class="ui-584" href="#preview" role="button">
                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                        <path class="ui-29" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                        </path>
                                                                                                    </svg> Comments</a><a class="ui-584" title="Refresh Prices" href="#preview" role="button">
                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                        <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                                                                        </path>
                                                                                                    </svg></a>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-143">
                                                                                                <table class="ui-36">
                                                                                                    <thead class="ui-37">
                                                                                                        <tr class="ui-38">
                                                                                                            <th class="ui-322">
                                                                                                                <div class="ui-935">
                                                                                                                    <p class="ui-137">Type
                                                                                                                    </p><a class="ui-27" title="Add More Ticket Types for this Activity" href="#preview" role="button">
                                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                        <path class="ui-29" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                                                                        </path>
                                                                                                                    </svg></a>
                                                                                                                </div>
                                                                                                            </th>
                                                                                                            <th class="ui-323">Qty.
                                                                                                            </th>
                                                                                                            <th class="ui-323">Rate
                                                                                                            </th>
                                                                                                            <th class="ui-323">Given
                                                                                                            </th>
                                                                                                            <th class="ui-324">
                                                                                                            </th>
                                                                                                        </tr>
                                                                                                    </thead>
                                                                                                    <tbody class="ui-42">
                                                                                                        <tr class="ui-38">
                                                                                                            <td class="ui-340">
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-131">
                                                                                                                        <div class="ui-0">
                                                                                                                            <div class="ui-1"><input class="ui-936" placeholder="Type to search..." type="search">
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-49">
                                                                                                                <div class="ui-131"><input class="ui-937" placeholder="1" type="number">
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-49">
                                                                                                                <div class="ui-0"><span class="ui-938">
                                                                                                                    <div class="ui-939">
                                                                                                                        <div class="ui-940">
                                                                                                                            <div class="ui-941"><label class="ui-942">INR</label>
                                                                                                                                <div class="ui-943" title="Select options">
                                                                                                                                    <select class="ui-944">
                                                                                                                                        <option class="ui-945">INR
                                                                                                                                        </option>
                                                                                                                                        <option class="ui-945">USD
                                                                                                                                        </option>
                                                                                                                                        <option class="ui-945">EUR
                                                                                                                                        </option>
                                                                                                                                        <option class="ui-945">THB
                                                                                                                                        </option>
                                                                                                                                    </select>
                                                                                                                                </div>
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div></span><span class="ui-946" title="Not Available">N/A</span>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-49">
                                                                                                                <div class="ui-131"><input class="ui-928" placeholder="1" type="number">
                                                                                                                    <div class="ui-51">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-341">
                                                                                                                <div class="ui-0"><a class="ui-31" href="#preview" role="button">
                                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                        <path class="ui-29" d="M6 18L18 6M6 6l12 12">
                                                                                                                        </path>
                                                                                                                    </svg></a>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                    </tbody>
                                                                                                </table>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-947">
                                                                                    <div class="ui-22">
                                                                                        <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                            <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-34" d="M6 18L18 6M6 6l12 12">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                        <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                            <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-34" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-321"><a class="ui-491" href="#preview" role="button">
                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                        </path>
                                                                    </svg> Transport Service</a><a class="ui-491" href="#preview" role="button">
                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                        </path>
                                                                    </svg> Activity/Ticket</a><a class="ui-491" href="#preview" role="button">
                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path class="ui-34" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4">
                                                                        </path>
                                                                    </svg>Re-Order</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="ui-948"><a class="ui-492" href="#preview" role="button">
                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path class="ui-29" d="M6 18L18 6M6 6l12 12">
                                                            </path>
                                                        </svg> Remove</a>
                                                    </div>
                                                </div>
                                                <div class="ui-866">
                                                    <div class="ui-643">
                                                        <div class="ui-0">
                                                            <div class="ui-911">
                                                                <div class="ui-0">
                                                                    <div class="ui-131">
                                                                        <div class="ui-528"><label class="ui-137">Days</label>
                                                                        </div>
                                                                        <div class="ui-0">
                                                                            <div class="ui-1"><input class="ui-912" placeholder="Select day(s)..." type="search">
                                                                            </div>
                                                                            <ul class="ui-870">
                                                                                <li class="ui-871" title="Click to unselect">
                                                                                    <div class="ui-872"><input class="ui-873" type="checkbox">
                                                                                        <div class="ui-874">2nd Day (Sun 20 Dec)
                                                                                        </div>
                                                                                    </div>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="ui-5">
                                                            <div class="ui-22">
                                                                <div class="ui-0">
                                                                    <div class="ui-131">
                                                                        <div class="ui-15">
                                                                            <div class="ui-913">
                                                                                <svg class="ui-914" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-915" d="M10 2h4">
                                                                                    </path>
                                                                                    <path class="ui-915" d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M7 14h.01">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M17 14h.01">
                                                                                    </path>
                                                                                    <rect class="ui-915" x="3" y="10">
                                                                                    </rect>
                                                                                    <path class="ui-915" d="M5 18v2">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M19 18v2">
                                                                                    </path>
                                                                                </svg> Transport Service
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-916">
                                                                            <div class="ui-0">
                                                                                <div class="ui-917">
                                                                                    <div class="ui-918">
                                                                                        <div class="ui-919">
                                                                                            <div class="ui-0">
                                                                                                <div class="ui-920">
                                                                                                    <div class="ui-921">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-528"><label class="ui-137">Service Locations</label>
                                                                                                            </div>
                                                                                                            <div class="ui-0">
                                                                                                                <div class="ui-1"><input class="ui-922" placeholder="Type to search..." type="search">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-495">
                                                                                                        <div class="ui-119">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Service Type</label>
                                                                                                                    <div class="ui-51">(<a class="ui-877" href="#preview" role="button">
                                                                                                                        <svg class="ui-261" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                                            <path class="ui-262" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                            </path>
                                                                                                                        </svg></a>)
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-534" placeholder="Type to search..." type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="ui-51">
                                                                                                                    <div class="ui-923">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="ui-924">
                                                                                                                <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                    <path class="ui-98" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="M2 15h10">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="m9 18 3-3-3-3">
                                                                                                                    </path>
                                                                                                                </svg>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-925">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Start Time</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-926" placeholder="14:00" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Duration (Mins)</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-926" placeholder="60 Mins" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ui-927">
                                                                                        <div class="ui-273">
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-755">
                                                                                                    <p class="ui-137">Transportation and Prices - Sunday, 20 Dec
                                                                                                    </p>
                                                                                                    <div class="ui-25"><a class="ui-584" href="#preview" role="button">
                                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                            <path class="ui-29" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            </path>
                                                                                                        </svg> Comments</a><a class="ui-584" title="Refresh Prices" href="#preview" role="button">
                                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                                                                            </path>
                                                                                                        </svg></a>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-143">
                                                                                                    <table class="ui-36">
                                                                                                        <thead class="ui-37">
                                                                                                            <tr class="ui-38">
                                                                                                                <th class="ui-322">Transportation
                                                                                                                </th>
                                                                                                                <th class="ui-323">Rate
                                                                                                                </th>
                                                                                                                <th class="ui-324">Given
                                                                                                                </th>
                                                                                                            </tr>
                                                                                                        </thead>
                                                                                                        <tbody class="ui-42">
                                                                                                            <tr class="ui-38">
                                                                                                                <td class="ui-340">
                                                                                                                    <p class="ui-0">1 - Innova
                                                                                                                    </p>
                                                                                                                </td>
                                                                                                                <td class="ui-49"><span class="ui-98" title="INR 2,000"><sup class="ui-473">INR</sup>2,000</span>
                                                                                                                </td>
                                                                                                                <td class="ui-341">
                                                                                                                    <div class="ui-131"><input class="ui-928" placeholder="1" type="number">
                                                                                                                        <div class="ui-51">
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
                                                                            <div class="ui-929">
                                                                                <div class="ui-22">
                                                                                    <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                        <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-34" d="M6 18L18 6M6 6l12 12">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                    <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                        <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-34" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-321"><a class="ui-491" href="#preview" role="button">
                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                        </path>
                                                                    </svg> Transport Service</a><a class="ui-491" href="#preview" role="button">
                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                        </path>
                                                                    </svg> Activity/Ticket</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="ui-948"><a class="ui-492" href="#preview" role="button">
                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path class="ui-29" d="M6 18L18 6M6 6l12 12">
                                                            </path>
                                                        </svg> Remove</a>
                                                    </div>
                                                </div>
                                                <div class="ui-866">
                                                    <div class="ui-643">
                                                        <div class="ui-0">
                                                            <div class="ui-911">
                                                                <div class="ui-0">
                                                                    <div class="ui-131">
                                                                        <div class="ui-528"><label class="ui-137">Days</label>
                                                                        </div>
                                                                        <div class="ui-0">
                                                                            <div class="ui-1"><input class="ui-912" placeholder="Select day(s)..." type="search">
                                                                            </div>
                                                                            <ul class="ui-870">
                                                                                <li class="ui-871" title="Click to unselect">
                                                                                    <div class="ui-872"><input class="ui-873" type="checkbox">
                                                                                        <div class="ui-874">3rd Day (Mon 21 Dec)
                                                                                        </div>
                                                                                    </div>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="ui-5">
                                                            <div class="ui-22">
                                                                <div class="ui-0">
                                                                    <div class="ui-131">
                                                                        <div class="ui-15">
                                                                            <div class="ui-913">
                                                                                <svg class="ui-914" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-915" d="M10 2h4">
                                                                                    </path>
                                                                                    <path class="ui-915" d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M7 14h.01">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M17 14h.01">
                                                                                    </path>
                                                                                    <rect class="ui-915" x="3" y="10">
                                                                                    </rect>
                                                                                    <path class="ui-915" d="M5 18v2">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M19 18v2">
                                                                                    </path>
                                                                                </svg> Transport Service
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-916">
                                                                            <div class="ui-0">
                                                                                <div class="ui-917">
                                                                                    <div class="ui-918">
                                                                                        <div class="ui-919">
                                                                                            <div class="ui-0">
                                                                                                <div class="ui-920">
                                                                                                    <div class="ui-921">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-528"><label class="ui-137">Service Locations</label>
                                                                                                            </div>
                                                                                                            <div class="ui-0">
                                                                                                                <div class="ui-1"><input class="ui-922" placeholder="Type to search..." type="search">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-495">
                                                                                                        <div class="ui-119">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Service Type</label>
                                                                                                                    <div class="ui-51">(<a class="ui-877" href="#preview" role="button">
                                                                                                                        <svg class="ui-261" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                                            <path class="ui-262" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                            </path>
                                                                                                                        </svg></a>)
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-534" placeholder="Type to search..." type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="ui-51">
                                                                                                                    <div class="ui-923">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="ui-924">
                                                                                                                <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                    <path class="ui-98" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="M2 15h10">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="m9 18 3-3-3-3">
                                                                                                                    </path>
                                                                                                                </svg>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-925">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Start Time</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-926" placeholder="14:00" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Duration (Mins)</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-926" placeholder="60 Mins" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ui-927">
                                                                                        <div class="ui-273">
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-755">
                                                                                                    <p class="ui-137">Transportation and Prices - Monday, 21 Dec
                                                                                                    </p>
                                                                                                    <div class="ui-25"><a class="ui-584" href="#preview" role="button">
                                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                            <path class="ui-29" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            </path>
                                                                                                        </svg> Comments</a><a class="ui-584" title="Refresh Prices" href="#preview" role="button">
                                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                                                                            </path>
                                                                                                        </svg></a>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-143">
                                                                                                    <table class="ui-36">
                                                                                                        <thead class="ui-37">
                                                                                                            <tr class="ui-38">
                                                                                                                <th class="ui-322">Transportation
                                                                                                                </th>
                                                                                                                <th class="ui-323">Rate
                                                                                                                </th>
                                                                                                                <th class="ui-324">Given
                                                                                                                </th>
                                                                                                            </tr>
                                                                                                        </thead>
                                                                                                        <tbody class="ui-42">
                                                                                                            <tr class="ui-38">
                                                                                                                <td class="ui-340">
                                                                                                                    <p class="ui-0">1 - Innova
                                                                                                                    </p>
                                                                                                                </td>
                                                                                                                <td class="ui-49"><span class="ui-98" title="INR 2,000"><sup class="ui-473">INR</sup>2,000</span>
                                                                                                                </td>
                                                                                                                <td class="ui-341">
                                                                                                                    <div class="ui-131"><input class="ui-928" placeholder="1" type="number">
                                                                                                                        <div class="ui-51">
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
                                                                            <div class="ui-929">
                                                                                <div class="ui-22">
                                                                                    <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                        <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-34" d="M6 18L18 6M6 6l12 12">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                    <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                        <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-34" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-0">
                                                                    <div class="ui-143">
                                                                        <div class="ui-15">
                                                                            <div class="ui-913">
                                                                                <svg class="ui-914" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                                                    <path class="ui-915" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" stroke-linecap="round" stroke-linejoin="round">
                                                                                    </path>
                                                                                </svg> Activity/Ticket
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-930">
                                                                            <div class="ui-931">
                                                                                <div class="ui-932">
                                                                                    <div class="ui-932">
                                                                                        <div class="ui-629">
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-528"><label class="ui-137">Name</label>
                                                                                                </div>
                                                                                                <div class="ui-0">
                                                                                                    <div class="ui-1"><input class="ui-529" placeholder="Type to search..." type="search">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-51">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-484">
                                                                                                <div class="ui-119">
                                                                                                    <div class="ui-131">
                                                                                                        <div class="ui-528"><label class="ui-137">Ticket/Package Type</label>
                                                                                                            <div class="ui-51">(<a class="ui-877" href="#preview" role="button">
                                                                                                                <svg class="ui-261" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                                    <path class="ui-262" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                    </path>
                                                                                                                </svg></a>)
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-0">
                                                                                                            <div class="ui-1"><input class="ui-534" placeholder="Type to search..." type="search">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-51">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-924">
                                                                                                        <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-98" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="M2 15h10">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m9 18 3-3-3-3">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-321">
                                                                                                    <div class="ui-0">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-528"><label class="ui-137">Slot</label>
                                                                                                            </div>
                                                                                                            <div class="ui-0">
                                                                                                                <div class="ui-1"><input class="ui-933" placeholder="14:00" type="search">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-321">
                                                                                                        <div class="ui-0">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Duration</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-933" placeholder="60 Mins" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="ui-131">
                                                                                            <div class="ui-24">
                                                                                                <p class="ui-137">Tickets and Prices - Monday, 21 Dec
                                                                                                </p>
                                                                                                <div class="ui-25">
                                                                                                    <div class="ui-236" title="Free of Cost">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-119">
                                                                                                                <div class="ui-0"><input class="ui-934" type="checkbox">
                                                                                                                </div>
                                                                                                                <div class="ui-131">
                                                                                                                    <div class="ui-119"><label class="ui-137">FOC</label>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div><a class="ui-584" href="#preview" role="button">
                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                        <path class="ui-29" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                        </path>
                                                                                                    </svg> Comments</a><a class="ui-584" title="Refresh Prices" href="#preview" role="button">
                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                        <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                                                                        </path>
                                                                                                    </svg></a>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-143">
                                                                                                <table class="ui-36">
                                                                                                    <thead class="ui-37">
                                                                                                        <tr class="ui-38">
                                                                                                            <th class="ui-322">
                                                                                                                <div class="ui-935">
                                                                                                                    <p class="ui-137">Type
                                                                                                                    </p><a class="ui-27" title="Add More Ticket Types for this Activity" href="#preview" role="button">
                                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                        <path class="ui-29" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                                                                        </path>
                                                                                                                    </svg></a>
                                                                                                                </div>
                                                                                                            </th>
                                                                                                            <th class="ui-323">Qty.
                                                                                                            </th>
                                                                                                            <th class="ui-323">Rate
                                                                                                            </th>
                                                                                                            <th class="ui-323">Given
                                                                                                            </th>
                                                                                                            <th class="ui-324">
                                                                                                            </th>
                                                                                                        </tr>
                                                                                                    </thead>
                                                                                                    <tbody class="ui-42">
                                                                                                        <tr class="ui-38">
                                                                                                            <td class="ui-340">
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-131">
                                                                                                                        <div class="ui-0">
                                                                                                                            <div class="ui-1"><input class="ui-936" placeholder="Type to search..." type="search">
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-49">
                                                                                                                <div class="ui-131"><input class="ui-937" placeholder="1" type="number">
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-49"><span class="ui-98" title="INR 1,500"><sup class="ui-473">INR</sup>1,500</span>
                                                                                                            </td>
                                                                                                            <td class="ui-49">
                                                                                                                <div class="ui-131"><input class="ui-928" placeholder="1" type="number">
                                                                                                                    <div class="ui-51">
                                                                                                                        <p class="ui-51">x 4 = <span class="ui-54" title="INR 6,000">6,000</span>
                                                                                                                        </p>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-341">
                                                                                                                <div class="ui-0"><a class="ui-31" href="#preview" role="button">
                                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                        <path class="ui-29" d="M6 18L18 6M6 6l12 12">
                                                                                                                        </path>
                                                                                                                    </svg></a>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                    </tbody>
                                                                                                </table>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-947">
                                                                                    <div class="ui-22">
                                                                                        <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                            <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-34" d="M6 18L18 6M6 6l12 12">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                        <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                            <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-34" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-0">
                                                                    <div class="ui-143">
                                                                        <div class="ui-15">
                                                                            <div class="ui-913">
                                                                                <svg class="ui-914" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                                                    <path class="ui-915" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" stroke-linecap="round" stroke-linejoin="round">
                                                                                    </path>
                                                                                </svg> Activity/Ticket
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-930">
                                                                            <div class="ui-931">
                                                                                <div class="ui-932">
                                                                                    <div class="ui-932">
                                                                                        <div class="ui-629">
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-528"><label class="ui-137">Name</label>
                                                                                                </div>
                                                                                                <div class="ui-0">
                                                                                                    <div class="ui-1"><input class="ui-529" placeholder="Type to search..." type="search">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-51">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-484">
                                                                                                <div class="ui-119">
                                                                                                    <div class="ui-131">
                                                                                                        <div class="ui-528"><label class="ui-137">Ticket/Package Type</label>
                                                                                                            <div class="ui-51">(<a class="ui-877" href="#preview" role="button">
                                                                                                                <svg class="ui-261" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                                    <path class="ui-262" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                    </path>
                                                                                                                </svg></a>)
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-0">
                                                                                                            <div class="ui-1"><input class="ui-534" placeholder="Type to search..." type="search">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-51">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-924">
                                                                                                        <svg class="ui-193" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-98" d="m13.62 38.11 14.36-29.35c.62-1.18 2.08-1.64 3.26-1.02l2.44 1.28c1.18.62 1.63 2.08 1.01 3.26l-12.63 25.83">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m10.53 44.41-2.27 4.65 6.72 3.53 3.89-7.95">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m34.04 13.52-6.68-3.5">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m14.97 52.59-6.35 3.95-.36-7.48">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m29.1 23.7 2.33 1.02c.82.36 1.53.9 2.1 1.59l3.54 4.34c1.06 1.3 2.64 2.05 4.31 2.05h2.83">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m27.36 38.11h-16.36c-1.74 0-3.15 1.41-3.15 3.15v.04c0 1.81 1.52 3.24 3.33 3.14 3.18-.16 7.58-.36 9.92.89 4.94 2.64 5.91 4.8 12.32 4.8h11.28">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m21.58 21.82-2.91-.05c-2.32 0-4.43 1.38-5.35 3.51l-8.66 15.53c-1.11 2.27-.13 5.01 2.17 6.07l2.03.94">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m56.32 51.74h-8.71c-1.92 0-3.47-1.55-3.47-3.47v-14.58c0-1.92 1.55-3.47 3.47-3.47h8.71c1.92 0 3.47 1.55 3.47 3.47v14.58c.01 1.91-1.55 3.47-3.47 3.47z">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m44.21 40.98h7.76">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-321">
                                                                                                    <div class="ui-0">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-528"><label class="ui-137">Slot</label>
                                                                                                            </div>
                                                                                                            <div class="ui-0">
                                                                                                                <div class="ui-1"><input class="ui-933" placeholder="14:00" type="search">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-321">
                                                                                                        <div class="ui-0">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Duration</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-933" placeholder="60 Mins" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="ui-131">
                                                                                            <div class="ui-24">
                                                                                                <p class="ui-137">Tickets and Prices - Monday, 21 Dec
                                                                                                </p>
                                                                                                <div class="ui-25">
                                                                                                    <div class="ui-236" title="Free of Cost">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-119">
                                                                                                                <div class="ui-0"><input class="ui-934" type="checkbox">
                                                                                                                </div>
                                                                                                                <div class="ui-131">
                                                                                                                    <div class="ui-119"><label class="ui-137">FOC</label>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div><a class="ui-584" href="#preview" role="button">
                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                        <path class="ui-29" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                        </path>
                                                                                                    </svg> Comments</a><a class="ui-584" title="Refresh Prices" href="#preview" role="button">
                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                        <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                                                                        </path>
                                                                                                    </svg></a>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-143">
                                                                                                <table class="ui-36">
                                                                                                    <thead class="ui-37">
                                                                                                        <tr class="ui-38">
                                                                                                            <th class="ui-322">
                                                                                                                <div class="ui-935">
                                                                                                                    <p class="ui-137">Type
                                                                                                                    </p><a class="ui-27" title="Add More Ticket Types for this Activity" href="#preview" role="button">
                                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                        <path class="ui-29" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                                                                        </path>
                                                                                                                    </svg></a>
                                                                                                                </div>
                                                                                                            </th>
                                                                                                            <th class="ui-323">Qty.
                                                                                                            </th>
                                                                                                            <th class="ui-323">Rate
                                                                                                            </th>
                                                                                                            <th class="ui-323">Given
                                                                                                            </th>
                                                                                                            <th class="ui-324">
                                                                                                            </th>
                                                                                                        </tr>
                                                                                                    </thead>
                                                                                                    <tbody class="ui-42">
                                                                                                        <tr class="ui-38">
                                                                                                            <td class="ui-340">
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-131">
                                                                                                                        <div class="ui-0">
                                                                                                                            <div class="ui-1"><input class="ui-936" placeholder="Type to search..." type="search">
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-49">
                                                                                                                <div class="ui-131"><input class="ui-937" placeholder="1" type="number">
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-49">
                                                                                                                <div class="ui-0"><span class="ui-938">
                                                                                                                    <div class="ui-939">
                                                                                                                        <div class="ui-940">
                                                                                                                            <div class="ui-941"><label class="ui-942">INR</label>
                                                                                                                                <div class="ui-943" title="Select options">
                                                                                                                                    <select class="ui-944">
                                                                                                                                        <option class="ui-945">INR
                                                                                                                                        </option>
                                                                                                                                        <option class="ui-945">USD
                                                                                                                                        </option>
                                                                                                                                        <option class="ui-945">EUR
                                                                                                                                        </option>
                                                                                                                                        <option class="ui-945">THB
                                                                                                                                        </option>
                                                                                                                                    </select>
                                                                                                                                </div>
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div></span><span class="ui-946" title="Not Available">N/A</span>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-49">
                                                                                                                <div class="ui-131"><input class="ui-928" placeholder="1" type="number">
                                                                                                                    <div class="ui-51">
                                                                                                                        <p class="ui-51">x 4 = <span class="ui-54" title="INR 4,000">4,000</span>
                                                                                                                        </p>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-341">
                                                                                                                <div class="ui-0"><a class="ui-31" href="#preview" role="button">
                                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                        <path class="ui-29" d="M6 18L18 6M6 6l12 12">
                                                                                                                        </path>
                                                                                                                    </svg></a>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                    </tbody>
                                                                                                </table>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-947">
                                                                                    <div class="ui-22">
                                                                                        <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                            <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-34" d="M6 18L18 6M6 6l12 12">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                        <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                            <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-34" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-321"><a class="ui-491" href="#preview" role="button">
                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                        </path>
                                                                    </svg> Transport Service</a><a class="ui-491" href="#preview" role="button">
                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                        </path>
                                                                    </svg> Activity/Ticket</a><a class="ui-491" href="#preview" role="button">
                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path class="ui-34" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4">
                                                                        </path>
                                                                    </svg>Re-Order</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="ui-948"><a class="ui-492" href="#preview" role="button">
                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path class="ui-29" d="M6 18L18 6M6 6l12 12">
                                                            </path>
                                                        </svg> Remove</a>
                                                    </div>
                                                </div>
                                                <div class="ui-866">
                                                    <div class="ui-643">
                                                        <div class="ui-0">
                                                            <div class="ui-911">
                                                                <div class="ui-0">
                                                                    <div class="ui-131">
                                                                        <div class="ui-528"><label class="ui-137">Days</label>
                                                                        </div>
                                                                        <div class="ui-0">
                                                                            <div class="ui-1"><input class="ui-912" placeholder="Select day(s)..." type="search">
                                                                            </div>
                                                                            <ul class="ui-870">
                                                                                <li class="ui-871" title="Click to unselect">
                                                                                    <div class="ui-872"><input class="ui-873" type="checkbox">
                                                                                        <div class="ui-874">4th Day (Tue 22 Dec)
                                                                                        </div>
                                                                                    </div>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="ui-5">
                                                            <div class="ui-22">
                                                                <div class="ui-0">
                                                                    <div class="ui-131">
                                                                        <div class="ui-15">
                                                                            <div class="ui-913">
                                                                                <svg class="ui-914" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-915" d="M10 2h4">
                                                                                    </path>
                                                                                    <path class="ui-915" d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M7 14h.01">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M17 14h.01">
                                                                                    </path>
                                                                                    <rect class="ui-915" x="3" y="10">
                                                                                    </rect>
                                                                                    <path class="ui-915" d="M5 18v2">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M19 18v2">
                                                                                    </path>
                                                                                </svg> Transport Service
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-916">
                                                                            <div class="ui-0">
                                                                                <div class="ui-917">
                                                                                    <div class="ui-918">
                                                                                        <div class="ui-919">
                                                                                            <div class="ui-0">
                                                                                                <div class="ui-920">
                                                                                                    <div class="ui-921">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-528"><label class="ui-137">Service Locations</label>
                                                                                                            </div>
                                                                                                            <div class="ui-0">
                                                                                                                <div class="ui-1"><input class="ui-922" placeholder="Type to search..." type="search">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-495">
                                                                                                        <div class="ui-119">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Service Type</label>
                                                                                                                    <div class="ui-51">(<a class="ui-877" href="#preview" role="button">
                                                                                                                        <svg class="ui-261" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                                            <path class="ui-262" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                            </path>
                                                                                                                        </svg></a>)
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-534" placeholder="Type to search..." type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="ui-51">
                                                                                                                    <div class="ui-923">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="ui-924">
                                                                                                                <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                    <path class="ui-98" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="M2 15h10">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="m9 18 3-3-3-3">
                                                                                                                    </path>
                                                                                                                </svg>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-925">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Start Time</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-926" placeholder="14:00" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Duration (Mins)</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-926" placeholder="60 Mins" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ui-927">
                                                                                        <div class="ui-273">
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-755">
                                                                                                    <p class="ui-137">Transportation and Prices - Tuesday, 22 Dec
                                                                                                    </p>
                                                                                                    <div class="ui-25"><a class="ui-584" href="#preview" role="button">
                                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                            <path class="ui-29" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            </path>
                                                                                                        </svg> Comments</a><a class="ui-584" title="Refresh Prices" href="#preview" role="button">
                                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                                                                            </path>
                                                                                                        </svg></a>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-143">
                                                                                                    <table class="ui-36">
                                                                                                        <thead class="ui-37">
                                                                                                            <tr class="ui-38">
                                                                                                                <th class="ui-322">Transportation
                                                                                                                </th>
                                                                                                                <th class="ui-323">Rate
                                                                                                                </th>
                                                                                                                <th class="ui-324">Given
                                                                                                                </th>
                                                                                                            </tr>
                                                                                                        </thead>
                                                                                                        <tbody class="ui-42">
                                                                                                            <tr class="ui-38">
                                                                                                                <td class="ui-340">
                                                                                                                    <p class="ui-0">1 - Innova
                                                                                                                    </p>
                                                                                                                </td>
                                                                                                                <td class="ui-49"><span class="ui-98" title="INR 1,000"><sup class="ui-473">INR</sup>1,000</span>
                                                                                                                </td>
                                                                                                                <td class="ui-341">
                                                                                                                    <div class="ui-131"><input class="ui-928" placeholder="1" type="number">
                                                                                                                        <div class="ui-51">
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
                                                                            <div class="ui-929">
                                                                                <div class="ui-22">
                                                                                    <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                        <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-34" d="M6 18L18 6M6 6l12 12">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                    <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                        <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-34" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-0">
                                                                    <div class="ui-143">
                                                                        <div class="ui-15">
                                                                            <div class="ui-913">
                                                                                <svg class="ui-914" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                                                    <path class="ui-915" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" stroke-linecap="round" stroke-linejoin="round">
                                                                                    </path>
                                                                                </svg> Activity/Ticket
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-930">
                                                                            <div class="ui-931">
                                                                                <div class="ui-932">
                                                                                    <div class="ui-932">
                                                                                        <div class="ui-629">
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-528"><label class="ui-137">Name</label>
                                                                                                </div>
                                                                                                <div class="ui-0">
                                                                                                    <div class="ui-1"><input class="ui-529" placeholder="Type to search..." type="search">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-51">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-484">
                                                                                                <div class="ui-119">
                                                                                                    <div class="ui-131">
                                                                                                        <div class="ui-528"><label class="ui-137">Ticket/Package Type</label>
                                                                                                            <div class="ui-51">(<a class="ui-877" href="#preview" role="button">
                                                                                                                <svg class="ui-261" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                                    <path class="ui-262" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                    </path>
                                                                                                                </svg></a>)
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-0">
                                                                                                            <div class="ui-1"><input class="ui-534" placeholder="Type to search..." type="search">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-51">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-924">
                                                                                                        <svg class="ui-193" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-98" d="m13.62 38.11 14.36-29.35c.62-1.18 2.08-1.64 3.26-1.02l2.44 1.28c1.18.62 1.63 2.08 1.01 3.26l-12.63 25.83">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m10.53 44.41-2.27 4.65 6.72 3.53 3.89-7.95">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m34.04 13.52-6.68-3.5">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m14.97 52.59-6.35 3.95-.36-7.48">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m29.1 23.7 2.33 1.02c.82.36 1.53.9 2.1 1.59l3.54 4.34c1.06 1.3 2.64 2.05 4.31 2.05h2.83">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m27.36 38.11h-16.36c-1.74 0-3.15 1.41-3.15 3.15v.04c0 1.81 1.52 3.24 3.33 3.14 3.18-.16 7.58-.36 9.92.89 4.94 2.64 5.91 4.8 12.32 4.8h11.28">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m21.58 21.82-2.91-.05c-2.32 0-4.43 1.38-5.35 3.51l-8.66 15.53c-1.11 2.27-.13 5.01 2.17 6.07l2.03.94">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m56.32 51.74h-8.71c-1.92 0-3.47-1.55-3.47-3.47v-14.58c0-1.92 1.55-3.47 3.47-3.47h8.71c1.92 0 3.47 1.55 3.47 3.47v14.58c.01 1.91-1.55 3.47-3.47 3.47z">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m44.21 40.98h7.76">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-321">
                                                                                                    <div class="ui-0">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-528"><label class="ui-137">Slot</label>
                                                                                                            </div>
                                                                                                            <div class="ui-0">
                                                                                                                <div class="ui-1"><input class="ui-933" placeholder="14:00" type="search">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-321">
                                                                                                        <div class="ui-0">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Duration</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-933" placeholder="60 Mins" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="ui-131">
                                                                                            <div class="ui-24">
                                                                                                <p class="ui-137">Tickets and Prices - Tuesday, 22 Dec
                                                                                                </p>
                                                                                                <div class="ui-25">
                                                                                                    <div class="ui-236" title="Free of Cost">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-119">
                                                                                                                <div class="ui-0"><input class="ui-934" type="checkbox">
                                                                                                                </div>
                                                                                                                <div class="ui-131">
                                                                                                                    <div class="ui-119"><label class="ui-137">FOC</label>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div><a class="ui-584" href="#preview" role="button">
                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                        <path class="ui-29" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                        </path>
                                                                                                    </svg> Comments</a><a class="ui-584" title="Refresh Prices" href="#preview" role="button">
                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                        <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                                                                        </path>
                                                                                                    </svg></a>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-143">
                                                                                                <table class="ui-36">
                                                                                                    <thead class="ui-37">
                                                                                                        <tr class="ui-38">
                                                                                                            <th class="ui-322">
                                                                                                                <div class="ui-935">
                                                                                                                    <p class="ui-137">Type
                                                                                                                    </p><a class="ui-27" title="Add More Ticket Types for this Activity" href="#preview" role="button">
                                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                        <path class="ui-29" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                                                                        </path>
                                                                                                                    </svg></a>
                                                                                                                </div>
                                                                                                            </th>
                                                                                                            <th class="ui-323">Qty.
                                                                                                            </th>
                                                                                                            <th class="ui-323">Rate
                                                                                                            </th>
                                                                                                            <th class="ui-323">Given
                                                                                                            </th>
                                                                                                            <th class="ui-324">
                                                                                                            </th>
                                                                                                        </tr>
                                                                                                    </thead>
                                                                                                    <tbody class="ui-42">
                                                                                                        <tr class="ui-38">
                                                                                                            <td class="ui-340">
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-131">
                                                                                                                        <div class="ui-0">
                                                                                                                            <div class="ui-1"><input class="ui-936" placeholder="Type to search..." type="search">
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-49">
                                                                                                                <div class="ui-131"><input class="ui-937" placeholder="1" type="number">
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-49">
                                                                                                                <div class="ui-0"><span class="ui-938">
                                                                                                                    <div class="ui-939">
                                                                                                                        <div class="ui-940">
                                                                                                                            <div class="ui-941"><label class="ui-942">INR</label>
                                                                                                                                <div class="ui-943" title="Select options">
                                                                                                                                    <select class="ui-944">
                                                                                                                                        <option class="ui-945">INR
                                                                                                                                        </option>
                                                                                                                                        <option class="ui-945">USD
                                                                                                                                        </option>
                                                                                                                                        <option class="ui-945">EUR
                                                                                                                                        </option>
                                                                                                                                        <option class="ui-945">THB
                                                                                                                                        </option>
                                                                                                                                    </select>
                                                                                                                                </div>
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div></span><span class="ui-946" title="Not Available">N/A</span>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-49">
                                                                                                                <div class="ui-131"><input class="ui-928" placeholder="1" type="number">
                                                                                                                    <div class="ui-51">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-341">
                                                                                                                <div class="ui-0"><a class="ui-31" href="#preview" role="button">
                                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                        <path class="ui-29" d="M6 18L18 6M6 6l12 12">
                                                                                                                        </path>
                                                                                                                    </svg></a>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                    </tbody>
                                                                                                </table>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-947">
                                                                                    <div class="ui-22">
                                                                                        <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                            <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-34" d="M6 18L18 6M6 6l12 12">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                        <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                            <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-34" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-321"><a class="ui-491" href="#preview" role="button">
                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                        </path>
                                                                    </svg> Transport Service</a><a class="ui-491" href="#preview" role="button">
                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                        </path>
                                                                    </svg> Activity/Ticket</a><a class="ui-491" href="#preview" role="button">
                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path class="ui-34" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4">
                                                                        </path>
                                                                    </svg>Re-Order</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="ui-948"><a class="ui-492" href="#preview" role="button">
                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path class="ui-29" d="M6 18L18 6M6 6l12 12">
                                                            </path>
                                                        </svg> Remove</a>
                                                    </div>
                                                </div>
                                                <div class="ui-866">
                                                    <div class="ui-643">
                                                        <div class="ui-0">
                                                            <div class="ui-911">
                                                                <div class="ui-0">
                                                                    <div class="ui-131">
                                                                        <div class="ui-528"><label class="ui-137">Days</label>
                                                                        </div>
                                                                        <div class="ui-0">
                                                                            <div class="ui-1"><input class="ui-912" placeholder="Select day(s)..." type="search">
                                                                            </div>
                                                                            <ul class="ui-870">
                                                                                <li class="ui-871" title="Click to unselect">
                                                                                    <div class="ui-872"><input class="ui-873" type="checkbox">
                                                                                        <div class="ui-874">5th Day (Wed 23 Dec)
                                                                                        </div>
                                                                                    </div>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="ui-5">
                                                            <div class="ui-22">
                                                                <div class="ui-0">
                                                                    <div class="ui-131">
                                                                        <div class="ui-15">
                                                                            <div class="ui-913">
                                                                                <svg class="ui-914" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-915" d="M10 2h4">
                                                                                    </path>
                                                                                    <path class="ui-915" d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M7 14h.01">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M17 14h.01">
                                                                                    </path>
                                                                                    <rect class="ui-915" x="3" y="10">
                                                                                    </rect>
                                                                                    <path class="ui-915" d="M5 18v2">
                                                                                    </path>
                                                                                    <path class="ui-915" d="M19 18v2">
                                                                                    </path>
                                                                                </svg> Transport Service
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-916">
                                                                            <div class="ui-0">
                                                                                <div class="ui-917">
                                                                                    <div class="ui-918">
                                                                                        <div class="ui-919">
                                                                                            <div class="ui-0">
                                                                                                <div class="ui-920">
                                                                                                    <div class="ui-921">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-528"><label class="ui-137">Service Locations</label>
                                                                                                            </div>
                                                                                                            <div class="ui-0">
                                                                                                                <div class="ui-1"><input class="ui-922" placeholder="Type to search..." type="search">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-495">
                                                                                                        <div class="ui-119">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Service Type</label>
                                                                                                                    <div class="ui-51">(<a class="ui-877" href="#preview" role="button">
                                                                                                                        <svg class="ui-261" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                                            <path class="ui-262" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                            </path>
                                                                                                                        </svg></a>)
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-534" placeholder="Type to search..." type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="ui-51">
                                                                                                                    <div class="ui-923">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="ui-924">
                                                                                                                <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                    <path class="ui-98" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="M2 15h10">
                                                                                                                    </path>
                                                                                                                    <path class="ui-98" d="m9 18 3-3-3-3">
                                                                                                                    </path>
                                                                                                                </svg>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-925">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Start Time</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-926" placeholder="14:00" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Duration (Mins)</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-926" placeholder="60 Mins" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ui-927">
                                                                                        <div class="ui-273">
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-755">
                                                                                                    <p class="ui-137">Transportation and Prices - Wednesday, 23 Dec
                                                                                                    </p>
                                                                                                    <div class="ui-25"><a class="ui-584" href="#preview" role="button">
                                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                            <path class="ui-29" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            </path>
                                                                                                        </svg> Comments</a><a class="ui-584" title="Refresh Prices" href="#preview" role="button">
                                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                                                                            </path>
                                                                                                        </svg></a>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-143">
                                                                                                    <table class="ui-36">
                                                                                                        <thead class="ui-37">
                                                                                                            <tr class="ui-38">
                                                                                                                <th class="ui-322">Transportation
                                                                                                                </th>
                                                                                                                <th class="ui-323">Rate
                                                                                                                </th>
                                                                                                                <th class="ui-324">Given
                                                                                                                </th>
                                                                                                            </tr>
                                                                                                        </thead>
                                                                                                        <tbody class="ui-42">
                                                                                                            <tr class="ui-38">
                                                                                                                <td class="ui-340">
                                                                                                                    <p class="ui-0">1 - Innova
                                                                                                                    </p>
                                                                                                                </td>
                                                                                                                <td class="ui-49"><span class="ui-98" title="INR 2,000"><sup class="ui-473">INR</sup>2,000</span>
                                                                                                                </td>
                                                                                                                <td class="ui-341">
                                                                                                                    <div class="ui-131"><input class="ui-928" placeholder="1" type="number">
                                                                                                                        <div class="ui-51">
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
                                                                            <div class="ui-929">
                                                                                <div class="ui-22">
                                                                                    <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                        <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-34" d="M6 18L18 6M6 6l12 12">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                    <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                        <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-34" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-0">
                                                                    <div class="ui-143">
                                                                        <div class="ui-15">
                                                                            <div class="ui-913">
                                                                                <svg class="ui-914" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                                                    <path class="ui-915" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" stroke-linecap="round" stroke-linejoin="round">
                                                                                    </path>
                                                                                </svg> Activity/Ticket
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-930">
                                                                            <div class="ui-931">
                                                                                <div class="ui-932">
                                                                                    <div class="ui-932">
                                                                                        <div class="ui-629">
                                                                                            <div class="ui-131">
                                                                                                <div class="ui-528"><label class="ui-137">Name</label>
                                                                                                </div>
                                                                                                <div class="ui-0">
                                                                                                    <div class="ui-1"><input class="ui-529" placeholder="Type to search..." type="search">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-51">
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-484">
                                                                                                <div class="ui-119">
                                                                                                    <div class="ui-131">
                                                                                                        <div class="ui-528"><label class="ui-137">Ticket/Package Type</label>
                                                                                                            <div class="ui-51">(<a class="ui-877" href="#preview" role="button">
                                                                                                                <svg class="ui-261" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                                    <path class="ui-262" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                    </path>
                                                                                                                </svg></a>)
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-0">
                                                                                                            <div class="ui-1"><input class="ui-534" placeholder="Type to search..." type="search">
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class="ui-51">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-924">
                                                                                                        <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                            <path class="ui-98" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="M2 15h10">
                                                                                                            </path>
                                                                                                            <path class="ui-98" d="m9 18 3-3-3-3">
                                                                                                            </path>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="ui-321">
                                                                                                    <div class="ui-0">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-528"><label class="ui-137">Slot</label>
                                                                                                            </div>
                                                                                                            <div class="ui-0">
                                                                                                                <div class="ui-1"><input class="ui-933" placeholder="14:00" type="search">
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="ui-321">
                                                                                                        <div class="ui-0">
                                                                                                            <div class="ui-131">
                                                                                                                <div class="ui-528"><label class="ui-137">Duration</label>
                                                                                                                </div>
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-1"><input class="ui-933" placeholder="60 Mins" type="search">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="ui-131">
                                                                                            <div class="ui-24">
                                                                                                <p class="ui-137">Tickets and Prices - Wednesday, 23 Dec
                                                                                                </p>
                                                                                                <div class="ui-25">
                                                                                                    <div class="ui-236" title="Free of Cost">
                                                                                                        <div class="ui-131">
                                                                                                            <div class="ui-119">
                                                                                                                <div class="ui-0"><input class="ui-934" type="checkbox">
                                                                                                                </div>
                                                                                                                <div class="ui-131">
                                                                                                                    <div class="ui-119"><label class="ui-137">FOC</label>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div><a class="ui-584" href="#preview" role="button">
                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                        <path class="ui-29" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                        </path>
                                                                                                    </svg> Comments</a><a class="ui-584" title="Refresh Prices" href="#preview" role="button">
                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                        <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                                                                        </path>
                                                                                                    </svg></a>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-143">
                                                                                                <table class="ui-36">
                                                                                                    <thead class="ui-37">
                                                                                                        <tr class="ui-38">
                                                                                                            <th class="ui-322">
                                                                                                                <div class="ui-935">
                                                                                                                    <p class="ui-137">Type
                                                                                                                    </p><a class="ui-27" title="Add More Ticket Types for this Activity" href="#preview" role="button">
                                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                        <path class="ui-29" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                                                                        </path>
                                                                                                                    </svg></a>
                                                                                                                </div>
                                                                                                            </th>
                                                                                                            <th class="ui-323">Qty.
                                                                                                            </th>
                                                                                                            <th class="ui-323">Rate
                                                                                                            </th>
                                                                                                            <th class="ui-323">Given
                                                                                                            </th>
                                                                                                            <th class="ui-324">
                                                                                                            </th>
                                                                                                        </tr>
                                                                                                    </thead>
                                                                                                    <tbody class="ui-42">
                                                                                                        <tr class="ui-38">
                                                                                                            <td class="ui-340">
                                                                                                                <div class="ui-0">
                                                                                                                    <div class="ui-131">
                                                                                                                        <div class="ui-0">
                                                                                                                            <div class="ui-1"><input class="ui-936" placeholder="Type to search..." type="search">
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-49">
                                                                                                                <div class="ui-131"><input class="ui-937" placeholder="1" type="number">
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-49"><span class="ui-98" title="INR 25,000"><sup class="ui-473">INR</sup>25,000</span>
                                                                                                            </td>
                                                                                                            <td class="ui-49">
                                                                                                                <div class="ui-131"><input class="ui-928" placeholder="1" type="number">
                                                                                                                    <div class="ui-51">
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td class="ui-341">
                                                                                                                <div class="ui-0"><a class="ui-31" href="#preview" role="button">
                                                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                                        <path class="ui-29" d="M6 18L18 6M6 6l12 12">
                                                                                                                        </path>
                                                                                                                    </svg></a>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                    </tbody>
                                                                                                </table>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-947">
                                                                                    <div class="ui-22">
                                                                                        <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                            <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-34" d="M6 18L18 6M6 6l12 12">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                        <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                            <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-34" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-321"><a class="ui-491" href="#preview" role="button">
                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                        </path>
                                                                    </svg> Transport Service</a><a class="ui-491" href="#preview" role="button">
                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                        </path>
                                                                    </svg> Activity/Ticket</a><a class="ui-491" href="#preview" role="button">
                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                        <path class="ui-34" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4">
                                                                        </path>
                                                                    </svg>Re-Order</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="ui-948"><a class="ui-492" href="#preview" role="button">
                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path class="ui-29" d="M6 18L18 6M6 6l12 12">
                                                            </path>
                                                        </svg> Remove</a>
                                                    </div>
                                                </div>
                                                <div class="ui-949"><a class="ui-32" href="#preview" role="button">
                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                        </path>
                                                    </svg> Add More Services</a>
                                                </div>
                                            </div>
                                            <div class="ui-950"><a class="ui-901" href="#preview" role="button">Get Prices</a>
                                            </div>
                                        </section>
                                    </div>
                                </div><hr class="ui-777">
                                <div class="ui-22">
                                    <div class="ui-131">
                                        <h5 class="ui-187">Any extra or sightseeing in transportation
                                        </h5>
                                        <p class="ui-138">Add any extra services like any side destination trip that is provided only per customer request
                                        </p>
                                    </div>
                                    <section class="ui-0">
                                        <div class="ui-22">
                                            <div class="ui-0"><a class="ui-128" href="#preview" role="button">
                                                <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                    </path>
                                                </svg> Add Service</a>
                                            </div>
                                        </div>
                                        <div class="ui-951"><a class="ui-901" href="#preview" role="button">Get Prices</a>
                                        </div>
                                    </section>
                                </div>
                            </div>
                            <footer class="ui-64">
                                <div class="ui-903">
                                    <div class="ui-952">
                                        <div class="ui-953">Total: <span class="ui-904" title="INR 43,000"><sup class="ui-905">INR</sup>43,000</span>
                                        </div>
                                        <p class="ui-954"> Transports: <span class="ui-955" title="INR 8,000"><sup class="ui-956">INR</sup>8,000</span><span class="ui-957">•</span>Activity/Tickets: <span class="ui-955" title="INR 35,000"><sup class="ui-956">INR</sup>35,000</span>
                                        </p>
                                    </div>
                                </div>
                            </footer>
                        </div>
                        <div class="ui-906">
                            <div class="ui-55">
                                <div class="ui-22">
                                    <header class="ui-119">
                                        <div class="ui-0">
                                            <div class="ui-861">
                                                <svg class="ui-958" viewBox="0 0 24 24" fill="currentColor">
                                                    <path class="ui-863" d="M16.5 14.25l-3.214-3.214L21 5.25 18.75 3 9.108 6.858 6.072 3.822c-.875-.875-2.097-1.085-2.715-.466-.62.619-.41 1.841.465 2.716l3.036 3.035L3 18.75 5.25 21l5.786-7.715L14.25 16.5V21h2.25l1.125-3.376L21 16.498v-2.25h-4.5v.001z">
                                                    </path>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ui-131">
                                            <h4 class="ui-3">Flight Details
                                            </h4>
                                            <p class="ui-138">Please provide flight details for this quote if included.
                                            </p>
                                        </div>
                                    </header>
                                    <div class="ui-22">
                                        <div class="ui-119"><a class="ui-569" href="#preview" role="button">
                                            <svg class="ui-88" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path class="ui-89" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                </path>
                                            </svg>Add flights via API</a><a class="ui-72" href="#preview" role="button">Manual</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <footer class="ui-64">
                                <div class="ui-903">
                                    <div class="ui-959">
                                        <div class="ui-960">Flights Cost Total:<span class="ui-953">N/A</span>
                                        </div>
                                        <div class="ui-960">Flights Selling Total:<span class="ui-953">N/A</span>
                                        </div>
                                    </div>
                                </div>
                            </footer>
                        </div>
                        <div class="ui-906">
                            <div class="ui-22">
                                <div class="ui-22">
                                    <header class="ui-119">
                                        <div class="ui-0">
                                            <div class="ui-861">
                                                <svg class="ui-862" viewBox="0 0 24 24" fill="currentColor">
                                                    <g class="ui-863">
                                                        <path class="ui-863" d="M16.5 18.75C16.5 19.164 16.1648 19.5 15.75 19.5H8.25C7.83525 19.5 7.5 19.164 7.5 18.75C7.5 18.336 7.83525 18 8.25 18H15.75C16.1648 18 16.5 18.336 16.5 18.75ZM18.75 0.75H5.25C4.0125 0.75 3 1.7625 3 3V21C3 22.2375 4.0125 23.25 5.25 23.25H18.75C19.9875 23.25 21 22.2375 21 21V3C21 1.7625 19.9875 0.75 18.75 0.75ZM12 15.75C8.6925 15.75 6 13.0575 6 9.75C6 6.4425 8.6925 3.75 12 3.75C15.3075 3.75 18 6.4425 18 9.75C18 13.0575 15.3075 15.75 12 15.75ZM14.355 5.925C14.7 6.81 14.91 7.89 14.9775 9H16.4325C16.215 7.7025 15.435 6.5925 14.355 5.925ZM14.355 13.575C15.435 12.9075 16.215 11.7975 16.4332 10.5H14.9783C14.91 11.61 14.7 12.69 14.355 13.575ZM12 5.25C11.52 5.25 10.6875 6.66 10.53 9H13.47C13.3125 6.66 12.48 5.25 12 5.25ZM12 14.25C12.48 14.25 13.3125 12.84 13.47 10.5H10.53C10.6875 12.84 11.52 14.25 12 14.25ZM7.5675 9H9.0225C9.09 7.89 9.3 6.81 9.645 5.925C8.565 6.5925 7.785 7.7025 7.5675 9ZM7.5675 10.5C7.785 11.7975 8.565 12.9075 9.64575 13.575C9.30075 12.69 9.09075 11.61 9.02325 10.5H7.5675ZM14.9775 10.5C14.91 11.61 14.7 12.69 14.355 13.575C15.435 12.9075 16.215 11.7975 16.4332 10.5H14.9775ZM9.0225 10.5H7.5675C7.785 11.7975 8.565 12.9075 9.64575 13.575C9.3 12.69 9.09 11.61 9.0225 10.5ZM7.5675 9H9.0225C9.09 7.89 9.3 6.81 9.645 5.925C8.565 6.5925 7.785 7.7025 7.5675 9ZM12 5.25C11.52 5.25 10.6875 6.66 10.53 9H13.47C13.3125 6.66 12.48 5.25 12 5.25ZM10.53 10.5C10.6875 12.84 11.52 14.25 12 14.25C12.48 14.25 13.3125 12.84 13.47 10.5H10.53ZM14.355 5.925C14.7 6.81 14.91 7.89 14.9775 9H16.4325C16.215 7.7025 15.435 6.5925 14.355 5.925ZM16.4325 9C16.215 7.7025 15.435 6.5925 14.355 5.925C14.7 6.81 14.91 7.89 14.9775 9H16.4325ZM14.355 13.575C15.435 12.9075 16.215 11.7975 16.4332 10.5H14.9783C14.91 11.61 14.7 12.69 14.355 13.575ZM12 5.25C11.52 5.25 10.6875 6.66 10.53 9H13.47C13.3125 6.66 12.48 5.25 12 5.25ZM12 14.25C12.48 14.25 13.3125 12.84 13.47 10.5H10.53C10.6875 12.84 11.52 14.25 12 14.25ZM7.5675 9H9.0225C9.09 7.89 9.3 6.81 9.645 5.925C8.565 6.5925 7.785 7.7025 7.5675 9ZM7.5675 10.5C7.785 11.7975 8.565 12.9075 9.64575 13.575C9.30075 12.69 9.09075 11.61 9.02325 10.5H7.5675Z">
                                                        </path>
                                                    </g>
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ui-131">
                                            <div class="ui-209">
                                                <h4 class="ui-3">Visa Details
                                                </h4>
                                                <svg class="ui-961" viewBox="0 0 530 200">
                                                    <g class="ui-98">
                                                        <rect class="ui-98" fill="#108906" x="0" y="0">
                                                        </rect>
                                                        <circle class="ui-98" cx="104" cy="100" r="82">
                                                        </circle>
                                                        <polygon class="ui-98" fill="#FEC93B" stroke="#FEC93B" stroke-width="6" stroke-linejoin="round" points="104,38 118.1,80.6 163,80.8 126.8,107.4 140.4,150.2 104,124 67.6,150.2 81.2,107.4 45,80.8 89.9,80.6">
                                                        </polygon><text class="ui-840" fill="#ffffff" x="210" y="145">NEW</text>
                                                        <g class="ui-98" stroke="#ffffff" stroke-width="9" stroke-linecap="round">
                                                            <line class="ui-98" x1="128" y1="58" x2="158" y2="26">
                                                            </line>
                                                            <line class="ui-98" x1="80" y1="58" x2="50" y2="26">
                                                            </line>
                                                            <line class="ui-98" x1="104" y1="158" x2="104" y2="196">
                                                            </line>
                                                        </g>
                                                        <polygon class="ui-98" fill="#ffffff" points="29,111 31.5,121.5 42,124 31.5,126.5 29,137 26.5,126.5 16,124 26.5,121.5">
                                                        </polygon>
                                                        <polygon class="ui-98" fill="#ffffff" points="172,129 174.1,137.9 183,140 174.1,142.1 172,151 169.9,142.1 161,140 169.9,137.9">
                                                        </polygon>
                                                        <rect class="ui-98" x="-80" y="-60">
                                                        </rect>
                                                    </g>
                                                </svg>
                                            </div>
                                            <p class="ui-138">Please provide visa details for this quote if included.
                                            </p>
                                        </div>
                                    </header>
                                    <div class="ui-0">
                                        <section class="ui-0">
                                            <div class="ui-0">
                                                <div class="ui-647">
                                                    <div class="ui-962"><a class="ui-569" href="#preview" role="button">
                                                        <svg class="ui-88" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path class="ui-89" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                            </path>
                                                        </svg> Add Visa</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                </div>
                                <footer class="ui-64">
                                    <div class="ui-903">
                                        <div class="ui-959">
                                            <div class="ui-960">Visa Cost Total:<span class="ui-953">N/A</span>
                                            </div>
                                            <div class="ui-960">Visa Given/Selling Total:<span class="ui-953">N/A</span>
                                            </div>
                                        </div>
                                    </div>
                                </footer>
                            </div>
                        </div>
                        <div class="ui-906">
                            <div class="ui-22">
                                <header class="ui-119">
                                    <div class="ui-0">
                                        <div class="ui-861">
                                            <svg class="ui-862" viewBox="0 0 20 20" fill="currentColor">
                                                <path class="ui-863" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <h4 class="ui-3">Any other special service for this trip
                                        </h4>
                                        <p class="ui-138">Add any extra services like off road dinner, side treking etc that are associated with overall trip package
                                        </p>
                                    </div>
                                </header>
                                <section class="ui-0">
                                    <div class="ui-22">
                                        <div class="ui-0"><a class="ui-128" href="#preview" role="button">
                                            <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                </path>
                                            </svg> Add Service</a>
                                        </div>
                                    </div>
                                    <div class="ui-963"><a class="ui-901" href="#preview" role="button">Get Prices</a>
                                    </div>
                                </section>
                            </div>
                        </div>
                        <div class="ui-906">
                            <div class="ui-964">
                                <div class="ui-131">
                                    <div class="ui-528"><label class="ui-137">Any internal comments for this quote</label>
                                        <div class="ui-51">(optional)
                                        </div>
                                    </div>
                                    <textarea class="ui-566" placeholder="Any internal comments regarding customer request or anything special about this quote or anything else..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ui-965">
                        <div class="ui-131">
                            <h3 class="ui-3">Summary
                            </h3>
                            <p class="ui-138">Please review the quote's data before creating.
                            </p>
                        </div>
                        <div class="ui-0">
                            <div class="ui-966">
                                <div class="ui-407">
                                    <div class="ui-131">
                                        <div class="ui-26">Start Date
                                        </div>
                                        <p class="ui-858">19 Dec, 2026
                                        </p>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-26">Duration
                                        </div>
                                        <p class="ui-858">4 Nights, 5 Days
                                        </p>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-26">Pax
                                        </div>
                                        <p class="ui-858">4 Adults
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="ui-967">
                                <div class="ui-22">
                                    <div class="ui-143">
                                        <section class="ui-0">
                                            <div class="ui-625">
                                                <div class="ui-0">
                                                    <div class="ui-626">
                                                        <svg class="ui-627" viewBox="0 0 24 24" fill="currentColor">
                                                            <path class="ui-628" d="M5.252 12.742h15.181a.51.51 0 01.394.173.64.64 0 01.173.393v3.937h-2.252v-2.252H5.252v2.252H3V6.568a.56.56 0 01.173-.41.49.49 0 01.394-.157h1.118c.158 0 .289.053.394.158a.61.61 0 01.173.41v6.173zm5.055-2.804c0-.62-.22-1.15-.661-1.59a2.169 2.169 0 00-1.59-.662c-.62 0-1.15.22-1.591.662a2.11 2.11 0 00-.646 1.59c.01.62.226 1.15.646 1.59.42.442.95.662 1.59.662.64 0 1.17-.22 1.59-.661.42-.441.641-.971.662-1.59zM21 12.19v-.567c0-.934-.33-1.732-.992-2.393-.662-.662-1.454-.987-2.378-.977h-6.19a.534.534 0 00-.393.158.593.593 0 00-.173.393v3.386H21z">
                                                            </path>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="ui-629">
                                                    <div class="ui-0">
                                                        <div class="ui-630">
                                                            <h5 class="ui-187">Accommodation
                                                            </h5>
                                                        </div>
                                                        <div class="ui-0">
                                                            <div class="ui-35">
                                                                <table class="ui-36">
                                                                    <thead class="ui-37">
                                                                        <tr class="ui-38">
                                                                            <th class="ui-39">Night
                                                                            </th>
                                                                            <th class="ui-40">Hotel
                                                                            </th>
                                                                            <th class="ui-40">Meal
                                                                            </th>
                                                                            <th class="ui-40">Rooms
                                                                            </th>
                                                                            <th class="ui-91">Price
                                                                            </th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody class="ui-42">
                                                                        <tr class="ui-38">
                                                                            <td class="ui-43">
                                                                                <div class="ui-55">
                                                                                    <p class="ui-137">1st
                                                                                    </p>
                                                                                    <p class="ui-0"><time class="ui-631">19 Dec</time>
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-49">
                                                                                <div class="ui-131">
                                                                                    <div class="ui-44">
                                                                                        <div class="ui-137">Seashell Neil
                                                                                        </div>
                                                                                        <div class="ui-632">Neil Island, 4 Star
                                                                                            <svg class="ui-633" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-58" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                </path>
                                                                                                <path class="ui-58" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                </path>
                                                                                                <path class="ui-58" d="M2 15h10">
                                                                                                </path>
                                                                                                <path class="ui-58" d="m9 18 3-3-3-3">
                                                                                                </path>
                                                                                            </svg>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-49">AP
                                                                            </td>
                                                                            <td class="ui-49">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-137" title="2 Persons per Room">2 Neil Lagoon 
                                                                                    </p>
                                                                                    <p class="ui-51">4 Pax
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-107">
                                                                                <div class="ui-634">
                                                                                    <div class="ui-635">
                                                                                        <svg class="ui-636" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-637" d="M5 13l4 4L19 7">
                                                                                            </path>
                                                                                        </svg><span class="ui-265" title="9,500 x 2 Room"><sup class="ui-103">INR</sup>19,000</span>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="ui-38">
                                                                            <td class="ui-43">
                                                                                <div class="ui-55">
                                                                                    <p class="ui-137">2nd
                                                                                    </p>
                                                                                    <p class="ui-0"><time class="ui-631">20 Dec</time>
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-49">
                                                                                <div class="ui-131">
                                                                                    <div class="ui-44">
                                                                                        <div class="ui-137">Seashell Neil
                                                                                        </div>
                                                                                        <div class="ui-632">Neil Island, 4 Star
                                                                                            <svg class="ui-633" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-58" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                </path>
                                                                                                <path class="ui-58" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                </path>
                                                                                                <path class="ui-58" d="M2 15h10">
                                                                                                </path>
                                                                                                <path class="ui-58" d="m9 18 3-3-3-3">
                                                                                                </path>
                                                                                            </svg>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-49">AP
                                                                            </td>
                                                                            <td class="ui-49">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-137" title="2 Persons per Room">2 Neil Lagoon 
                                                                                    </p>
                                                                                    <p class="ui-51">4 Pax
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-107">
                                                                                <div class="ui-634">
                                                                                    <div class="ui-635">
                                                                                        <svg class="ui-636" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-637" d="M5 13l4 4L19 7">
                                                                                            </path>
                                                                                        </svg><span class="ui-265" title="9,500 x 2 Room"><sup class="ui-103">INR</sup>19,000</span>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="ui-38">
                                                                            <td class="ui-43">
                                                                                <div class="ui-55">
                                                                                    <p class="ui-137">3rd
                                                                                    </p>
                                                                                    <p class="ui-0"><time class="ui-631">21 Dec</time>
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-49">
                                                                                <div class="ui-131">
                                                                                    <div class="ui-44">
                                                                                        <div class="ui-137">Seashell Neil
                                                                                        </div>
                                                                                        <div class="ui-632">Neil Island, 4 Star
                                                                                            <svg class="ui-633" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-58" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                </path>
                                                                                                <path class="ui-58" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                </path>
                                                                                                <path class="ui-58" d="M2 15h10">
                                                                                                </path>
                                                                                                <path class="ui-58" d="m9 18 3-3-3-3">
                                                                                                </path>
                                                                                            </svg>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-49">AP
                                                                            </td>
                                                                            <td class="ui-49">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-137" title="2 Persons per Room">2 Neil Lagoon 
                                                                                    </p>
                                                                                    <p class="ui-51">4 Pax
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-107">
                                                                                <div class="ui-634">
                                                                                    <div class="ui-635">
                                                                                        <svg class="ui-636" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-637" d="M5 13l4 4L19 7">
                                                                                            </path>
                                                                                        </svg><span class="ui-265" title="9,500 x 2 Room"><sup class="ui-103">INR</sup>19,000</span>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                        <tr class="ui-38">
                                                                            <td class="ui-340">
                                                                                <div class="ui-55">
                                                                                    <p class="ui-137">4th
                                                                                    </p>
                                                                                    <p class="ui-0"><time class="ui-631">22 Dec</time>
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-49">
                                                                                <div class="ui-131">
                                                                                    <div class="ui-44">
                                                                                        <div class="ui-137">Seashell Neil
                                                                                        </div>
                                                                                        <div class="ui-632">Neil Island, 4 Star
                                                                                            <svg class="ui-633" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-58" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                </path>
                                                                                                <path class="ui-58" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                </path>
                                                                                                <path class="ui-58" d="M2 15h10">
                                                                                                </path>
                                                                                                <path class="ui-58" d="m9 18 3-3-3-3">
                                                                                                </path>
                                                                                            </svg>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-49">AP
                                                                            </td>
                                                                            <td class="ui-49">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-137" title="2 Persons per Room">2 Neil Lagoon 
                                                                                    </p>
                                                                                    <p class="ui-51">4 Pax
                                                                                    </p>
                                                                                </div>
                                                                            </td>
                                                                            <td class="ui-480">
                                                                                <div class="ui-634">
                                                                                    <div class="ui-635">
                                                                                        <svg class="ui-636" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-637" d="M5 13l4 4L19 7">
                                                                                            </path>
                                                                                        </svg><span class="ui-265" title="9,500 x 2 Room"><sup class="ui-103">INR</sup>19,000</span>
                                                                                    </div>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                        <div class="ui-638">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ui-639">
                                                <div class="ui-640">Total: <span class="ui-641" title="INR 76,000"><sup class="ui-103">INR</sup>76,000</span>
                                                </div>
                                            </div>
                                        </section>
                                    </div>
                                </div>
                            </div>
                            <div class="ui-968">
                                <section class="ui-0">
                                    <div class="ui-22">
                                        <div class="ui-209">
                                            <div class="ui-0">
                                                <div class="ui-626">
                                                    <svg class="ui-627" viewBox="0 0 24 24" fill="currentColor">
                                                        <path class="ui-628" d="M7.495 15.034c0-.354-.147-.656-.441-.904a1.576 1.576 0 00-1.05-.372c-.407 0-.764.124-1.072.372-.308.248-.455.55-.44.904.013.354.16.65.44.886s.637.36 1.071.372c.435.012.785-.112 1.05-.372.267-.26.414-.555.442-.886zm12.014 0c0-.354-.147-.656-.441-.904a1.606 1.606 0 00-1.072-.372c-.42 0-.77.124-1.05.372s-.427.55-.44.904c-.015.354.132.65.44.886s.658.36 1.05.372c.393.012.75-.112 1.072-.372.322-.26.469-.555.44-.886zm-.546-3.917l-.84-3.81a.644.644 0 00-.274-.372.809.809 0 00-.462-.142H6.613a.808.808 0 00-.462.142.644.644 0 00-.274.372l-.84 3.81c-.042.19.014.36.168.514a.77.77 0 00.567.23h12.456c.238 0 .427-.076.567-.23a.602.602 0 00.168-.514zm-2.647-6.06a.428.428 0 00-.168-.337.599.599 0 00-.399-.142H8.251a.599.599 0 00-.4.142.428.428 0 00-.167.337c0 .13.056.242.168.336a.599.599 0 00.399.142h7.498a.599.599 0 00.4-.142.428.428 0 00.167-.336zM21 12.234v5.954h-1.491v1.276c0 .343-.147.638-.441.887-.294.248-.651.372-1.072.372-.42 0-.77-.124-1.05-.372-.28-.249-.427-.544-.44-.887v-1.276H7.494v1.276c0 .343-.147.638-.441.887a1.576 1.576 0 01-1.05.372c-.407 0-.764-.124-1.072-.372-.308-.249-.455-.544-.44-.887v-1.276H3v-5.954c0-.744.098-1.483.294-2.215l1.197-4.484c.084-.52.47-.975 1.155-1.364.687-.39 1.583-.68 2.689-.869a23.015 23.015 0 013.675-.301c1.345-.012 2.563.089 3.655.301 1.092.213 1.988.502 2.689.869.7.366 1.085.82 1.155 1.364l1.218 4.484c.182.673.273 1.412.273 2.215z">
                                                        </path>
                                                    </svg>
                                                </div>
                                            </div>
                                            <h5 class="ui-187">Transportation and Activities
                                            </h5>
                                        </div>
                                        <div class="ui-642">
                                            <div class="ui-643">
                                                <div class="ui-0">
                                                    <div class="ui-0">
                                                        <div class="ui-644">
                                                            <p class="ui-645">1st Day
                                                            </p><time class="ui-646">Sat, 19 Dec</time>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ui-5">
                                                    <div class="ui-647">
                                                        <div class="ui-486">
                                                            <div class="ui-648">
                                                                <div class="ui-0">
                                                                    <div class="ui-484">
                                                                        <div class="ui-649">
                                                                            <div class="ui-44">
                                                                                <p class="ui-137">Port Blair Arrival
                                                                                </p>
                                                                                <div class="ui-119">
                                                                                    <p class="ui-57">Cellular Jail – Light &amp; Sound Show
                                                                                    </p>
                                                                                    <svg class="ui-618" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-98" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                        </path>
                                                                                        <path class="ui-98" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                        </path>
                                                                                        <path class="ui-98" d="M2 15h10">
                                                                                        </path>
                                                                                        <path class="ui-98" d="m9 18 3-3-3-3">
                                                                                        </path>
                                                                                    </svg>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-495">
                                                                            <div class="ui-131">
                                                                                <div class="ui-484">
                                                                                    <div class="ui-55">
                                                                                        <div class="ui-55">
                                                                                            <p class="ui-137">1-Innova 
                                                                                            </p>
                                                                                            <p class="ui-51">Cap: 5 Pax &amp; C.age&gt; 5y 
                                                                                                <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-54" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </p>
                                                                                        </div>
                                                                                        <div class="ui-57">
                                                                                            <div class="ui-650"><span class="ui-51" title="INR 1,000">1,000</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-0">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-64">
                                                                    <div class="ui-634">
                                                                        <div class="ui-635">
                                                                            <svg class="ui-636" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-637" d="M5 13l4 4L19 7">
                                                                                </path>
                                                                            </svg><span class="ui-265" title="INR 1,000"><sup class="ui-103">INR</sup>1,000</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="ui-652">
                                                                <div class="ui-653">
                                                                    <div class="ui-0">
                                                                        <div class="ui-484">
                                                                            <div class="ui-649">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-137">Gala dinner 
                                                                                    </p>
                                                                                    <p class="ui-57"><span class="ui-388">Dinner
                                                                                        <svg class="ui-633" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-58" d="m13.62 38.11 14.36-29.35c.62-1.18 2.08-1.64 3.26-1.02l2.44 1.28c1.18.62 1.63 2.08 1.01 3.26l-12.63 25.83">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m10.53 44.41-2.27 4.65 6.72 3.53 3.89-7.95">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m34.04 13.52-6.68-3.5">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m14.97 52.59-6.35 3.95-.36-7.48">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m29.1 23.7 2.33 1.02c.82.36 1.53.9 2.1 1.59l3.54 4.34c1.06 1.3 2.64 2.05 4.31 2.05h2.83">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m27.36 38.11h-16.36c-1.74 0-3.15 1.41-3.15 3.15v.04c0 1.81 1.52 3.24 3.33 3.14 3.18-.16 7.58-.36 9.92.89 4.94 2.64 5.91 4.8 12.32 4.8h11.28">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m21.58 21.82-2.91-.05c-2.32 0-4.43 1.38-5.35 3.51l-8.66 15.53c-1.11 2.27-.13 5.01 2.17 6.07l2.03.94">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m56.32 51.74h-8.71c-1.92 0-3.47-1.55-3.47-3.47v-14.58c0-1.92 1.55-3.47 3.47-3.47h8.71c1.92 0 3.47 1.55 3.47 3.47v14.58c.01 1.91-1.55 3.47-3.47 3.47z">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m44.21 40.98h7.76">
                                                                                            </path>
                                                                                        </svg></span>
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                            <div class="ui-495">
                                                                                <div class="ui-484">
                                                                                    <div class="ui-55">
                                                                                        <p class="ui-137">4 Adult 
                                                                                        </p>
                                                                                        <div class="ui-57">
                                                                                            <p class="ui-969">N/A
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-64">
                                                                        <div class="ui-634">
                                                                            <div class="ui-635"><span class="ui-265" title="INR 0"><sup class="ui-103">INR</sup>0</span>
                                                                            </div>
                                                                            <p class="ui-392" title="System Rate">/ N/A
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ui-643">
                                                <div class="ui-0">
                                                    <div class="ui-0">
                                                        <div class="ui-644">
                                                            <p class="ui-645">2nd Day
                                                            </p><time class="ui-646">Sun, 20 Dec</time>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ui-5">
                                                    <div class="ui-647">
                                                        <div class="ui-486">
                                                            <div class="ui-648">
                                                                <div class="ui-0">
                                                                    <div class="ui-484">
                                                                        <div class="ui-649">
                                                                            <div class="ui-44">
                                                                                <p class="ui-137">Port Blair to Havelock
                                                                                </p>
                                                                                <div class="ui-119">
                                                                                    <p class="ui-57">Day Tour with Radhanagar Beach visit
                                                                                    </p>
                                                                                    <svg class="ui-618" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-98" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                        </path>
                                                                                        <path class="ui-98" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                        </path>
                                                                                        <path class="ui-98" d="M2 15h10">
                                                                                        </path>
                                                                                        <path class="ui-98" d="m9 18 3-3-3-3">
                                                                                        </path>
                                                                                    </svg>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-495">
                                                                            <div class="ui-131">
                                                                                <div class="ui-484">
                                                                                    <div class="ui-55">
                                                                                        <div class="ui-55">
                                                                                            <p class="ui-137">1-Innova 
                                                                                            </p>
                                                                                            <p class="ui-51">Cap: 5 Pax &amp; C.age&gt; 5y 
                                                                                                <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-54" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </p>
                                                                                        </div>
                                                                                        <div class="ui-57">
                                                                                            <div class="ui-650"><span class="ui-51" title="INR 2,000">2,000</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-0">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-64">
                                                                    <div class="ui-634">
                                                                        <div class="ui-635">
                                                                            <svg class="ui-636" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-637" d="M5 13l4 4L19 7">
                                                                                </path>
                                                                            </svg><span class="ui-265" title="INR 2,000"><sup class="ui-103">INR</sup>2,000</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ui-643">
                                                <div class="ui-0">
                                                    <div class="ui-0">
                                                        <div class="ui-644">
                                                            <p class="ui-645">3rd Day
                                                            </p><time class="ui-646">Mon, 21 Dec</time>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ui-5">
                                                    <div class="ui-647">
                                                        <div class="ui-486">
                                                            <div class="ui-648">
                                                                <div class="ui-0">
                                                                    <div class="ui-484">
                                                                        <div class="ui-649">
                                                                            <div class="ui-44">
                                                                                <p class="ui-137">Havelock to Neil Island
                                                                                </p>
                                                                                <div class="ui-119">
                                                                                    <p class="ui-57">Laxmanpura Beach, Bharatpura Beach &amp; Natural Bridge
                                                                                    </p>
                                                                                    <svg class="ui-618" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-98" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                        </path>
                                                                                        <path class="ui-98" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                        </path>
                                                                                        <path class="ui-98" d="M2 15h10">
                                                                                        </path>
                                                                                        <path class="ui-98" d="m9 18 3-3-3-3">
                                                                                        </path>
                                                                                    </svg>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-495">
                                                                            <div class="ui-131">
                                                                                <div class="ui-484">
                                                                                    <div class="ui-55">
                                                                                        <div class="ui-55">
                                                                                            <p class="ui-137">1-Innova 
                                                                                            </p>
                                                                                            <p class="ui-51">Cap: 5 Pax &amp; C.age&gt; 5y 
                                                                                                <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-54" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </p>
                                                                                        </div>
                                                                                        <div class="ui-57">
                                                                                            <div class="ui-650"><span class="ui-51" title="INR 2,000">2,000</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-0">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-64">
                                                                    <div class="ui-634">
                                                                        <div class="ui-635">
                                                                            <svg class="ui-636" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-637" d="M5 13l4 4L19 7">
                                                                                </path>
                                                                            </svg><span class="ui-265" title="INR 2,000"><sup class="ui-103">INR</sup>2,000</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="ui-652">
                                                                <div class="ui-653">
                                                                    <div class="ui-0">
                                                                        <div class="ui-484">
                                                                            <div class="ui-649">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-137">Neil Island to Port Blair 
                                                                                    </p>
                                                                                    <p class="ui-57"><span class="ui-388">Makruzz Ferry: Premium
                                                                                        <svg class="ui-633" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-58" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                            </path>
                                                                                            <path class="ui-58" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                            </path>
                                                                                            <path class="ui-58" d="M2 15h10">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m9 18 3-3-3-3">
                                                                                            </path>
                                                                                        </svg></span> (75 mins) 
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                            <div class="ui-495">
                                                                                <div class="ui-484">
                                                                                    <div class="ui-55">
                                                                                        <p class="ui-137">4 Adult 
                                                                                        </p>
                                                                                        <div class="ui-57">
                                                                                            <p class="ui-57"><span class="ui-654" title="INR 1,500">1,500</span> * 4
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-64">
                                                                        <div class="ui-634">
                                                                            <div class="ui-635">
                                                                                <svg class="ui-636" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-637" d="M5 13l4 4L19 7">
                                                                                    </path>
                                                                                </svg><span class="ui-265" title="INR 6,000"><sup class="ui-103">INR</sup>6,000</span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="ui-652">
                                                                <div class="ui-653">
                                                                    <div class="ui-0">
                                                                        <div class="ui-484">
                                                                            <div class="ui-649">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-137">Gala dinner 
                                                                                    </p>
                                                                                    <p class="ui-57"><span class="ui-388">Dinner
                                                                                        <svg class="ui-633" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-58" d="m13.62 38.11 14.36-29.35c.62-1.18 2.08-1.64 3.26-1.02l2.44 1.28c1.18.62 1.63 2.08 1.01 3.26l-12.63 25.83">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m10.53 44.41-2.27 4.65 6.72 3.53 3.89-7.95">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m34.04 13.52-6.68-3.5">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m14.97 52.59-6.35 3.95-.36-7.48">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m29.1 23.7 2.33 1.02c.82.36 1.53.9 2.1 1.59l3.54 4.34c1.06 1.3 2.64 2.05 4.31 2.05h2.83">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m27.36 38.11h-16.36c-1.74 0-3.15 1.41-3.15 3.15v.04c0 1.81 1.52 3.24 3.33 3.14 3.18-.16 7.58-.36 9.92.89 4.94 2.64 5.91 4.8 12.32 4.8h11.28">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m21.58 21.82-2.91-.05c-2.32 0-4.43 1.38-5.35 3.51l-8.66 15.53c-1.11 2.27-.13 5.01 2.17 6.07l2.03.94">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m56.32 51.74h-8.71c-1.92 0-3.47-1.55-3.47-3.47v-14.58c0-1.92 1.55-3.47 3.47-3.47h8.71c1.92 0 3.47 1.55 3.47 3.47v14.58c.01 1.91-1.55 3.47-3.47 3.47z">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m44.21 40.98h7.76">
                                                                                            </path>
                                                                                        </svg></span>
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                            <div class="ui-495">
                                                                                <div class="ui-484">
                                                                                    <div class="ui-55">
                                                                                        <p class="ui-137">4 Adult 
                                                                                        </p>
                                                                                        <div class="ui-57">
                                                                                            <p class="ui-57"><span class="ui-54" title="INR 1,000">1,000</span> * 4
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-64">
                                                                        <div class="ui-634">
                                                                            <div class="ui-635"><span class="ui-265" title="INR 4,000"><sup class="ui-103">INR</sup>4,000</span>
                                                                            </div>
                                                                            <p class="ui-392" title="System Rate">/ N/A
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ui-643">
                                                <div class="ui-0">
                                                    <div class="ui-0">
                                                        <div class="ui-644">
                                                            <p class="ui-645">4th Day
                                                            </p><time class="ui-646">Tue, 22 Dec</time>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ui-5">
                                                    <div class="ui-647">
                                                        <div class="ui-486">
                                                            <div class="ui-648">
                                                                <div class="ui-0">
                                                                    <div class="ui-484">
                                                                        <div class="ui-649">
                                                                            <div class="ui-44">
                                                                                <p class="ui-137">Port Blair Departure
                                                                                </p>
                                                                                <div class="ui-119">
                                                                                    <p class="ui-57">Tour Ends
                                                                                    </p>
                                                                                    <svg class="ui-618" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-98" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                        </path>
                                                                                        <path class="ui-98" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                        </path>
                                                                                        <path class="ui-98" d="M2 15h10">
                                                                                        </path>
                                                                                        <path class="ui-98" d="m9 18 3-3-3-3">
                                                                                        </path>
                                                                                    </svg>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-495">
                                                                            <div class="ui-131">
                                                                                <div class="ui-484">
                                                                                    <div class="ui-55">
                                                                                        <div class="ui-55">
                                                                                            <p class="ui-137">1-Innova 
                                                                                            </p>
                                                                                            <p class="ui-51">Cap: 5 Pax &amp; C.age&gt; 5y 
                                                                                                <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-54" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </p>
                                                                                        </div>
                                                                                        <div class="ui-57">
                                                                                            <div class="ui-650"><span class="ui-51" title="INR 1,000">1,000</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-0">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-64">
                                                                    <div class="ui-634">
                                                                        <div class="ui-635">
                                                                            <svg class="ui-636" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-637" d="M5 13l4 4L19 7">
                                                                                </path>
                                                                            </svg><span class="ui-265" title="INR 1,000"><sup class="ui-103">INR</sup>1,000</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="ui-652">
                                                                <div class="ui-653">
                                                                    <div class="ui-0">
                                                                        <div class="ui-484">
                                                                            <div class="ui-649">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-137">Dubai Visa (30 Days) 
                                                                                    </p>
                                                                                    <p class="ui-57"><span class="ui-388">visa service
                                                                                        <svg class="ui-633" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-58" d="m13.62 38.11 14.36-29.35c.62-1.18 2.08-1.64 3.26-1.02l2.44 1.28c1.18.62 1.63 2.08 1.01 3.26l-12.63 25.83">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m10.53 44.41-2.27 4.65 6.72 3.53 3.89-7.95">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m34.04 13.52-6.68-3.5">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m14.97 52.59-6.35 3.95-.36-7.48">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m29.1 23.7 2.33 1.02c.82.36 1.53.9 2.1 1.59l3.54 4.34c1.06 1.3 2.64 2.05 4.31 2.05h2.83">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m27.36 38.11h-16.36c-1.74 0-3.15 1.41-3.15 3.15v.04c0 1.81 1.52 3.24 3.33 3.14 3.18-.16 7.58-.36 9.92.89 4.94 2.64 5.91 4.8 12.32 4.8h11.28">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m21.58 21.82-2.91-.05c-2.32 0-4.43 1.38-5.35 3.51l-8.66 15.53c-1.11 2.27-.13 5.01 2.17 6.07l2.03.94">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m56.32 51.74h-8.71c-1.92 0-3.47-1.55-3.47-3.47v-14.58c0-1.92 1.55-3.47 3.47-3.47h8.71c1.92 0 3.47 1.55 3.47 3.47v14.58c.01 1.91-1.55 3.47-3.47 3.47z">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m44.21 40.98h7.76">
                                                                                            </path>
                                                                                        </svg></span>
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                            <div class="ui-495">
                                                                                <div class="ui-484">
                                                                                    <div class="ui-55">
                                                                                        <p class="ui-137">4 Adult 
                                                                                        </p>
                                                                                        <div class="ui-57">
                                                                                            <p class="ui-969">N/A
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-64">
                                                                        <div class="ui-634">
                                                                            <div class="ui-635"><span class="ui-265" title="INR 0"><sup class="ui-103">INR</sup>0</span>
                                                                            </div>
                                                                            <p class="ui-392" title="System Rate">/ N/A
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ui-643">
                                                <div class="ui-0">
                                                    <div class="ui-0">
                                                        <div class="ui-644">
                                                            <p class="ui-645">5th Day
                                                            </p><time class="ui-646">Wed, 23 Dec</time>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ui-5">
                                                    <div class="ui-647">
                                                        <div class="ui-486">
                                                            <div class="ui-648">
                                                                <div class="ui-0">
                                                                    <div class="ui-484">
                                                                        <div class="ui-649">
                                                                            <div class="ui-44">
                                                                                <p class="ui-137">Havelock
                                                                                </p>
                                                                                <div class="ui-119">
                                                                                    <p class="ui-57">Elephenta Beach and Kalapatthar Beach
                                                                                    </p>
                                                                                    <svg class="ui-618" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-98" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                        </path>
                                                                                        <path class="ui-98" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                        </path>
                                                                                        <path class="ui-98" d="M2 15h10">
                                                                                        </path>
                                                                                        <path class="ui-98" d="m9 18 3-3-3-3">
                                                                                        </path>
                                                                                    </svg>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-495">
                                                                            <div class="ui-131">
                                                                                <div class="ui-484">
                                                                                    <div class="ui-55">
                                                                                        <div class="ui-55">
                                                                                            <p class="ui-137">1-Innova 
                                                                                            </p>
                                                                                            <p class="ui-51">Cap: 5 Pax &amp; C.age&gt; 5y 
                                                                                                <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-54" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="M2 15h10">
                                                                                                    </path>
                                                                                                    <path class="ui-54" d="m9 18 3-3-3-3">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </p>
                                                                                        </div>
                                                                                        <div class="ui-57">
                                                                                            <div class="ui-650"><span class="ui-51" title="INR 2,000">2,000</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-0">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-64">
                                                                    <div class="ui-634">
                                                                        <div class="ui-635">
                                                                            <svg class="ui-636" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-637" d="M5 13l4 4L19 7">
                                                                                </path>
                                                                            </svg><span class="ui-265" title="INR 2,000"><sup class="ui-103">INR</sup>2,000</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="ui-652">
                                                                <div class="ui-653">
                                                                    <div class="ui-0">
                                                                        <div class="ui-484">
                                                                            <div class="ui-649">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-137">Havelock Island 
                                                                                    </p>
                                                                                    <p class="ui-57"><span class="ui-388">Try Game Fishing - Chartered Boat
                                                                                        <svg class="ui-633" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-58" d="M4 22h14a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v4">
                                                                                            </path>
                                                                                            <path class="ui-58" d="M14 2v4a2 2 0 0 0 2 2h4">
                                                                                            </path>
                                                                                            <path class="ui-58" d="M2 15h10">
                                                                                            </path>
                                                                                            <path class="ui-58" d="m9 18 3-3-3-3">
                                                                                            </path>
                                                                                        </svg></span> (180 mins) 
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                            <div class="ui-495">
                                                                                <div class="ui-484">
                                                                                    <div class="ui-55">
                                                                                        <p class="ui-137">1 Group (8 Pax) (2y+) 
                                                                                        </p>
                                                                                        <div class="ui-57">
                                                                                            <p class="ui-57"><span class="ui-654" title="INR 25,000">25,000</span> * 1
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-64">
                                                                        <div class="ui-634">
                                                                            <div class="ui-635">
                                                                                <svg class="ui-636" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-637" d="M5 13l4 4L19 7">
                                                                                    </path>
                                                                                </svg><span class="ui-265" title="INR 25,000"><sup class="ui-103">INR</sup>25,000</span>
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
                                    <div class="ui-655">
                                        <div class="ui-656">
                                            <div class="ui-265">Total: <span class="ui-641" title="INR 43,000"><sup class="ui-103">INR</sup>43,000</span>
                                            </div>
                                            <p class="ui-657"> Transports: <span class="ui-658" title="INR 8,000"><sup class="ui-659">INR</sup>8,000</span><span class="ui-660">•</span>Activity/Tickets: <span class="ui-658" title="INR 35,000"><sup class="ui-659">INR</sup>35,000</span>
                                            </p>
                                        </div>
                                    </div>
                                </section>
                            </div>
                            <div class="ui-967">
                            </div>
                            <div class="ui-483">
                            </div>
                            <div class="ui-55">
                            </div>
                        </div>
                        <div class="ui-970">
                            <div class="ui-601">
                                <div class="ui-23">
                                    <div class="ui-601">
                                        <div class="ui-971">
                                            <p class="ui-972">Total Cost
                                            </p>
                                            <p class="ui-503"><span class="ui-973" title="INR 1,19,000"><sup class="ui-610">INR</sup>1,19,000</span>
                                            </p>
                                        </div>
                                        <div class="ui-974">
                                            <div class="ui-119">
                                                <div class="ui-975">
                                                    <p class="ui-424">Hotels
                                                    </p>
                                                    <p class="ui-976"><span class="ui-977" title="INR 76,000"><sup class="ui-978">INR</sup>76,000</span>
                                                    </p>
                                                </div>
                                                <div class="ui-979">
                                                    <svg class="ui-618" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-98" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div class="ui-975">
                                                    <p class="ui-424">Transports
                                                    </p>
                                                    <p class="ui-976"><span class="ui-977" title="INR 8,000"><sup class="ui-978">INR</sup>8,000</span>
                                                    </p>
                                                </div>
                                                <div class="ui-979">
                                                    <svg class="ui-618" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-98" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div class="ui-975">
                                                    <p class="ui-424">Activities/Tickets
                                                    </p>
                                                    <p class="ui-976"><span class="ui-977" title="INR 35,000"><sup class="ui-978">INR</sup>35,000</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="ui-57">It is the total cost price for all the provided services. This is NOT the selling price.
                            </p>
                        </div>
                    </div>
                    <div class="ui-980">
                        <div class="ui-362">
                            <div class="ui-363">
                                <div class="ui-364">
                                    <div class="ui-365">
                                    </div>
                                </div>
                                <div class="ui-366">
                                    <div class="ui-367">
                                    </div>
                                </div>
                                <div class="ui-364">
                                    <div class="ui-368">
                                    </div>
                                </div>
                            </div>
                            <div class="ui-369">
                                <div class="ui-370">
                                    <div class="ui-371">
                                    </div>
                                </div>
                                <div class="ui-372">
                                    <div class="ui-373">
                                    </div>
                                </div>
                                <div class="ui-370">
                                    <div class="ui-374">
                                    </div>
                                </div>
                            </div>
                            <div class="ui-375">
                                <div class="ui-376">
                                    <div class="ui-377">
                                    </div>
                                </div>
                                <div class="ui-378">
                                    <div class="ui-379">
                                    </div>
                                </div>
                                <div class="ui-376">
                                    <div class="ui-380">
                                    </div>
                                </div>
                            </div>
                            <div class="ui-381">
                                <div class="ui-382">
                                    <div class="ui-383">
                                    </div>
                                </div>
                                <div class="ui-384">
                                    <div class="ui-385">
                                    </div>
                                </div>
                                <div class="ui-382">
                                    <div class="ui-386">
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
