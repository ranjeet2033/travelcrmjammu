@extends('layouts.travelcrm')

@section('title', 'Trip Operational Calendar')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-1">
                <div class="ui-2">
                    <div class="ui-0">
                        <h2 class="ui-3">Operational Bookings
                        </h2>
                    </div>
                    <div class="ui-4">
                        <div class="ui-5">
                            <section class="ui-0" aria-label="Primary">
                                <div class="ui-270">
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
                            <div class="ui-0">
                                <div class="ui-219"><a class="ui-72" href="#preview" role="button">
                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-34" d="M19 9l-7 7-7-7">
                                        </path>
                                    </svg><sup class="ui-271">1</sup></a><a class="ui-72" href="#preview" role="button"><sup class="ui-271">1</sup>
                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-34" d="M19 9l-7 7-7-7">
                                        </path>
                                    </svg></a><a class="ui-123" href="{{ url('/screens/operational-bookings.html') }}">
                                    <svg class="ui-272" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-125" d="M4 6h16M4 10h16M4 14h16M4 18h16">
                                        </path>
                                    </svg> List</a><a class="ui-179" title="Trip Quote &amp; Cab Bookings Diff" href="{{ url('/screens/trip-quote-bookings-diff.html') }}"><span class="ui-180"><span class="ui-181">
                                    <svg class="ui-182" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-183" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                        </path>
                                    </svg></span><span class="ui-181">32</span></span></a>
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
                            <div class="ui-274">
                                <div class="ui-1">
                                    <div class="ui-275">
                                        <div class="ui-276">
                                            <div class="ui-277">
                                            </div>
                                        </div>
                                        <div class="ui-278">
                                            <div class="ui-279">
                                            </div>
                                        </div>
                                        <div class="ui-276">
                                            <div class="ui-280">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-281">
                                        <div class="ui-282">
                                            <div class="ui-283">
                                            </div>
                                        </div>
                                        <div class="ui-284">
                                            <div class="ui-285">
                                            </div>
                                        </div>
                                        <div class="ui-282">
                                            <div class="ui-286">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-287">
                                        <div class="ui-288">
                                            <div class="ui-289">
                                            </div>
                                        </div>
                                        <div class="ui-290">
                                            <div class="ui-291">
                                            </div>
                                        </div>
                                        <div class="ui-288">
                                            <div class="ui-292">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-293">
                                        <div class="ui-294">
                                            <div class="ui-295">
                                            </div>
                                        </div>
                                        <div class="ui-296">
                                            <div class="ui-297">
                                            </div>
                                        </div>
                                        <div class="ui-294">
                                            <div class="ui-298">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="ui-0">
                                <table class="ui-299">
                                    <thead class="ui-300">
                                        <tr class="ui-301">
                                            <td class="ui-302"><a class="ui-303" title="Click to view bookings for Mon 14 Dec, 2026" href="#preview">
                                                <div class="ui-304">
                                                    <div class="ui-305">Mon
                                                    </div>
                                                </div>
                                                <div class="ui-306">
                                                    <div class="ui-307">14
                                                    </div>
                                                </div>
                                                <div class="ui-308">Dec, 2026
                                                </div></a>
                                            </td>
                                            <td class="ui-302"><a class="ui-303" title="Click to view bookings for Tue 15 Dec, 2026" href="#preview">
                                                <div class="ui-304">
                                                    <div class="ui-305">Tue
                                                    </div>
                                                </div>
                                                <div class="ui-306">
                                                    <div class="ui-307">15
                                                    </div>
                                                </div>
                                                <div class="ui-308">Dec, 2026
                                                </div></a>
                                            </td>
                                            <td class="ui-302"><a class="ui-303" title="Click to view bookings for Wed 16 Dec, 2026" href="#preview">
                                                <div class="ui-304">
                                                    <div class="ui-305">Wed
                                                    </div>
                                                </div>
                                                <div class="ui-306">
                                                    <div class="ui-307">16
                                                    </div>
                                                </div>
                                                <div class="ui-308">Dec, 2026
                                                </div></a>
                                            </td>
                                            <td class="ui-302"><a class="ui-303" title="Click to view bookings for Thu 17 Dec, 2026" href="#preview">
                                                <div class="ui-304">
                                                    <div class="ui-305">Thu
                                                    </div>
                                                </div>
                                                <div class="ui-306">
                                                    <div class="ui-307">17
                                                    </div>
                                                </div>
                                                <div class="ui-308">Dec, 2026
                                                </div></a>
                                            </td>
                                            <td class="ui-302"><a class="ui-303" title="Click to view bookings for Fri 18 Dec, 2026" href="#preview">
                                                <div class="ui-304">
                                                    <div class="ui-305">Fri
                                                    </div>
                                                </div>
                                                <div class="ui-306">
                                                    <div class="ui-307">18
                                                    </div>
                                                </div>
                                                <div class="ui-308">Dec, 2026
                                                </div></a>
                                            </td>
                                            <td class="ui-302"><a class="ui-303" title="Click to view bookings for Sat 19 Dec, 2026" href="#preview">
                                                <div class="ui-304">
                                                    <div class="ui-305">Sat
                                                    </div>
                                                </div>
                                                <div class="ui-306">
                                                    <div class="ui-309" title="Today">19
                                                    </div>
                                                </div>
                                                <div class="ui-308">Dec, 2026
                                                </div></a>
                                                <div class="ui-310">
                                                </div>
                                            </td>
                                            <td class="ui-302"><a class="ui-311" title="Click to view bookings for Sun 20 Dec, 2026" href="#preview">
                                                <div class="ui-312">
                                                    <div class="ui-313">Sun
                                                    </div>
                                                </div>
                                                <div class="ui-314">
                                                    <div class="ui-315">20
                                                    </div>
                                                </div>
                                                <div class="ui-316">Dec, 2026
                                                </div></a>
                                            </td>
                                            <td class="ui-302"><a class="ui-303" title="Click to view bookings for Mon 21 Dec, 2026" href="#preview">
                                                <div class="ui-304">
                                                    <div class="ui-305">Mon
                                                    </div>
                                                </div>
                                                <div class="ui-306">
                                                    <div class="ui-307">21
                                                    </div>
                                                </div>
                                                <div class="ui-308">Dec, 2026
                                                </div></a>
                                            </td>
                                            <td class="ui-302"><a class="ui-303" title="Click to view bookings for Tue 22 Dec, 2026" href="#preview">
                                                <div class="ui-304">
                                                    <div class="ui-305">Tue
                                                    </div>
                                                </div>
                                                <div class="ui-306">
                                                    <div class="ui-307">22
                                                    </div>
                                                </div>
                                                <div class="ui-308">Dec, 2026
                                                </div></a>
                                            </td>
                                            <td class="ui-302"><a class="ui-303" title="Click to view bookings for Wed 23 Dec, 2026" href="#preview">
                                                <div class="ui-304">
                                                    <div class="ui-305">Wed
                                                    </div>
                                                </div>
                                                <div class="ui-306">
                                                    <div class="ui-307">23
                                                    </div>
                                                </div>
                                                <div class="ui-308">Dec, 2026
                                                </div></a>
                                            </td>
                                            <td class="ui-302"><a class="ui-303" title="Click to view bookings for Thu 24 Dec, 2026" href="#preview">
                                                <div class="ui-304">
                                                    <div class="ui-305">Thu
                                                    </div>
                                                </div>
                                                <div class="ui-306">
                                                    <div class="ui-307">24
                                                    </div>
                                                </div>
                                                <div class="ui-308">Dec, 2026
                                                </div></a>
                                            </td>
                                            <td class="ui-302"><a class="ui-303" title="Click to view bookings for Fri 25 Dec, 2026" href="#preview">
                                                <div class="ui-304">
                                                    <div class="ui-305">Fri
                                                    </div>
                                                </div>
                                                <div class="ui-306">
                                                    <div class="ui-307">25
                                                    </div>
                                                </div>
                                                <div class="ui-308">Dec, 2026
                                                </div></a>
                                            </td>
                                        </tr>
                                    </thead>
                                    <tbody class="ui-317">
                                        <tr class="ui-318">
                                            <td class="ui-319" colspan="12">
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
