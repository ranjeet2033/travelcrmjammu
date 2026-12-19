@extends('layouts.travelcrm')

@section('title', 'Outgoing Payments')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-1">
                <div class="ui-2">
                    <div class="ui-0">
                        <h2 class="ui-3">Outgoing Payments
                        </h2>
                    </div>
                    <div class="ui-4">
                        <div class="ui-5">
                            <section class="ui-0" aria-label="Primary">
                                <div class="ui-351">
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
                        <div class="ui-0">
                            <div class="ui-119"><a class="ui-72" href="#preview" role="button">Log Multiple 
                                <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path class="ui-34" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" stroke-linecap="round" stroke-linejoin="round">
                                    </path>
                                </svg></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ui-15">
                    <div class="ui-5">
                        <div class="ui-15">
                            <ul class="ui-16">
                                <li class="ui-17"><a class="ui-18" href="{{ url('/screens/payments-outgoing-3fb041a1.html') }}">Upcoming </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-outgoing-dec6fb28.html') }}">Past 7 Days </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-outgoing-ef501918.html') }}">Unverified </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-outgoing-a7d6428d.html') }}">Paid </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-outgoing-7334bbdd.html') }}">Overdue </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-outgoing-75799565.html') }}">All </a>
                                </li>
                            </ul>
                            <div class="ui-343">
                                <div class="ui-21">
                                    <div class="ui-22">
                                        <div class="ui-23">
                                            <div class="ui-24">
                                                <div class="ui-25">
                                                    <p class="ui-26">Showing 1 - 13 of 13 Items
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
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 29,000"><sup class="ui-346">INR</sup>29,000</span></span></a>
                                                                                <div class="ui-57"><span class="ui-352">Overdue</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><time class="ui-98">Today</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">ABC DMC<span class="ui-353">•</span>Trip 64026 - Vikram ji</a>
                                                                                    <div class="ui-51">Gulmarg to Srinagar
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
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 500"><sup class="ui-346">INR</sup>500</span></span></a>
                                                                                <div class="ui-57"><span class="ui-352">Overdue</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><time class="ui-98">Today</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">ABC Cars<span class="ui-353">•</span>Trip 89281 - Mr. Balram Sharma</a>
                                                                                    <div class="ui-51">Port Blair Departure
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
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 2,000"><sup class="ui-346">INR</sup>2,000</span></span></a>
                                                                                <div class="ui-57"><span class="ui-352">Overdue</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><time class="ui-98">Today</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">ABC Cars<span class="ui-353">•</span>Trip 88608 - Mr. Niladri Roy</a>
                                                                                    <div class="ui-51">Shillong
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
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 10,000"><sup class="ui-346">INR</sup>10,000</span></span></a>
                                                                                <div class="ui-57"><span class="ui-352">Overdue</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><time class="ui-98">Today</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">KASHMIR DMC<span class="ui-353">•</span>Trip 88351 - Mr. Chintan shukla</a>
                                                                                    <div class="ui-51">Gulmarg to Srinagar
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
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 14,000"><sup class="ui-346">INR</sup>14,000</span></span></a>
                                                                                <div class="ui-57"><span class="ui-352">Overdue</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><time class="ui-98">Today</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">Kashmir Taxi<span class="ui-353">•</span>Trip 90412 - Mr. AMIT</a>
                                                                                    <div class="ui-51">Srinagar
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
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 3,500"><sup class="ui-346">INR</sup>3,500</span></span></a>
                                                                                <div class="ui-57"><span class="ui-352">Overdue</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><time class="ui-98">Today</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">ABC DMC<span class="ui-353">•</span>Trip 90577 - Mr. dilip sir</a>
                                                                                    <div class="ui-51">Bagdogra Airport / NJP Rly Station to Gangtok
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
