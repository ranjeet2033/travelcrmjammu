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
                                <li class="ui-17"><a class="ui-18" href="{{ url('/screens/trips-ba9be503.html') }}">On Trip</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/trips-25e9865b.html') }}">Past Trips</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/trips-5b731677.html') }}">Canceled</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/trips-d4ffad46.html') }}">Dropped</a>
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
                                                    <p class="ui-26">Showing 1 - 15 of 22 Items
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
                                                                        <th class="ui-40">Source
                                                                        </th>
                                                                        <th class="ui-40">Details
                                                                        </th>
                                                                        <th class="ui-40">Guest
                                                                        </th>
                                                                        <th class="ui-90">Package
                                                                        </th>
                                                                        <th class="ui-90">Due
                                                                        </th>
                                                                        <th class="ui-40">Ops Team
                                                                        </th>
                                                                        <th class="ui-41">Tags
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="ui-42">
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-45" href="{{ url('/screens/trips-90252.html') }}"><span class="ui-46">
                                                                                <div class="ui-47">90252
                                                                                </div>
                                                                                <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                    </path>
                                                                                </svg></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0" title="leadstacmecorp@gmail.com">leadstacmecorp@gmail.com-7792@leadstacmecorp
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <p class="ui-56">Andaman
                                                                                </p>
                                                                                <div class="ui-0">
                                                                                    <div class="ui-98" title="Started on 12/19/2026, 12:00:00 AM"><span class="ui-501">First Day</span>
                                                                                    </div><span class="ui-97">•</span><time class="ui-98">4N, 5D</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0">Sembark Tech Pvt. Ltd. (Aditya Anand)
                                                                                    </div>
                                                                                    <div class="ui-51"><span class="ui-54">4A</span><span class="ui-253">•</span>
                                                                                        <div class="ui-52"><a class="ui-51" href="#preview">
                                                                                            <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-54" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div><span class="ui-253">•</span><a class="ui-69" href="#preview">
                                                                                        <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-54" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64"><span class="ui-100" title="INR 1,47,460"><sup class="ui-103">INR</sup>1,47,460</span>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99"><a class="ui-100" href="{{ url('/screens/trips-90252-accounting-payments.html') }}">
                                                                            <div class="ui-1293"><span class="ui-1294" title="INR 73,730">73,730</span>
                                                                            </div></a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">Aditya Anand
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                            <div class="ui-588"><span class="ui-589" title="5 Dec, 2026">Group Booking</span><span class="ui-590" title="7 Dec, 2026">Refferal Lead</span>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                <div class="ui-47">90125
                                                                                </div>
                                                                                <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                    </path>
                                                                                </svg></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0" title="Direct Query">DQ
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <p class="ui-56">Andaman
                                                                                </p>
                                                                                <div class="ui-0">
                                                                                    <div class="ui-98" title="Started on 12/18/2026, 12:00:00 AM"><span class="ui-505">2nd Day</span>
                                                                                    </div><span class="ui-97">•</span><time class="ui-98">5N, 6D</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0">Mr. Akash Singh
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
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64"><span class="ui-100" title="INR 1,07,570"><sup class="ui-103">INR</sup>1,07,570</span>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-1295">
                                                                                <svg class="ui-1296" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-1297" d="M5 13l4 4L19 7">
                                                                                    </path>
                                                                                </svg> Received
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">Akash Singh
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-45" href="{{ url('/screens/trips-89649.html') }}"><span class="ui-46">
                                                                                <div class="ui-47">89649
                                                                                </div>
                                                                                <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                    </path>
                                                                                </svg></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0" title="A Tour &amp; Travels">A Tour &amp; Travel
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
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <p class="ui-56">North East
                                                                                </p>
                                                                                <div class="ui-0">
                                                                                    <div class="ui-98" title="Started on 12/18/2026, 12:00:00 AM"><span class="ui-505">2nd Day</span>
                                                                                    </div><span class="ui-97">•</span><time class="ui-98">5N, 6D</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0">Mr. Sudeep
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
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64"><span class="ui-100" title="INR 65,210"><sup class="ui-103">INR</sup>65,210</span>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99"><a class="ui-100" href="{{ url('/screens/trips-89649-accounting-payments.html') }}">
                                                                            <div class="ui-1280">
                                                                                <div class="ui-1281">
                                                                                    <svg class="ui-1282" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-1283" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                                                                        </path>
                                                                                    </svg>
                                                                                </div><span class="ui-400" title="INR 32,605">32,605</span>
                                                                            </div></a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">Smeet Ajudiya
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                <div class="ui-47">84390
                                                                                </div>
                                                                                <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                    </path>
                                                                                </svg></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0" title="Prakash Travels">Prakash-5742@leadstacmecorp
                                                                                </div>
                                                                                <div class="ui-67">
                                                                                    <div class="ui-51">Adam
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
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <p class="ui-56">Flight
                                                                                </p>
                                                                                <div class="ui-0">
                                                                                    <div class="ui-98" title="Started on 12/18/2026, 12:00:00 AM"><span class="ui-505">2nd Day</span>
                                                                                    </div><span class="ui-97">•</span><time class="ui-98">6N, 7D</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-51"><span class="ui-54">2A, 2C</span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64"><span class="ui-100" title="INR 25,000"><sup class="ui-103">INR</sup>25,000</span>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-1295">
                                                                                <svg class="ui-1296" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-1297" d="M5 13l4 4L19 7">
                                                                                    </path>
                                                                                </svg> Received
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">Smeet Ajudiya
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                            <div class="ui-588"><span class="ui-590" title="28 Sep, 2026">Flights Booked</span><span class="ui-590" title="28 Sep, 2026">Refferal Lead</span>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-45" href="{{ url('/screens/trips-89576.html') }}"><span class="ui-46">
                                                                                <div class="ui-47">89576
                                                                                </div>
                                                                                <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                    </path>
                                                                                </svg></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0" title="Reference Query">RQ
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <p class="ui-56">Kashmir
                                                                                </p>
                                                                                <div class="ui-0">
                                                                                    <div class="ui-98" title="Started on 12/17/2026, 12:00:00 AM"><span class="ui-505">3rd Day</span>
                                                                                    </div><span class="ui-97">•</span><time class="ui-98">4N, 5D</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0">Mr. Piyush Dabi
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
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-64"><span class="ui-100" title="INR 73,520"><sup class="ui-103">INR</sup>73,520</span>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99"><a class="ui-100" href="{{ url('/screens/trips-89576-accounting-payments.html') }}">
                                                                            <div class="ui-1280">
                                                                                <div class="ui-1281">
                                                                                    <svg class="ui-1282" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-1283" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                                                                        </path>
                                                                                    </svg>
                                                                                </div><span class="ui-400" title="INR 73,520">73,520</span>
                                                                            </div></a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">Aditya Anand
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                            <div class="ui-588"><span class="ui-590" title="27 Nov, 2026">Refferal Lead</span>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                <div class="ui-47">89220
                                                                                </div>
                                                                                <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                    </path>
                                                                                </svg></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0" title="A Tour &amp; Travels">A Tour &amp; Travel-Rajat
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
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <p class="ui-56">Kerala
                                                                                </p>
                                                                                <div class="ui-0">
                                                                                    <div class="ui-98" title="Started on 12/17/2026, 12:00:00 AM"><span class="ui-505">3rd Day</span>
                                                                                    </div><span class="ui-97">•</span><time class="ui-98">6N, 7D</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0">Mr. Rajesh Saini
                                                                                    </div>
                                                                                    <div class="ui-51"><span class="ui-54">5A, 1C</span><span class="ui-253">•</span>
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
                                                                        <td class="ui-99">
                                                                            <div class="ui-64"><span class="ui-100" title="INR 1,41,000"><sup class="ui-103">INR</sup>1,41,000</span>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99">
                                                                            <div class="ui-1295">
                                                                                <svg class="ui-1296" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-1297" d="M5 13l4 4L19 7">
                                                                                    </path>
                                                                                </svg> Received
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">Company Admin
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
