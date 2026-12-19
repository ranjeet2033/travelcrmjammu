@extends('layouts.travelcrm')

@section('title', 'Trips List')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-1">
                <div class="ui-2">
                    <div class="ui-0">
                        <h2 class="ui-3">Trips
                        </h2>
                    </div>
                    <div class="ui-4">
                        <div class="ui-5">
                            <section class="ui-0" aria-label="Primary">
                                <div class="ui-6">
                                    <div class="ui-7">
                                        <svg class="ui-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path class="ui-9" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                            </path>
                                        </svg>
                                    </div><input class="ui-10" placeholder="Search by id, guest, phone numbers..." type="search"><a class="ui-11" title="Advanced Filters" href="#preview" role="button">
                                    <svg class="ui-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-13" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                                        </path>
                                    </svg></a>
                                </div>
                            </section>
                        </div>
                        <div class="ui-0"><a class="ui-14" href="{{ url('/screens/trips-new.html') }}">Add New Query</a>
                        </div>
                    </div>
                </div>
                <div class="ui-15">
                    <div class="ui-5">
                        <div class="ui-15">
                            <ul class="ui-16">
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/trips.html') }}">New Query</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/trips-86634ca8.html') }}">In Progress</a>
                                </li>
                                <li class="ui-1292"><a class="ui-18" href="{{ url('/screens/trips-2643b234.html') }}">On Hold</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/trips-477ebf13.html') }}">Converted</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/trips-ba9be503.html') }}">On Trip</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/trips-25e9865b.html') }}">Past Trips</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/trips-5b731677.html') }}">Canceled</a>
                                </li>
                                <li class="ui-17"><a class="ui-18" href="{{ url('/screens/trips-d4ffad46.html') }}">Dropped</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" title="All" href="{{ url('/screens/trips-40936e19.html') }}">All</a>
                                </li>
                            </ul>
                            <div class="ui-5">
                                <div class="ui-21">
                                    <div class="ui-22">
                                        <div class="ui-23">
                                            <div class="ui-24">
                                                <div class="ui-25">
                                                    <p class="ui-26">Showing 1 - 15 of 26 Items
                                                    </p><a class="ui-27" href="#preview" role="button">
                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                        </path>
                                                    </svg></a>
                                                </div>
                                                <div class="ui-30">
                                                    <div class="ui-1"><a class="ui-32" href="#preview" role="button">
                                                        <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path class="ui-34" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                            </path>
                                                        </svg></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ui-1">
                                                <div class="ui-22">
                                                    <div class="ui-0">
                                                        <div class="ui-35">
                                                            <table class="ui-36">
                                                                <thead class="ui-37">
                                                                    <tr class="ui-38">
                                                                        <th class="ui-39">ID
                                                                        </th>
                                                                        <th class="ui-40">Guest Details
                                                                        </th>
                                                                        <th class="ui-40">Reason
                                                                        </th>
                                                                        <th class="ui-90">Package
                                                                        </th>
                                                                        <th class="ui-90">Charges
                                                                        </th>
                                                                        <th class="ui-90">Refund
                                                                        </th>
                                                                        <th class="ui-41">Tags
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="ui-42">
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                    <div class="ui-47">85946
                                                                                    </div>
                                                                                    <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                        </path>
                                                                                    </svg></span></a>
                                                                                </div>
                                                                                <div class="ui-57">
                                                                                    <div class="ui-1300">
                                                                                        <div class="ui-57" title="Direct Call">Direct Call
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0">Mr. keshab ji
                                                                                    </div>
                                                                                    <div class="ui-51"><span class="ui-54">4A</span><span class="ui-253">•</span>
                                                                                        <div class="ui-52"><a class="ui-51" href="#preview">
                                                                                            <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-54" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-57">KSMR<span class="ui-59">•</span><time class="ui-58">31 Oct, 2026</time><span class="ui-59">•</span><time class="ui-58">4N, 5D</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-1299">Family Reason
                                                                                </div>
                                                                                <div class="ui-51">Sneha Email<span class="ui-253">•</span><time class="ui-54">on 16 Oct, 2026</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64">
                                                                                <div class="ui-64" title="null Quotes"><span class="ui-100" title="INR 1,01,880"><sup class="ui-103">INR</sup>1,01,880</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64"><span class="ui-100" title="INR 15,000">15,000</span>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                        </td>
                                                                        <td class="ui-63">
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                    <div class="ui-47">85516
                                                                                    </div>
                                                                                    <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                        </path>
                                                                                    </svg></span></a>
                                                                                </div>
                                                                                <div class="ui-57">
                                                                                    <div class="ui-1300">
                                                                                        <div class="ui-57" title="Direct Call">Direct Call
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0">Mr. Sriram ji
                                                                                    </div>
                                                                                    <div class="ui-51"><span class="ui-54">4A, 1C</span><span class="ui-253">•</span>
                                                                                        <div class="ui-52"><a class="ui-51" href="#preview">
                                                                                            <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-54" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-57">KSMR<span class="ui-59">•</span><time class="ui-58">18 Nov, 2026</time><span class="ui-59">•</span><time class="ui-58">5N, 6D</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-1299">Family Reason
                                                                                </div>
                                                                                <div class="ui-51">Sneha Email<span class="ui-253">•</span><time class="ui-54">on 12 Oct, 2026</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64">
                                                                                <div class="ui-64" title="null Quotes"><span class="ui-100" title="INR 10,83,630"><sup class="ui-103">INR</sup>10,83,630</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                        </td>
                                                                        <td class="ui-99">
                                                                        </td>
                                                                        <td class="ui-63">
                                                                            <div class="ui-588"><span class="ui-1279" title="9 Oct, 2026">Hot</span><span class="ui-590" title="9 Oct, 2026">Flights Booked</span>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                    <div class="ui-47">85684
                                                                                    </div>
                                                                                    <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                        </path>
                                                                                    </svg></span></a>
                                                                                </div>
                                                                                <div class="ui-57">
                                                                                    <div class="ui-1300">
                                                                                        <div class="ui-57" title="A Tour &amp; Travels">A Tour &amp; Travel
                                                                                        </div>
                                                                                        <div class="ui-67">
                                                                                            <div class="ui-51">Mr. Balram Sharma
                                                                                            </div>
                                                                                            <div class="ui-57">
                                                                                                <div class="ui-68"><a class="ui-51" href="#preview">
                                                                                                    <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                        <path class="ui-54" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                                        </path>
                                                                                                    </svg></a>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-57"><a class="ui-69" href="#preview">
                                                                                                <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-54" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                                                                    </path>
                                                                                                </svg></a>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-51"><span class="ui-54">4A</span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-57">HP<span class="ui-59">•</span><time class="ui-58">30 Oct, 2026</time><span class="ui-59">•</span><time class="ui-58">4N, 5D</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-1299">Family Reason
                                                                                </div>
                                                                                <div class="ui-51">Sneha Email<span class="ui-253">•</span><time class="ui-54">on 12 Oct, 2026</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64">
                                                                                <div class="ui-64" title="null Quotes"><span class="ui-100" title="INR 69,620"><sup class="ui-103">INR</sup>69,620</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                        </td>
                                                                        <td class="ui-99">
                                                                        </td>
                                                                        <td class="ui-63">
                                                                            <div class="ui-588"><span class="ui-589" title="12 Oct, 2026">Transport Bookings</span>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                    <div class="ui-47">85672
                                                                                    </div>
                                                                                    <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                        </path>
                                                                                    </svg></span></a>
                                                                                </div>
                                                                                <div class="ui-57">
                                                                                    <div class="ui-1300">
                                                                                        <div class="ui-57" title="Direct Call">Direct Call
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0">Mr. Ashiq bhai
                                                                                    </div>
                                                                                    <div class="ui-51"><span class="ui-54">4A, 2C</span><span class="ui-253">•</span>
                                                                                        <div class="ui-52"><a class="ui-51" href="#preview">
                                                                                            <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-54" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-57">KSMR<span class="ui-59">•</span><time class="ui-58">11 Nov, 2026</time><span class="ui-59">•</span><time class="ui-58">5N, 6D</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-1299">Family Reason
                                                                                </div>
                                                                                <div class="ui-51">Sneha Email<span class="ui-253">•</span><time class="ui-54">on 12 Oct, 2026</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64">
                                                                                <div class="ui-64" title="null Quotes"><span class="ui-100" title="INR 1,55,360"><sup class="ui-103">INR</sup>1,55,360</span>
                                                                                </div>
                                                                                <div class="ui-1301" title="Paid">
                                                                                    <svg class="ui-1302" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-1303" d="M5 13l4 4L19 7">
                                                                                        </path>
                                                                                    </svg><span class="ui-1303" title="INR 46,610">46,610</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64"><span class="ui-100" title="INR 0">0</span>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64">
                                                                                <div class="ui-64"><span class="ui-100" title="INR 46,610">46,610</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                            <div class="ui-588"><span class="ui-1279" title="12 Oct, 2026">Hot</span><span class="ui-590" title="12 Oct, 2026">Flights Booked</span>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                    <div class="ui-47">85714
                                                                                    </div>
                                                                                    <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                        </path>
                                                                                    </svg></span></a>
                                                                                </div>
                                                                                <div class="ui-57">
                                                                                    <div class="ui-1300">
                                                                                        <div class="ui-57" title="Reference Query">RQ
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0">Mr. Amit
                                                                                    </div>
                                                                                    <div class="ui-51"><span class="ui-54">4A</span><span class="ui-253">•</span>
                                                                                        <div class="ui-52"><a class="ui-51" href="#preview">
                                                                                            <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-54" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-57">KSMR<span class="ui-59">•</span><time class="ui-58">28 Oct, 2026</time><span class="ui-59">•</span><time class="ui-58">4N, 5D</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-1299">Family Reason
                                                                                </div>
                                                                                <div class="ui-51">Sneha Email<span class="ui-253">•</span><time class="ui-54">on 12 Oct, 2026</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64">
                                                                                <div class="ui-64" title="null Quotes"><span class="ui-100" title="INR 84,920"><sup class="ui-103">INR</sup>84,920</span>
                                                                                </div>
                                                                                <div class="ui-1301" title="Paid">
                                                                                    <svg class="ui-1302" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-1303" d="M5 13l4 4L19 7">
                                                                                        </path>
                                                                                    </svg><span class="ui-1303" title="INR 25,480">25,480</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64"><span class="ui-100" title="INR 10,000">10,000</span>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64">
                                                                                <div class="ui-64"><span class="ui-100" title="INR 15,480">15,480</span>
                                                                                </div>
                                                                                <div class="ui-1301">
                                                                                    <div class="ui-1304"><span class="ui-501">Refunded</span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                    <div class="ui-47">85718
                                                                                    </div>
                                                                                    <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                        </path>
                                                                                    </svg></span></a>
                                                                                </div>
                                                                                <div class="ui-57">
                                                                                    <div class="ui-1300">
                                                                                        <div class="ui-57" title="A Tour &amp; Travels">A Tour &amp; Travel
                                                                                        </div>
                                                                                        <div class="ui-67">
                                                                                            <div class="ui-51">sneha
                                                                                            </div>
                                                                                            <div class="ui-57">
                                                                                                <div class="ui-68"><a class="ui-51" href="#preview">
                                                                                                    <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                        <path class="ui-54" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                                        </path>
                                                                                                    </svg></a>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="ui-57"><a class="ui-69" href="#preview">
                                                                                                <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-54" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                                                                    </path>
                                                                                                </svg></a>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0">Mr. Abhijeet ji
                                                                                    </div>
                                                                                    <div class="ui-51"><span class="ui-54">4A, 1C</span><span class="ui-253">•</span>
                                                                                        <div class="ui-52"><a class="ui-51" href="#preview">
                                                                                            <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-54" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-57">RJ<span class="ui-59">•</span><time class="ui-58">21 Oct, 2026</time><span class="ui-59">•</span><time class="ui-58">2N, 3D</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-1299">Family Reason
                                                                                </div>
                                                                                <div class="ui-51">Sneha Email<span class="ui-253">•</span><time class="ui-54">on 12 Oct, 2026</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64">
                                                                                <div class="ui-64" title="null Quotes"><span class="ui-100" title="INR 33,600"><sup class="ui-103">INR</sup>33,600</span>
                                                                                </div>
                                                                                <div class="ui-1301" title="Paid">
                                                                                    <svg class="ui-1302" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-1303" d="M5 13l4 4L19 7">
                                                                                        </path>
                                                                                    </svg><span class="ui-1303" title="INR 16,800">16,800</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64"><span class="ui-100" title="INR 0">0</span>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64">
                                                                                <div class="ui-64"><span class="ui-100" title="INR 16,800">16,800</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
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
