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
                                    </div><input class="ui-10" placeholder="Search..." type="search"><a class="ui-11" title="Advanced Filters" href="#preview" role="button">
                                    <svg class="ui-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-13" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                                        </path>
                                    </svg></a>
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
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-outgoing-3fb041a1.html') }}">Upcoming </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-outgoing-dec6fb28.html') }}">Past 7 Days </a>
                                </li>
                                <li class="ui-1292"><a class="ui-18" href="{{ url('/screens/payments-outgoing-ef501918.html') }}">Unverified </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-outgoing-a7d6428d.html') }}">Paid </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-outgoing-7334bbdd.html') }}">Overdue </a>
                                </li>
                                <li class="ui-17"><a class="ui-18" href="{{ url('/screens/payments-outgoing-75799565.html') }}">All </a>
                                </li>
                            </ul>
                            <div class="ui-343">
                                <div class="ui-21">
                                    <div class="ui-22">
                                        <div class="ui-23">
                                            <div class="ui-24">
                                                <div class="ui-25">
                                                    <p class="ui-26">Showing 1 - 15 of 12302 Items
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
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 80,000"><sup class="ui-346">INR</sup>80,000</span></span></a>
                                                                                <div class="ui-57"><span class="ui-352">Overdue</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><time class="ui-98">on 22 Apr, 2025</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">The Elgin, Darjeeling – Heritage Resort &amp; Spa<span class="ui-353">•</span>Trip 45778</a>
                                                                                    <div class="ui-51">Darjeeling<span class="ui-253">•</span>Anibhav ji<span class="ui-253">•</span>Direct Hotel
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
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 75,200"><sup class="ui-346">INR</sup>75,200</span></span></a>
                                                                                <div class="ui-57"><span class="ui-352">Overdue</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><time class="ui-98">on 22 Apr, 2025</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">Mount Magnolia Boutique Hotel &amp; Spa<span class="ui-353">•</span>Trip 45778</a>
                                                                                    <div class="ui-51">Pelling<span class="ui-253">•</span>Anibhav ji<span class="ui-253">•</span>Direct Hotel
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
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 1,12,000"><sup class="ui-346">INR</sup>1,12,000</span></span></a>
                                                                                <div class="ui-57"><span class="ui-352">Overdue</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><time class="ui-98">on 22 Apr, 2025</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">Taj Guras Kutir Resort &amp; Spa, Gangtok<span class="ui-353">•</span>Trip 45778</a>
                                                                                    <div class="ui-51">Gangtok<span class="ui-253">•</span>Anibhav ji<span class="ui-253">•</span>Direct Hotel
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
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 5,000"><sup class="ui-346">INR</sup>5,000</span></span></a>
                                                                                <div class="ui-57"><span class="ui-352">Overdue</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><time class="ui-98">on 22 Apr, 2025</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">Comrade Inn<span class="ui-353">•</span>Trip 45738</a>
                                                                                    <div class="ui-51">Srinagar<span class="ui-253">•</span>Nadeem ji<span class="ui-253">•</span>Direct Hotel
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
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 3,720"><sup class="ui-346">INR</sup>3,720</span></span></a>
                                                                                <div class="ui-57"><span class="ui-352">Overdue</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><time class="ui-98">on 23 Apr, 2025</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">The Luxor<span class="ui-353">•</span>Trip 45847</a>
                                                                                    <div class="ui-51">Port Blair<span class="ui-253">•</span>Karthikeya ji<span class="ui-253">•</span>Direct Hotel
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
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 1,000"><sup class="ui-346">INR</sup>1,000</span></span></a>
                                                                                <div class="ui-57"><span class="ui-352">Overdue</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><time class="ui-98">on 29 Apr, 2025</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">Kashmir Taxi<span class="ui-353">•</span>Trip 45627 - Atul Singh</a>
                                                                                    <div class="ui-51">Srinagar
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
                </div>
            </div>
        </main>
    </div>
@endsection
