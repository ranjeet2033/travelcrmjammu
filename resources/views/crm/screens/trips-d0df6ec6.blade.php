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
                                    </div><input class="ui-1424" placeholder="Search by id, guest, phone numbers..." type="search"><a class="ui-1425" title="Reset Filters" href="#preview" role="button">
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
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/trips-2643b234.html') }}">On Hold</a>
                                </li>
                                <li class="ui-17"><a class="ui-18" href="{{ url('/screens/trips-477ebf13.html') }}">Converted</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/trips-ba9be503.html') }}">On Trip</a>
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
                                                    <p class="ui-26">Showing 1 - 15 of 33 Items
                                                    </p><a class="ui-27" href="#preview" role="button">
                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                        </path>
                                                    </svg></a>
                                                </div>
                                                <div class="ui-30">
                                                    <div class="ui-1"><a class="ui-31" title="Change Sorting Order" href="#preview" role="button">Sort By 
                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path class="ui-29" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4">
                                                            </path>
                                                        </svg>: Start Date : Ascending</a>
                                                    </div>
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
                                                                        <th class="ui-40">Package
                                                                        </th>
                                                                        <th class="ui-90">Due
                                                                        </th>
                                                                        <th class="ui-40">Team
                                                                        </th>
                                                                        <th class="ui-41">Tags
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="ui-42">
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                <div class="ui-47">90973
                                                                                </div>
                                                                                <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                    </path>
                                                                                </svg></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0" title="ABC Corporation">ABCCORP
                                                                                </div>
                                                                                <div class="ui-67">
                                                                                    <div class="ui-51">Rajesh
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
                                                                                <p class="ui-56">Sikkim-Darjeeling
                                                                                </p>
                                                                                <div class="ui-51"><time class="ui-54">21 Dec, 2026</time><span class="ui-253">•</span><time class="ui-54">6N, 7D</time>
                                                                                </div>
                                                                                <div class="ui-269">Starts <time class="ui-942">in a day</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-51"><span class="ui-54">4A</span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0"><span class="ui-98" title="INR 49,000"><sup class="ui-473">INR</sup>49,000</span>
                                                                                    </div>
                                                                                    <div class="ui-51"><time class="ui-54">a day ago</time>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99"><a class="ui-100" href="#preview">
                                                                            <div class="ui-1280">
                                                                                <div class="ui-1281">
                                                                                    <svg class="ui-1282" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-1283" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                                                                        </path>
                                                                                    </svg>
                                                                                </div><span class="ui-400" title="INR 49,000">49,000</span>
                                                                            </div></a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-62">Saptrishi Saha
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                <div class="ui-47">91205
                                                                                </div>
                                                                                <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                    </path>
                                                                                </svg></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0" title="Direct Call">Direct Call
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <p class="ui-56">Sikkim-Darjeeling
                                                                                </p>
                                                                                <div class="ui-51"><time class="ui-54">23 Dec, 2026</time><span class="ui-253">•</span><time class="ui-54">4N, 5D</time>
                                                                                </div>
                                                                                <div class="ui-269">Starts <time class="ui-942">in 3 days</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0">Mr. shibu sir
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
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0"><span class="ui-98" title="INR 57,750"><sup class="ui-473">INR</sup>57,750</span>
                                                                                    </div>
                                                                                    <div class="ui-51"><time class="ui-54">2 days ago</time>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99"><a class="ui-100" href="#preview">
                                                                            <div class="ui-1293"><span class="ui-1294" title="INR 46,200">46,200</span>
                                                                            </div></a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-62">Saptrishi Saha
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                            <div class="ui-588"><span class="ui-1279" title="17 Dec, 2026">Hot</span>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                <div class="ui-47">90415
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
                                                                                <p class="ui-56">Sikkim-Darjeeling
                                                                                </p>
                                                                                <div class="ui-51"><time class="ui-54">23 Dec, 2026</time><span class="ui-253">•</span><time class="ui-54">4N, 5D</time>
                                                                                </div>
                                                                                <div class="ui-269">Starts <time class="ui-942">in 3 days</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0">Mr. Dipak Ji
                                                                                    </div>
                                                                                    <div class="ui-51"><span class="ui-54">4A, 2C</span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0"><span class="ui-98" title="INR 1,00,640"><sup class="ui-473">INR</sup>1,00,640</span>
                                                                                    </div>
                                                                                    <div class="ui-51"><time class="ui-54">11 days ago</time>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99"><a class="ui-100" href="#preview">
                                                                            <div class="ui-1293"><span class="ui-1294" title="INR 50,320">50,320</span>
                                                                            </div></a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-62">Akash Singh
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                            <div class="ui-588"><span class="ui-1279" title="8 Dec, 2026">Customisation Requested</span>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                <div class="ui-47">90391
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
                                                                                <p class="ui-56">North East
                                                                                </p>
                                                                                <div class="ui-51"><time class="ui-54">23 Dec, 2026</time><span class="ui-253">•</span><time class="ui-54">5N, 6D</time>
                                                                                </div>
                                                                                <div class="ui-269">Starts <time class="ui-942">in 3 days</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0">Mr. Biki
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
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0"><span class="ui-98" title="INR 91,140"><sup class="ui-473">INR</sup>91,140</span>
                                                                                    </div>
                                                                                    <div class="ui-51"><time class="ui-54">11 days ago</time>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-99"><a class="ui-100" href="#preview">
                                                                            <div class="ui-1293"><span class="ui-1294" title="INR 61,140">61,140</span>
                                                                            </div></a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-62">Kuldeep
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                <div class="ui-47">89922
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
                                                                                <div class="ui-51"><time class="ui-54">23 Dec, 2026</time><span class="ui-253">•</span><time class="ui-54">4N, 5D</time>
                                                                                </div>
                                                                                <div class="ui-269">Starts <time class="ui-942">in 3 days</time>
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
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0"><span class="ui-98" title="INR 95,360"><sup class="ui-473">INR</sup>95,360</span>
                                                                                    </div>
                                                                                    <div class="ui-51"><time class="ui-54">17 days ago</time>
                                                                                    </div>
                                                                                </div>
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
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-62">Aditya Anand
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                            <div class="ui-588"><span class="ui-1139" title="2 Dec, 2026">CNP</span>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-45" href="#preview"><span class="ui-46">
                                                                                <div class="ui-47">89666
                                                                                </div>
                                                                                <svg class="ui-48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-45" d="M19 9l-7 7-7-7">
                                                                                    </path>
                                                                                </svg></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0" title="Direct Call">Direct Call
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <p class="ui-56">Kashmir
                                                                                </p>
                                                                                <div class="ui-51"><time class="ui-54">23 Dec, 2026</time><span class="ui-253">•</span><time class="ui-54">4N, 5D</time>
                                                                                </div>
                                                                                <div class="ui-269">Starts <time class="ui-942">in 3 days</time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0">Ms. Sana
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
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <div class="ui-0"><span class="ui-98" title="INR 81,690"><sup class="ui-473">INR</sup>81,690</span>
                                                                                    </div>
                                                                                    <div class="ui-51"><time class="ui-54">21 days ago</time>
                                                                                    </div>
                                                                                </div>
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
                                                                            <div class="ui-0">
                                                                                <div class="ui-44">
                                                                                    <p class="ui-62">Kuldeep
                                                                                    </p>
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
                                        <div class="ui-528"><label class="ui-137">Destinations</label>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1"><input class="ui-1433" placeholder="Select destination(s)..." type="search">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-528"><label class="ui-137">Trip Sources</label>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1"><input class="ui-1433" placeholder="Select source(s)..." type="search">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-528"><label class="ui-137">Tags</label>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1"><input class="ui-1433" placeholder="Search &amp; select tags(s)..." type="search">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-528"><label class="ui-137">Sales Team</label>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1"><input class="ui-1433" placeholder="Type to search..." type="search">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-528"><label class="ui-137">Resv/Ops Owners</label>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1"><input class="ui-1433" placeholder="Search &amp; select members(s)..." type="search">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-196">
                                            <div class="ui-528"><label class="ui-137">Live During</label>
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
                                        <div class="ui-196">
                                            <div class="ui-528"><label class="ui-137">Created Between</label>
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
                                        <div class="ui-196">
                                            <div class="ui-528"><label class="ui-137">Start-Date Between</label>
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
                                        <div class="ui-196">
                                            <div class="ui-528"><label class="ui-137">End-Date Between</label>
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
                                        <div class="ui-119">
                                            <div class="ui-0"><input class="ui-910" type="checkbox">
                                            </div>
                                            <div class="ui-131">
                                                <div class="ui-119"><label class="ui-137">Has Due Payments</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div><label class="ui-137"><input class="ui-910" type="checkbox"> Show Archived</label>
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
