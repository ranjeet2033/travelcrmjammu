@extends('layouts.travelcrm')

@section('title', 'Hotel Bookings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-1">
                <div class="ui-2">
                    <div class="ui-0">
                        <h2 class="ui-3">Hotel Bookings
                        </h2>
                    </div>
                    <div class="ui-4">
                        <div class="ui-5">
                            <section class="ui-0" aria-label="Primary">
                                <div class="ui-178">
                                    <div class="ui-7">
                                        <svg class="ui-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path class="ui-9" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                            </path>
                                        </svg>
                                    </div><input class="ui-10" placeholder="Search by id, destination..." type="search"><a class="ui-11" title="Advanced Filters" href="#preview" role="button">
                                    <svg class="ui-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-13" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                                        </path>
                                    </svg></a>
                                </div>
                            </section>
                        </div>
                        <div class="ui-0">
                            <div class="ui-119"><a class="ui-120" title="Go to Calendar" href="{{ url('/screens/hotel-bookings-calendar.html') }}">
                                <svg class="ui-156" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path class="ui-157" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg> Calendar</a><a class="ui-179" title="Trip Quote &amp; Hotel Bookings Diff" href="{{ url('/screens/trip-quote-bookings-diff.html') }}"><span class="ui-180"><span class="ui-181">
                                <svg class="ui-182" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path class="ui-183" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                    </path>
                                </svg></span><span class="ui-181">138</span></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ui-15">
                    <div class="ui-5">
                        <div class="ui-15">
                            <ul class="ui-16">
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/hotel-bookings.html') }}">New</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/hotel-bookings-871fdbe6.html') }}">In Progress</a>
                                </li>
                                <li class="ui-1292"><a class="ui-18" href="{{ url('/screens/hotel-bookings-f30d0de6.html') }}">On Hold</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/hotel-bookings-f2c7d806.html') }}">Booked</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/hotel-bookings-dd435611.html') }}">On Trip</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/hotel-bookings-1c6c444b.html') }}">Past</a>
                                </li>
                                <li class="ui-17"><a class="ui-18" href="{{ url('/screens/hotel-bookings-2eaf262c.html') }}">Dropped</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/hotel-bookings-8607e6da.html') }}">All</a>
                                </li>
                            </ul>
                            <div class="ui-5">
                                <div class="ui-21">
                                    <div class="ui-22">
                                        <div class="ui-23">
                                            <div class="ui-24">
                                                <div class="ui-25">
                                                    <p class="ui-26">Showing 1 - 10 of 26 Items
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
                                                            <table class="ui-184">
                                                                <thead class="ui-37">
                                                                    <tr class="ui-38">
                                                                        <th class="ui-185">Basic Details
                                                                        </th>
                                                                        <th class="ui-185">Hotel
                                                                        </th>
                                                                        <th class="ui-185">Duration
                                                                        </th>
                                                                        <th class="ui-185">Status
                                                                        </th>
                                                                        <th class="ui-185">Tag
                                                                        </th>
                                                                        <th class="ui-185">Comments
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="ui-42">
                                                                    <tr class="ui-38">
                                                                        <td class="ui-186" rowspan="4">
                                                                            <div class="ui-131">
                                                                                <h3 class="ui-187"><a class="ui-188" href="#preview">Mr. keshab ji • <span class="ui-188">KSMR</span></a>
                                                                                </h3>
                                                                                <div class="ui-57">
                                                                                    <div class="ui-58">
                                                                                        <div class="ui-189">#
                                                                                        </div>85946
                                                                                    </div><span class="ui-59">•</span>
                                                                                    <div class="ui-58" title="Direct Call">Direct Call
                                                                                    </div><span class="ui-59">•</span><span class="ui-58" title="INR 15,000"><sup class="ui-190">INR</sup>15,000</span>
                                                                                </div>
                                                                                <div class="ui-0"><time class="ui-98">31 Oct, 2026</time><span class="ui-97">•</span><time class="ui-98">5D</time><span class="ui-97">•</span>4A
                                                                                </div>
                                                                                <div class="ui-51">
                                                                                    <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-54" d="M19 9l-7 7-7-7">
                                                                                        </path>
                                                                                    </svg><time class="ui-54">on 14 Oct, 2026</time> by Company Admin
                                                                                </div>
                                                                                <div class="ui-191">
                                                                                    <div class="ui-192">
                                                                                        <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-98" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                                                                            </path>
                                                                                        </svg>
                                                                                    </div>Company Admin
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-195" colspan="5">
                                                                            <div class="ui-196">
                                                                                <div class="ui-197"><span class="ui-198"><span class="ui-199">0</span><span class="ui-200">/ 3 Booked</span></span><span class="ui-201">•</span><span class="ui-198"><span class="ui-199">0</span><span class="ui-200">/ 3 Voucher Sent</span></span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-186">
                                                                            <div class="ui-202">
                                                                                <div class="ui-203">
                                                                                    <div class="ui-204" title="Hotel Pacific-Boutique Hotel"><a class="ui-205" href="#preview" role="button">Hotel Pacific-Boutique Hotel</a>
                                                                                    </div>
                                                                                    <div class="ui-206" title="Srinagar, Jammu and Kashmir, India">Srinagar
                                                                                    </div>,
                                                                                    <div class="ui-207" title="5 Star">5 Star
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210"><time class="ui-211">31 Oct</time><span class="ui-212">•</span>2N
                                                                        </td>
                                                                        <td class="ui-213">
                                                                            <div class="ui-131">
                                                                                <div class="ui-15" title="16 Oct, 2026 at 12:15 PM">
                                                                                    <div class="ui-0">
                                                                                        <div class="ui-214">
                                                                                            <div class="ui-215" title="By Sneha Email, 2 months ago"><span class="ui-122">Trip Dropped</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210">
                                                                            <div class="ui-216">
                                                                                <div class="ui-398">From: Dropped
                                                                                </div>
                                                                                <div class="ui-398">
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-217">
                                                                            <div class="ui-165" title="Auto-Dropped after Trip with 5000/- cancellation charges">Auto-Dropped after Trip with 5000/- cancellation charges
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-186">
                                                                            <div class="ui-202">
                                                                                <div class="ui-203">
                                                                                    <div class="ui-204" title="Hillside Resort &amp; Spa"><a class="ui-205" href="#preview" role="button">Hillside Resort &amp; Spa</a>
                                                                                    </div>
                                                                                    <div class="ui-206" title="Pahalgam, Jammu and Kashmir, India">Pahalgam
                                                                                    </div>,
                                                                                    <div class="ui-207" title="5 Star">5 Star
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210"><time class="ui-211">02 Nov</time><span class="ui-212">•</span>1N
                                                                        </td>
                                                                        <td class="ui-213">
                                                                            <div class="ui-131">
                                                                                <div class="ui-15" title="16 Oct, 2026 at 12:15 PM">
                                                                                    <div class="ui-0">
                                                                                        <div class="ui-214">
                                                                                            <div class="ui-215" title="By Sneha Email, 2 months ago"><span class="ui-122">Trip Dropped</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210">
                                                                            <div class="ui-216">
                                                                                <div class="ui-398">From: Initialized
                                                                                </div>
                                                                                <div class="ui-398">
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-217">
                                                                            <div class="ui-165" title="Auto-Dropped after Trip with 0/- cancellation charges">Auto-Dropped after Trip with 0/- cancellation charges
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-186">
                                                                            <div class="ui-202">
                                                                                <div class="ui-203">
                                                                                    <div class="ui-204" title="Grand Mumtaz"><a class="ui-205" href="#preview" role="button">Grand Mumtaz</a>
                                                                                    </div>
                                                                                    <div class="ui-206" title="Gulmarg, Jammu and Kashmir, India">Gulmarg
                                                                                    </div>,
                                                                                    <div class="ui-207" title="5 Star">5 Star
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210"><time class="ui-211">03 Nov</time><span class="ui-212">•</span>1N
                                                                        </td>
                                                                        <td class="ui-213">
                                                                            <div class="ui-131">
                                                                                <div class="ui-15" title="16 Oct, 2026 at 12:15 PM">
                                                                                    <div class="ui-0">
                                                                                        <div class="ui-214">
                                                                                            <div class="ui-215" title="By Sneha Email, 2 months ago"><span class="ui-122">Trip Dropped</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210">
                                                                            <div class="ui-216">
                                                                                <div class="ui-398">From: Initialized
                                                                                </div>
                                                                                <div class="ui-398">
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-217">
                                                                            <div class="ui-165" title="Auto-Dropped after Trip with 0/- cancellation charges">Auto-Dropped after Trip with 0/- cancellation charges
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-186" rowspan="2">
                                                                            <div class="ui-131">
                                                                                <h3 class="ui-187"><a class="ui-188" href="#preview">Mr. Abhijeet ji • <span class="ui-188">RJ</span></a>
                                                                                </h3>
                                                                                <div class="ui-57">
                                                                                    <div class="ui-58">
                                                                                        <div class="ui-189">#
                                                                                        </div>85718
                                                                                    </div><span class="ui-59">•</span>
                                                                                    <div class="ui-58" title="A Tour &amp; Travels">A Tour &amp; Travel
                                                                                    </div><span class="ui-59">•</span><span class="ui-58" title="INR 0"><sup class="ui-190">INR</sup>0</span>
                                                                                </div>
                                                                                <div class="ui-0"><time class="ui-98">21 Oct, 2026</time><span class="ui-97">•</span><time class="ui-98">3D</time><span class="ui-97">•</span>4A, 1C
                                                                                </div>
                                                                                <div class="ui-51">
                                                                                    <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-54" d="M19 9l-7 7-7-7">
                                                                                        </path>
                                                                                    </svg><time class="ui-54">on 12 Oct, 2026</time> by Rajesh Saini
                                                                                </div>
                                                                                <div class="ui-191">
                                                                                    <div class="ui-192">
                                                                                        <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-98" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                                                                            </path>
                                                                                        </svg>
                                                                                    </div>Rajesh Saini
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-195" colspan="5">
                                                                            <div class="ui-196">
                                                                                <div class="ui-197"><span class="ui-198"><span class="ui-199">0</span><span class="ui-200">/ 1 Booked</span></span><span class="ui-201">•</span><span class="ui-198"><span class="ui-199">0</span><span class="ui-200">/ 1 Voucher Sent</span></span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-186">
                                                                            <div class="ui-202">
                                                                                <div class="ui-203">
                                                                                    <div class="ui-204" title="Holiday Inn"><a class="ui-205" href="#preview" role="button">Holiday Inn</a>
                                                                                    </div>
                                                                                    <div class="ui-206" title="Jaipur, Rajasthan, India">Jaipur
                                                                                    </div>,
                                                                                    <div class="ui-207" title="5 Star">5 Star
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210"><time class="ui-211">21 Oct</time><span class="ui-212">•</span>2N
                                                                        </td>
                                                                        <td class="ui-213">
                                                                            <div class="ui-131">
                                                                                <div class="ui-15" title="12 Oct, 2026 at 04:24 PM">
                                                                                    <div class="ui-0">
                                                                                        <div class="ui-214">
                                                                                            <div class="ui-215" title="By Sneha Email, 2 months ago"><span class="ui-122">Trip Dropped</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210">
                                                                            <div class="ui-216">
                                                                                <div class="ui-398">From: Dropped
                                                                                </div>
                                                                                <div class="ui-398">
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-217">
                                                                            <div class="ui-165" title="Auto-Dropped after Trip with 0/- cancellation charges">Auto-Dropped after Trip with 0/- cancellation charges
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
