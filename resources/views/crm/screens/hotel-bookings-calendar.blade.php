@extends('layouts.travelcrm')

@section('title', 'Hotel Operational Calendar')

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
                                <div class="ui-1">
                                    <div class="ui-708">
                                        <svg class="ui-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path class="ui-9" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                            </path>
                                        </svg>
                                    </div><input class="ui-709" placeholder="Search..." type="search"><a class="ui-710" title="Advanced Filters" href="#preview" role="button">
                                    <svg class="ui-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-13" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                                        </path>
                                    </svg></a>
                                </div>
                            </section>
                        </div>
                        <div class="ui-0">
                            <div class="ui-0">
                                <div class="ui-219"><a class="ui-72" href="#preview" role="button">
                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-34" d="M19 9l-7 7-7-7">
                                        </path>
                                    </svg><sup class="ui-271">1</sup></a><a class="ui-72" href="#preview" role="button"><sup class="ui-271">1</sup>
                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-34" d="M19 9l-7 7-7-7">
                                        </path>
                                    </svg></a><a class="ui-123" href="{{ url('/screens/hotel-bookings.html') }}">
                                    <svg class="ui-272" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-125" d="M4 6h16M4 10h16M4 14h16M4 18h16">
                                        </path>
                                    </svg> List</a><a class="ui-179" title="Trip Quote &amp; Hotel Bookings Diff" href="{{ url('/screens/trip-quote-bookings-diff.html') }}"><span class="ui-180"><span class="ui-181">
                                    <svg class="ui-182" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-183" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                        </path>
                                    </svg></span><span class="ui-181">138</span></span></a>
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
                </div>
                <div class="ui-15">
                    <div class="ui-5">
                        <div class="ui-273">
                            <div class="ui-0">
                                <table class="ui-299">
                                    <thead class="ui-300">
                                        <tr class="ui-301">
                                            <td class="ui-302">
                                                <div class="ui-303">
                                                    <div class="ui-304">
                                                        <div class="ui-305">Mon
                                                        </div>
                                                    </div>
                                                    <div class="ui-306">
                                                        <div class="ui-307">14
                                                        </div>
                                                    </div>
                                                    <div class="ui-308">Dec, 2026
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-302">
                                                <div class="ui-303">
                                                    <div class="ui-304">
                                                        <div class="ui-305">Tue
                                                        </div>
                                                    </div>
                                                    <div class="ui-306">
                                                        <div class="ui-307">15
                                                        </div>
                                                    </div>
                                                    <div class="ui-308">Dec, 2026
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-302">
                                                <div class="ui-303">
                                                    <div class="ui-304">
                                                        <div class="ui-305">Wed
                                                        </div>
                                                    </div>
                                                    <div class="ui-306">
                                                        <div class="ui-307">16
                                                        </div>
                                                    </div>
                                                    <div class="ui-308">Dec, 2026
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-302">
                                                <div class="ui-303">
                                                    <div class="ui-304">
                                                        <div class="ui-305">Thu
                                                        </div>
                                                    </div>
                                                    <div class="ui-306">
                                                        <div class="ui-307">17
                                                        </div>
                                                    </div>
                                                    <div class="ui-308">Dec, 2026
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-302">
                                                <div class="ui-303">
                                                    <div class="ui-304">
                                                        <div class="ui-305">Fri
                                                        </div>
                                                    </div>
                                                    <div class="ui-306">
                                                        <div class="ui-307">18
                                                        </div>
                                                    </div>
                                                    <div class="ui-308">Dec, 2026
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-302">
                                                <div class="ui-303">
                                                    <div class="ui-304">
                                                        <div class="ui-305">Sat
                                                        </div>
                                                    </div>
                                                    <div class="ui-306">
                                                        <div class="ui-309" title="Today">19
                                                        </div>
                                                    </div>
                                                    <div class="ui-308">Dec, 2026
                                                    </div>
                                                </div>
                                                <div class="ui-711">
                                                </div>
                                            </td>
                                            <td class="ui-302">
                                                <div class="ui-311">
                                                    <div class="ui-312">
                                                        <div class="ui-313">Sun
                                                        </div>
                                                    </div>
                                                    <div class="ui-314">
                                                        <div class="ui-315">20
                                                        </div>
                                                    </div>
                                                    <div class="ui-316">Dec, 2026
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-302">
                                                <div class="ui-303">
                                                    <div class="ui-304">
                                                        <div class="ui-305">Mon
                                                        </div>
                                                    </div>
                                                    <div class="ui-306">
                                                        <div class="ui-307">21
                                                        </div>
                                                    </div>
                                                    <div class="ui-308">Dec, 2026
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-302">
                                                <div class="ui-303">
                                                    <div class="ui-304">
                                                        <div class="ui-305">Tue
                                                        </div>
                                                    </div>
                                                    <div class="ui-306">
                                                        <div class="ui-307">22
                                                        </div>
                                                    </div>
                                                    <div class="ui-308">Dec, 2026
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-302">
                                                <div class="ui-303">
                                                    <div class="ui-304">
                                                        <div class="ui-305">Wed
                                                        </div>
                                                    </div>
                                                    <div class="ui-306">
                                                        <div class="ui-307">23
                                                        </div>
                                                    </div>
                                                    <div class="ui-308">Dec, 2026
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-302">
                                                <div class="ui-303">
                                                    <div class="ui-304">
                                                        <div class="ui-305">Thu
                                                        </div>
                                                    </div>
                                                    <div class="ui-306">
                                                        <div class="ui-307">24
                                                        </div>
                                                    </div>
                                                    <div class="ui-308">Dec, 2026
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-302">
                                                <div class="ui-303">
                                                    <div class="ui-304">
                                                        <div class="ui-305">Fri
                                                        </div>
                                                    </div>
                                                    <div class="ui-306">
                                                        <div class="ui-307">25
                                                        </div>
                                                    </div>
                                                    <div class="ui-308">Dec, 2026
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="ui-301">
                                            <td class="ui-712">
                                                <div class="ui-713">
                                                    <div class="ui-714">
                                                        <div class="ui-715" title="6 Check-in &amp; 8 Check-out">
                                                            <p class="ui-716"><sup class="ui-717">IN</sup> 6
                                                            </p>
                                                            <p class="ui-716"><sup class="ui-717">OUT</sup> 8
                                                            </p>
                                                        </div>
                                                        <div class="ui-718" title="Booked RN: 3 • Pending RN: 7 • Total RN: 10">
                                                            <p class="ui-719">3
                                                            </p>+
                                                            <p class="ui-720">7
                                                            </p>=
                                                            <p class="ui-716">10
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-712">
                                                <div class="ui-713">
                                                    <div class="ui-714">
                                                        <div class="ui-715" title="5 Check-in &amp; 4 Check-out">
                                                            <p class="ui-716"><sup class="ui-717">IN</sup> 5
                                                            </p>
                                                            <p class="ui-716"><sup class="ui-717">OUT</sup> 4
                                                            </p>
                                                        </div>
                                                        <div class="ui-718" title="Booked RN: 13 • Pending RN: 2 • Total RN: 15">
                                                            <p class="ui-719">13
                                                            </p>+
                                                            <p class="ui-720">2
                                                            </p>=
                                                            <p class="ui-716">15
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-712">
                                                <div class="ui-713">
                                                    <div class="ui-714">
                                                        <div class="ui-715" title="10 Check-in &amp; 2 Check-out">
                                                            <p class="ui-716"><sup class="ui-717">IN</sup> 10
                                                            </p>
                                                            <p class="ui-716"><sup class="ui-717">OUT</sup> 2
                                                            </p>
                                                        </div>
                                                        <div class="ui-718" title="Booked RN: 31 • Pending RN: 2 • Total RN: 33">
                                                            <p class="ui-719">31
                                                            </p>+
                                                            <p class="ui-720">2
                                                            </p>=
                                                            <p class="ui-716">33
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-712">
                                                <div class="ui-713">
                                                    <div class="ui-714">
                                                        <div class="ui-715" title="15 Check-in &amp; 11 Check-out">
                                                            <p class="ui-716"><sup class="ui-717">IN</sup> 15
                                                            </p>
                                                            <p class="ui-716"><sup class="ui-717">OUT</sup> 11
                                                            </p>
                                                        </div>
                                                        <div class="ui-718" title="Booked RN: 22 • Pending RN: 19 • Total RN: 41">
                                                            <p class="ui-719">22
                                                            </p>+
                                                            <p class="ui-720">19
                                                            </p>=
                                                            <p class="ui-716">41
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-712">
                                                <div class="ui-713">
                                                    <div class="ui-714">
                                                        <div class="ui-715" title="12 Check-in &amp; 10 Check-out">
                                                            <p class="ui-716"><sup class="ui-717">IN</sup> 12
                                                            </p>
                                                            <p class="ui-716"><sup class="ui-717">OUT</sup> 10
                                                            </p>
                                                        </div>
                                                        <div class="ui-718" title="Booked RN: 17 • Pending RN: 29 • Total RN: 46">
                                                            <p class="ui-719">17
                                                            </p>+
                                                            <p class="ui-720">29
                                                            </p>=
                                                            <p class="ui-716">46
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-712">
                                                <div class="ui-713">
                                                    <div class="ui-714">
                                                        <div class="ui-715" title="15 Check-in &amp; 16 Check-out">
                                                            <p class="ui-716"><sup class="ui-717">IN</sup> 15
                                                            </p>
                                                            <p class="ui-716"><sup class="ui-717">OUT</sup> 16
                                                            </p>
                                                        </div>
                                                        <div class="ui-718" title="Booked RN: 13 • Pending RN: 31 • Total RN: 44">
                                                            <p class="ui-719">13
                                                            </p>+
                                                            <p class="ui-720">31
                                                            </p>=
                                                            <p class="ui-716">44
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-712">
                                                <div class="ui-713">
                                                    <div class="ui-714">
                                                        <div class="ui-715" title="6 Check-in &amp; 18 Check-out">
                                                            <p class="ui-716"><sup class="ui-717">IN</sup> 6
                                                            </p>
                                                            <p class="ui-716"><sup class="ui-717">OUT</sup> 18
                                                            </p>
                                                        </div>
                                                        <div class="ui-718" title="Booked RN: 11 • Pending RN: 8 • Total RN: 19">
                                                            <p class="ui-719">11
                                                            </p>+
                                                            <p class="ui-720">8
                                                            </p>=
                                                            <p class="ui-716">19
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-712">
                                                <div class="ui-713">
                                                    <div class="ui-714">
                                                        <div class="ui-715" title="5 Check-in &amp; 6 Check-out">
                                                            <p class="ui-716"><sup class="ui-717">IN</sup> 5
                                                            </p>
                                                            <p class="ui-716"><sup class="ui-717">OUT</sup> 6
                                                            </p>
                                                        </div>
                                                        <div class="ui-718" title="Booked RN: 8 • Pending RN: 8 • Total RN: 16">
                                                            <p class="ui-719">8
                                                            </p>+
                                                            <p class="ui-720">8
                                                            </p>=
                                                            <p class="ui-716">16
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-712">
                                                <div class="ui-713">
                                                    <div class="ui-714">
                                                        <div class="ui-715" title="2 Check-in &amp; 5 Check-out">
                                                            <p class="ui-716"><sup class="ui-717">IN</sup> 2
                                                            </p>
                                                            <p class="ui-716"><sup class="ui-717">OUT</sup> 5
                                                            </p>
                                                        </div>
                                                        <div class="ui-718" title="Booked RN: 6 • Pending RN: 4 • Total RN: 10">
                                                            <p class="ui-719">6
                                                            </p>+
                                                            <p class="ui-720">4
                                                            </p>=
                                                            <p class="ui-716">10
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-712">
                                                <div class="ui-713">
                                                    <div class="ui-714">
                                                        <div class="ui-715" title="8 Check-in &amp; 4 Check-out">
                                                            <p class="ui-716"><sup class="ui-717">IN</sup> 8
                                                            </p>
                                                            <p class="ui-716"><sup class="ui-717">OUT</sup> 4
                                                            </p>
                                                        </div>
                                                        <div class="ui-718" title="Booked RN: 14 • Pending RN: 3 • Total RN: 17">
                                                            <p class="ui-719">14
                                                            </p>+
                                                            <p class="ui-720">3
                                                            </p>=
                                                            <p class="ui-716">17
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-712">
                                                <div class="ui-713">
                                                    <div class="ui-714">
                                                        <div class="ui-715" title="11 Check-in &amp; 3 Check-out">
                                                            <p class="ui-716"><sup class="ui-717">IN</sup> 11
                                                            </p>
                                                            <p class="ui-716"><sup class="ui-717">OUT</sup> 3
                                                            </p>
                                                        </div>
                                                        <div class="ui-718" title="Booked RN: 18 • Pending RN: 13 • Total RN: 31">
                                                            <p class="ui-719">18
                                                            </p>+
                                                            <p class="ui-720">13
                                                            </p>=
                                                            <p class="ui-716">31
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="ui-712">
                                                <div class="ui-713">
                                                    <div class="ui-714">
                                                        <div class="ui-715" title="20 Check-in &amp; 7 Check-out">
                                                            <p class="ui-716"><sup class="ui-717">IN</sup> 20
                                                            </p>
                                                            <p class="ui-716"><sup class="ui-717">OUT</sup> 7
                                                            </p>
                                                        </div>
                                                        <div class="ui-718" title="Booked RN: 32 • Pending RN: 25 • Total RN: 57">
                                                            <p class="ui-719">32
                                                            </p>+
                                                            <p class="ui-720">25
                                                            </p>=
                                                            <p class="ui-716">57
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </thead>
                                    <tbody class="ui-317">
                                        <tr class="ui-318">
                                            <td class="ui-721" colspan="1"><a class="ui-722" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Gulmarg Zahgeer Continental-Gulmarg, Jammu and Kashmir, India">Gulmarg Zahgeer Continental
                                                        </p>
                                                        <div class="ui-726" title="Gulmarg • 4 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Gulmarg
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="3"><a class="ui-734" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Cherrapunjee Holiday Resort-Cherrapunji, Meghalaya, India">Cherrapunjee Holiday Resort
                                                        </p>
                                                        <div class="ui-726" title="Cherrapunji • 4 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="3 Stars">
                                                                <div class="ui-729" title="3 Stars">3
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Cherrapunji
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">5 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-735" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Hillside Resort &amp; Spa-Pahalgam, Jammu and Kashmir, India">Hillside Resort &amp; Spa
                                                        </p>
                                                        <div class="ui-726" title="Pahalgam • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="5 Stars">
                                                                <div class="ui-729" title="5 Stars">5
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Pahalgam
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-734" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Hotel Bell Elite (Family)-Port Blair, Andaman, India">Hotel Bell Elite (Family)
                                                        </p>
                                                        <div class="ui-726" title="Port Blair • 3 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Port Blair
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">3 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">7 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-736" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Hotel Sai Rain Tree-Guwahati, Assam, India">Hotel Sai Rain Tree
                                                        </p>
                                                        <div class="ui-726" title="Guwahati • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="3 Stars">
                                                                <div class="ui-729" title="3 Stars">3
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Guwahati
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-737" colspan="2"><a class="ui-738" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Golden Hopes Houseboat-Srinagar, Jammu and Kashmir, India">Golden Hopes Houseboat
                                                        </p>
                                                        <div class="ui-726" title="Srinagar • 6 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="5 Stars">
                                                                <div class="ui-729" title="5 Stars">5
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Srinagar
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">30 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                        </tr>
                                        <tr class="ui-318">
                                            <td class="ui-721" colspan="1"><a class="ui-722" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Como Uma Paro-Paro">Como Uma Paro
                                                        </p>
                                                        <div class="ui-726" title="Paro • 4 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="5 Stars">
                                                                <div class="ui-729" title="5 Stars">5
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Paro
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="3"><a class="ui-734" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Rain Bird Hotel-Port Blair">Rain Bird Hotel
                                                        </p>
                                                        <div class="ui-726" title="Port Blair • 4 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="3 Stars">
                                                                <div class="ui-729" title="3 Stars">3
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Port Blair
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="3"><a class="ui-735" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Gulmarg Zahgeer Continental-Gulmarg, Jammu and Kashmir, India">Gulmarg Zahgeer Continental
                                                        </p>
                                                        <div class="ui-726" title="Gulmarg • 4 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Gulmarg
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-735" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Hotel Abad Plaza-Cochin, Kerala, India">Hotel Abad Plaza
                                                        </p>
                                                        <div class="ui-726" title="Cochin • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Cochin
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="3"><a class="ui-734" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Holiday Inn-Jaipur, Rajasthan, India">Holiday Inn
                                                        </p>
                                                        <div class="ui-726" title="Jaipur • 4 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="5 Stars">
                                                                <div class="ui-729" title="5 Stars">5
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Jaipur
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">5 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                        </tr>
                                        <tr class="ui-318">
                                            <td class="ui-721" colspan="1"><a class="ui-722" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="dibyendu inn-Shilong">dibyendu inn
                                                        </p>
                                                        <div class="ui-726" title="Shilong • 4 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Shilong
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="3"><a class="ui-734" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Hotel Knight Inn Shillong-Shillong, Meghalaya, India">Hotel Knight Inn Shillong
                                                        </p>
                                                        <div class="ui-726" title="Shillong • 4 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="3 Stars">
                                                                <div class="ui-729" title="3 Stars">3
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Shillong
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="3"><a class="ui-734" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="The Tranquil Inn-Manali, Himachal Pradesh, India">The Tranquil Inn
                                                        </p>
                                                        <div class="ui-726" title="Manali • 4 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Manali
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-735" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Hillside Resort &amp; Spa-Pahalgam, Jammu and Kashmir, India">Hillside Resort &amp; Spa
                                                        </p>
                                                        <div class="ui-726" title="Pahalgam • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="5 Stars">
                                                                <div class="ui-729" title="5 Stars">5
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Pahalgam
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">5 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="3"><a class="ui-734" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Hyatt Place-Haridwar, Uttarakhand, India">Hyatt Place
                                                        </p>
                                                        <div class="ui-726" title="Haridwar • 4 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="5 Stars">
                                                                <div class="ui-729" title="5 Stars">5
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Haridwar
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                        </tr>
                                        <tr class="ui-318">
                                            <td class="ui-721" colspan="1"><a class="ui-722" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Hillside Resort &amp; Spa-Pahalgam, Jammu and Kashmir, India">Hillside Resort &amp; Spa
                                                        </p>
                                                        <div class="ui-726" title="Pahalgam • 4 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="5 Stars">
                                                                <div class="ui-729" title="5 Stars">5
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Pahalgam
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="3"><a class="ui-734" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Coniferous Hotel-Cherrapunji, Meghalaya, India">Coniferous Hotel
                                                        </p>
                                                        <div class="ui-726" title="Cherrapunji • 4 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Cherrapunji
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-735" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Seashell Neil-Neil Island, Andaman, India">Seashell Neil
                                                        </p>
                                                        <div class="ui-726" title="Neil Island • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Neil Island
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-735" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="BluSalzz Villa – Muhamma, Alleppey-Alleppey,Kerala India">BluSalzz Villa – Muhamma, Alleppey
                                                        </p>
                                                        <div class="ui-726" title="Alleppey • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="5 Stars">
                                                                <div class="ui-729" title="5 Stars">5
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Alleppey
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-735" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Rain Bird Hotel-Port Blair">Rain Bird Hotel
                                                        </p>
                                                        <div class="ui-726" title="Port Blair • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="3 Stars">
                                                                <div class="ui-729" title="3 Stars">3
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Port Blair
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-734" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Rain Bird Hotel-Port Blair">Rain Bird Hotel
                                                        </p>
                                                        <div class="ui-726" title="Port Blair • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="3 Stars">
                                                                <div class="ui-729" title="3 Stars">3
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Port Blair
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">5 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                        </tr>
                                        <tr class="ui-318">
                                            <td class="ui-721" colspan="1"><a class="ui-739" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Fortune Resort Kalimpong-Kalimpong, West Bengal, India">Fortune Resort Kalimpong
                                                        </p>
                                                        <div class="ui-726" title="Kalimpong • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="5 Stars">
                                                                <div class="ui-729" title="5 Stars">5
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Kalimpong
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="3"><a class="ui-734" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Coniferous Hotel-Cherrapunji, Meghalaya, India">Coniferous Hotel
                                                        </p>
                                                        <div class="ui-726" title="Cherrapunji • 4 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Cherrapunji
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-735" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Hotel Heiga VNS-Dawki, Meghalaya, India">Hotel Heiga VNS
                                                        </p>
                                                        <div class="ui-726" title="Dawki • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="3 Stars">
                                                                <div class="ui-729" title="3 Stars">3
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Dawki
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-734" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Kumarakom Beach Resort-Kumarakom,Kerala India">Kumarakom Beach Resort
                                                        </p>
                                                        <div class="ui-726" title="Kumarakom • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Kumarakom
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">6 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-740">
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-734" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Sarovar Portico-Srinagar, Jammu and Kashmir, India">Sarovar Portico
                                                        </p>
                                                        <div class="ui-726" title="Srinagar • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Srinagar
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">7 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-737" colspan="1"><a class="ui-741" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Havelock Exotica Beach Resort-Havelock, Andaman, India">Havelock Exotica Beach Resort
                                                        </p>
                                                        <div class="ui-726" title="Havelock • 4 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="3 Stars">
                                                                <div class="ui-729" title="3 Stars">3
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Havelock
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">5 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                        </tr>
                                        <tr class="ui-318">
                                            <td class="ui-721" colspan="1"><a class="ui-739" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Mansha regency-Port Blair">Mansha regency
                                                        </p>
                                                        <div class="ui-726" title="Port Blair • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Port Blair
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-740">
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-734" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Hotel Bell Elite (Family)-Port Blair, Andaman, India">Hotel Bell Elite (Family)
                                                        </p>
                                                        <div class="ui-726" title="Port Blair • 3 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Port Blair
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">3 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">7 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-735" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="River View Resort-Pahalgam, Jammu and Kashmir, India">River View Resort
                                                        </p>
                                                        <div class="ui-726" title="Pahalgam • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Pahalgam
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-733" colspan="2"><a class="ui-735" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Comrade Inn-Srinagar, Jammu and Kashmir, India">Comrade Inn
                                                        </p>
                                                        <div class="ui-726" title="Srinagar • 2 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="4 Stars">
                                                                <div class="ui-729" title="4 Stars">4
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Srinagar
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">4 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                            <td class="ui-740">
                                            </td>
                                            <td class="ui-737" colspan="3"><a class="ui-741" href="#preview">
                                                <div class="ui-723">
                                                    <div class="ui-724">
                                                        <p class="ui-725" title="Whostels Srinagar-Srinagar, Jammu and Kashmir, India">Whostels Srinagar
                                                        </p>
                                                        <div class="ui-726" title="Srinagar • 3 Room Night">
                                                            <div class="ui-727"><span class="ui-728" title="3 Stars">
                                                                <div class="ui-729" title="3 Stars">3
                                                                    <svg class="ui-730" viewBox="0 0 20 20" fill="currentColor">
                                                                        <path class="ui-731" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                                        </path>
                                                                    </svg>
                                                                </div></span><span class="ui-732">•</span>
                                                                <p class="ui-726">Srinagar
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">3 RN
                                                                </p><span class="ui-732">•</span>
                                                                <p class="ui-726">2 P
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div></a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
