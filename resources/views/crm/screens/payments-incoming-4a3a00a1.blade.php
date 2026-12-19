@extends('layouts.travelcrm')

@section('title', 'Incoming Payments')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-1">
                <div class="ui-2">
                    <div class="ui-0">
                        <h2 class="ui-3">Incoming Payments
                        </h2>
                    </div>
                    <div class="ui-4">
                        <div class="ui-5">
                            <section class="ui-0" aria-label="Primary">
                                <div class="ui-342">
                                    <div class="ui-7">
                                        <svg class="ui-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path class="ui-9" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                            </path>
                                        </svg>
                                    </div><input class="ui-1424" placeholder="Search..." type="search"><a class="ui-1425" title="Reset Filters" href="#preview" role="button">
                                    <svg class="ui-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-13" d="M6 18L18 6M6 6l12 12">
                                        </path>
                                    </svg></a><a class="ui-11" title="Advanced Filters" href="#preview" role="button">
                                    <svg class="ui-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-13" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                                        </path>
                                    </svg>
                                    <div class="ui-1426" title="Advanced Filters Applied">
                                        <svg class="ui-1427" viewBox="0 0 20 20" fill="currentColor">
                                            <path class="ui-1428" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z">
                                            </path>
                                        </svg>
                                    </div></a>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
                <div class="ui-15">
                    <div class="ui-5">
                        <div class="ui-15">
                            <ul class="ui-16">
                                <li class="ui-17"><a class="ui-18" href="{{ url('/screens/payments-incoming-4a3a00a1.html') }}">Upcoming </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-incoming-d463af74.html') }}">Past 7 Days </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-incoming-f34620bf.html') }}">Unverified </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-incoming-8ee92ccb.html') }}">Paid </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-incoming-61ced9c4.html') }}">Overdue </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-incoming-ea266517.html') }}">All </a>
                                </li>
                            </ul>
                            <div class="ui-343">
                                <div class="ui-21">
                                    <div class="ui-22">
                                        <div class="ui-23">
                                            <div class="ui-24">
                                                <div class="ui-25">
                                                    <p class="ui-26">Showing 1 - 4 of 4 Items
                                                    </p><a class="ui-27" href="#preview" role="button">
                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                        </path>
                                                    </svg></a>
                                                </div>
                                                <div class="ui-30"><a class="ui-145" href="#preview" role="button">
                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-34" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                        </path>
                                                    </svg> Download</a>
                                                </div>
                                            </div>
                                            <div class="ui-1">
                                                <div class="ui-22">
                                                    <div class="ui-0">
                                                        <div class="ui-35">
                                                            <table class="ui-36">
                                                                <thead class="ui-37">
                                                                    <tr class="ui-38">
                                                                        <th class="ui-39">Amount
                                                                        </th>
                                                                        <th class="ui-40">Due Date
                                                                        </th>
                                                                        <th class="ui-40">Contact
                                                                        </th>
                                                                        <th class="ui-40">Comments
                                                                        </th>
                                                                        <th class="ui-41">Actions
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="ui-42">
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 86,190"><sup class="ui-346">INR</sup>86,190</span></span></a>
                                                                                <div class="ui-57">
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><time class="ui-98">Today</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">91399 • Mr. Akash Singh • LDK • A Tour &amp; Travel</a>
                                                                                    <div class="ui-51"><time class="ui-54">01 Jan</time><span class="ui-253">•</span><time class="ui-54">06 Jan</time>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><a class="ui-347" href="#preview" role="button">Add Comment</a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                            <div class="ui-0"><a class="ui-32" href="#preview" role="button">Log Payment</a>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-348">
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 41,580"><sup class="ui-346">INR</sup>41,580</span></span></a>
                                                                                <div class="ui-57">
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><time class="ui-98">Today</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">91356 • Mr. Mukunda • GJ • RQ</a>
                                                                                    <div class="ui-51"><time class="ui-54">31 Dec</time><span class="ui-253">•</span><time class="ui-54">04 Jan</time><span class="ui-253">•</span>
                                                                                        <div class="ui-52"><a class="ui-51" href="#preview">
                                                                                            <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-54" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><a class="ui-347" href="#preview" role="button">Add Comment</a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-349">
                                                                            <div class="ui-0"><a class="ui-32" href="#preview" role="button">Log Payment</a>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 46,200"><sup class="ui-346">INR</sup>46,200</span></span></a>
                                                                                <div class="ui-57">
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><time class="ui-98">Today</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">91205 • Mr. shibu sir • SKD • Direct Call</a>
                                                                                    <div class="ui-51"><time class="ui-54">23 Dec</time><span class="ui-253">•</span><time class="ui-54">27 Dec</time><span class="ui-253">•</span>
                                                                                        <div class="ui-52"><a class="ui-51" href="#preview">
                                                                                            <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-54" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><a class="ui-347" href="#preview" role="button">Add Comment</a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                            <div class="ui-0"><a class="ui-32" href="#preview" role="button">Log Payment</a>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-329">
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 72,758"><sup class="ui-346">INR</sup>72,758</span></span></a>
                                                                                <div class="ui-57">
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><time class="ui-98">Today</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">89700 • Mr. vijay bhai • HP • Direct Call</a>
                                                                                    <div class="ui-51"><time class="ui-54">24 Dec</time><span class="ui-253">•</span><time class="ui-54">29 Dec</time><span class="ui-253">•</span>
                                                                                        <div class="ui-52"><a class="ui-51" href="#preview">
                                                                                            <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-54" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><a class="ui-347" href="#preview" role="button">Add Comment</a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-333">
                                                                            <div class="ui-0"><a class="ui-32" href="#preview" role="button">Log Payment</a>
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
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ui-1429">
                        <section class="ui-0" aria-label="Primary">
                            <div class="ui-1430">
                                <h5 class="ui-1049">Advanced Filters
                                </h5><a class="ui-492" title="Hide Advanced Filters" href="#preview" role="button">
                                <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path class="ui-29" d="M19 9l-7 7-7-7">
                                    </path>
                                </svg></a>
                            </div>
                            <div class="ui-1431">
                                <div class="ui-22">
                                    <div class="ui-131">
                                        <div class="ui-119">
                                            <div class="ui-0"><input class="ui-910" type="checkbox">
                                            </div>
                                            <div class="ui-131">
                                                <div class="ui-119"><label class="ui-137">Hide On-Hold Bookings</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-119">
                                            <div class="ui-0"><input class="ui-910" type="checkbox">
                                            </div>
                                            <div class="ui-131">
                                                <div class="ui-119"><label class="ui-137">Only Payment Proofs</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-196">
                                            <div class="ui-528"><label class="ui-137">Due Between</label>
                                            </div>
                                            <div class="ui-1"><a class="ui-31" href="#preview" role="button">
                                                <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path class="ui-29" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg></a>
                                            </div>
                                        </div>
                                        <div class="ui-203">
                                            <div class="ui-131">
                                                <div class="ui-1"><input class="ui-1432" placeholder="DD MMM'YY" type="text">
                                                </div>
                                            </div>
                                            <div class="ui-0">
                                                <svg class="ui-193" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path class="ui-98" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div class="ui-131">
                                                <div class="ui-1"><input class="ui-1432" placeholder="DD MMM'YY" type="text">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-528"><label class="ui-137">Destinations</label>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1"><input class="ui-1433" placeholder="Select destination(s)..." type="search">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-528"><label class="ui-137">Payment For</label>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1"><input class="ui-1433" placeholder="Type to search..." type="search">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-528"><label class="ui-137">Hotels</label>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1"><input class="ui-1433" placeholder="Type to search..." type="search">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-528"><label class="ui-137">Trip Sources</label>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1"><input class="ui-1433" placeholder="Type to search..." type="search">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-528"><label class="ui-137">Suppliers</label>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1"><input class="ui-1433" placeholder="Type to search..." type="search">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-528"><label class="ui-137">Payment Type</label>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1"><input class="ui-1433" placeholder="Type to search..." type="search">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-528"><label class="ui-137">Sales Person</label>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1"><input class="ui-1433" placeholder="Type to search..." type="search">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="ui-1434"><a class="ui-569" href="#preview" role="button">Apply Filters</a><a class="ui-570" href="#preview" role="button">Reset Filters</a>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
