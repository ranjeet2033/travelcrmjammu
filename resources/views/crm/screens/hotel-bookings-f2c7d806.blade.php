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
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/hotel-bookings-f30d0de6.html') }}">On Hold</a>
                                </li>
                                <li class="ui-17"><a class="ui-18" href="{{ url('/screens/hotel-bookings-f2c7d806.html') }}">Booked</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/hotel-bookings-dd435611.html') }}">On Trip</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/hotel-bookings-1c6c444b.html') }}">Past</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/hotel-bookings-2eaf262c.html') }}">Dropped</a>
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
                                                    <p class="ui-26">Showing 1 - 10 of 33 Items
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
                                                                        <td class="ui-186" rowspan="3">
                                                                            <div class="ui-131">
                                                                                <h3 class="ui-187"><a class="ui-188" href="#preview">Mr. Dipak Ji • <span class="ui-188">SKD</span></a>
                                                                                </h3>
                                                                                <div class="ui-57">
                                                                                    <div class="ui-58">
                                                                                        <div class="ui-189">#
                                                                                        </div>90415
                                                                                    </div><span class="ui-59">•</span>
                                                                                    <div class="ui-58" title="A Tour &amp; Travels">A Tour &amp; Travel
                                                                                    </div><span class="ui-59">•</span><span class="ui-58" title="INR 1,00,640"><sup class="ui-190">INR</sup>1,00,640</span>
                                                                                </div>
                                                                                <div class="ui-0"><time class="ui-98">23 Dec, 2026</time><span class="ui-97">•</span><time class="ui-98">5D</time><span class="ui-97">•</span>4A, 2C
                                                                                </div>
                                                                                <div class="ui-51">
                                                                                    <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-54" d="M19 9l-7 7-7-7">
                                                                                        </path>
                                                                                    </svg><time class="ui-54">11 days ago</time> by Akash Singh
                                                                                </div>
                                                                                <div class="ui-191">
                                                                                    <div class="ui-192">
                                                                                        <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-98" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                                                                            </path>
                                                                                        </svg>
                                                                                    </div>Akash Singh
                                                                                    <div class="ui-194"><a class="ui-31" title="Edit operation teams" href="#preview" role="button">
                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-195" colspan="5">
                                                                            <div class="ui-196">
                                                                                <div class="ui-197"><span class="ui-198"><span class="ui-199">2</span><span class="ui-200">/ 2 Booked</span></span><span class="ui-201">•</span><span class="ui-198"><span class="ui-199">0</span><span class="ui-200">/ 2 Voucher Sent</span></span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-186">
                                                                            <div class="ui-202">
                                                                                <div class="ui-203">
                                                                                    <div class="ui-204" title="Summit North Star"><a class="ui-205" href="#preview" role="button">Summit North Star</a>
                                                                                    </div>
                                                                                    <div class="ui-206" title="Gangtok, Sikkim, India">Gangtok
                                                                                    </div>,
                                                                                    <div class="ui-207" title="3 Star">3 Star
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-208">
                                                                                    <div class="ui-209"><a class="ui-27" href="#preview" role="button">
                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                                            </path>
                                                                                        </svg></a><a class="ui-27" title="Hotel booking sharing" href="#preview" role="button">
                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-29" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z">
                                                                                            </path>
                                                                                        </svg></a><a class="ui-767" title="Download Voucher" href="#preview">
                                                                                        <svg class="ui-768" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-769" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                                                            </path>
                                                                                        </svg></a><a class="ui-27" title="Generate Voucher" href="#preview" role="button">
                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                                                            </path>
                                                                                        </svg></a><a class="ui-584" title="Mark voucher as Sent" href="#preview" role="button">
                                                                                        <svg class="ui-825" viewBox="0 0 20 20" fill="currentColor">
                                                                                            <path class="ui-772" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210"><time class="ui-211">23 Dec</time><span class="ui-212">•</span>2N
                                                                        </td>
                                                                        <td class="ui-213">
                                                                            <div class="ui-131">
                                                                                <div class="ui-15" title="8 Dec, 2026 at 01:36 PM">
                                                                                    <div class="ui-0">
                                                                                        <div class="ui-214">
                                                                                            <div class="ui-215" title="By Akash Singh, 11 days ago">
                                                                                                <div class="ui-249">
                                                                                                    <svg class="ui-250" viewBox="0 0 20 20" fill="currentColor">
                                                                                                        <path class="ui-251" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                                        </path>
                                                                                                    </svg>
                                                                                                </div><span class="ui-122">Booked</span>
                                                                                                <div class="ui-252">Direct Hotel
                                                                                                </div>
                                                                                            </div><a class="ui-27" title="Update Booking Status" href="#preview" role="button">
                                                                                            <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210">
                                                                            <div class="ui-216">
                                                                                <div class="ui-398">
                                                                                </div>
                                                                                <div class="ui-398"><a class="ui-146" href="#preview" role="button">
                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                                        </path>
                                                                                    </svg></a>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-217">
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-186">
                                                                            <div class="ui-202">
                                                                                <div class="ui-203">
                                                                                    <div class="ui-204" title="Summit Oakdene Resort"><a class="ui-205" href="#preview" role="button">Summit Oakdene Resort</a>
                                                                                    </div>
                                                                                    <div class="ui-206" title="Darjeeling, West Bengal, India">Darjeeling
                                                                                    </div>,
                                                                                    <div class="ui-207" title="3 Star">3 Star
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-208">
                                                                                    <div class="ui-209"><a class="ui-27" href="#preview" role="button">
                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                                            </path>
                                                                                        </svg></a><a class="ui-27" title="Hotel booking sharing" href="#preview" role="button">
                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-29" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z">
                                                                                            </path>
                                                                                        </svg></a><a class="ui-27" title="Generate Voucher" href="#preview" role="button"><span class="ui-770">
                                                                                        <svg class="ui-771" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-772" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                                                                            </path>
                                                                                        </svg></span></a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210"><time class="ui-211">25 Dec</time><span class="ui-212">•</span>2N
                                                                        </td>
                                                                        <td class="ui-213">
                                                                            <div class="ui-131">
                                                                                <div class="ui-15" title="8 Dec, 2026 at 01:36 PM">
                                                                                    <div class="ui-0">
                                                                                        <div class="ui-214">
                                                                                            <div class="ui-215" title="By Akash Singh, 11 days ago">
                                                                                                <div class="ui-249">
                                                                                                    <svg class="ui-250" viewBox="0 0 20 20" fill="currentColor">
                                                                                                        <path class="ui-251" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                                        </path>
                                                                                                    </svg>
                                                                                                </div><span class="ui-122">Booked</span>
                                                                                                <div class="ui-252">Direct Hotel
                                                                                                </div>
                                                                                            </div><a class="ui-27" title="Update Booking Status" href="#preview" role="button">
                                                                                            <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210">
                                                                            <div class="ui-216">
                                                                                <div class="ui-398">
                                                                                </div>
                                                                                <div class="ui-398"><a class="ui-146" href="#preview" role="button">
                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                                        </path>
                                                                                    </svg></a>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-217">
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-186" rowspan="3">
                                                                            <div class="ui-131">
                                                                                <h3 class="ui-187"><a class="ui-188" href="#preview">Mr. vijay bhai • <span class="ui-188">HP</span></a>
                                                                                </h3>
                                                                                <div class="ui-57">
                                                                                    <div class="ui-58">
                                                                                        <div class="ui-189">#
                                                                                        </div>89700
                                                                                    </div><span class="ui-59">•</span>
                                                                                    <div class="ui-58" title="Direct Call">Direct Call
                                                                                    </div><span class="ui-59">•</span><span class="ui-58" title="INR 1,03,940"><sup class="ui-190">INR</sup>1,03,940</span>
                                                                                </div>
                                                                                <div class="ui-0"><time class="ui-98">24 Dec, 2026</time><span class="ui-97">•</span><time class="ui-98">6D</time><span class="ui-97">•</span>4A, 2C
                                                                                </div>
                                                                                <div class="ui-51">
                                                                                    <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-54" d="M19 9l-7 7-7-7">
                                                                                        </path>
                                                                                    </svg><time class="ui-54">19 days ago</time> by Rajesh Saini
                                                                                </div>
                                                                                <div class="ui-191">
                                                                                    <div class="ui-192">
                                                                                        <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-98" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                                                                            </path>
                                                                                        </svg>
                                                                                    </div>Rajesh Saini
                                                                                    <div class="ui-194"><a class="ui-31" title="Edit operation teams" href="#preview" role="button">
                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-195" colspan="5">
                                                                            <div class="ui-196">
                                                                                <div class="ui-197"><span class="ui-198"><span class="ui-199">2</span><span class="ui-200">/ 2 Booked</span></span><span class="ui-201">•</span><span class="ui-198"><span class="ui-199">0</span><span class="ui-200">/ 2 Voucher Sent</span></span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-186">
                                                                            <div class="ui-202">
                                                                                <div class="ui-203">
                                                                                    <div class="ui-204" title="Snow Valley Resorts"><a class="ui-205" href="#preview" role="button">Snow Valley Resorts</a>
                                                                                    </div>
                                                                                    <div class="ui-206" title="Shimla, Himachal Pradesh, India">Shimla
                                                                                    </div>,
                                                                                    <div class="ui-207" title="4 Star">4 Star
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-208">
                                                                                    <div class="ui-209"><a class="ui-27" href="#preview" role="button">
                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                                            </path>
                                                                                        </svg></a><a class="ui-27" title="Hotel booking sharing" href="#preview" role="button">
                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-29" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z">
                                                                                            </path>
                                                                                        </svg></a><a class="ui-767" title="Download Voucher" href="#preview">
                                                                                        <svg class="ui-768" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-769" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                                                            </path>
                                                                                        </svg></a><a class="ui-27" title="Generate Voucher" href="#preview" role="button">
                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-29" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99">
                                                                                            </path>
                                                                                        </svg></a><a class="ui-584" title="Mark voucher as Sent" href="#preview" role="button">
                                                                                        <svg class="ui-825" viewBox="0 0 20 20" fill="currentColor">
                                                                                            <path class="ui-772" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z">
                                                                                            </path>
                                                                                        </svg></a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210"><time class="ui-211">24 Dec</time><span class="ui-212">•</span>2N
                                                                        </td>
                                                                        <td class="ui-213">
                                                                            <div class="ui-131">
                                                                                <div class="ui-15" title="30 Nov, 2026 at 11:21 AM">
                                                                                    <div class="ui-0">
                                                                                        <div class="ui-214">
                                                                                            <div class="ui-215" title="By Rajesh Saini, 19 days ago">
                                                                                                <div class="ui-249">
                                                                                                    <svg class="ui-250" viewBox="0 0 20 20" fill="currentColor">
                                                                                                        <path class="ui-251" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                                        </path>
                                                                                                    </svg>
                                                                                                </div><span class="ui-122">Booked</span>
                                                                                                <div class="ui-252">Direct Hotel
                                                                                                </div>
                                                                                            </div><a class="ui-27" title="Update Booking Status" href="#preview" role="button">
                                                                                            <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210">
                                                                            <div class="ui-216">
                                                                                <div class="ui-398">
                                                                                </div>
                                                                                <div class="ui-398"><a class="ui-146" href="#preview" role="button">
                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                                        </path>
                                                                                    </svg></a>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-217">
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-186">
                                                                            <div class="ui-202">
                                                                                <div class="ui-203">
                                                                                    <div class="ui-204" title="Hotel Snowcrest Manor"><a class="ui-205" href="#preview" role="button">Hotel Snowcrest Manor</a>
                                                                                    </div>
                                                                                    <div class="ui-206" title="Manali, Himachal Pradesh, India">Manali
                                                                                    </div>,
                                                                                    <div class="ui-207" title="4 Star">4 Star
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-208">
                                                                                    <div class="ui-209"><a class="ui-27" href="#preview" role="button">
                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                                            </path>
                                                                                        </svg></a><a class="ui-27" title="Hotel booking sharing" href="#preview" role="button">
                                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-29" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z">
                                                                                            </path>
                                                                                        </svg></a><a class="ui-27" title="Generate Voucher" href="#preview" role="button"><span class="ui-770">
                                                                                        <svg class="ui-771" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                            <path class="ui-772" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                                                                            </path>
                                                                                        </svg></span></a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210"><time class="ui-211">26 Dec</time><span class="ui-212">•</span>3N
                                                                        </td>
                                                                        <td class="ui-213">
                                                                            <div class="ui-131">
                                                                                <div class="ui-15" title="30 Nov, 2026 at 11:21 AM">
                                                                                    <div class="ui-0">
                                                                                        <div class="ui-214">
                                                                                            <div class="ui-215" title="By Rajesh Saini, 19 days ago">
                                                                                                <div class="ui-249">
                                                                                                    <svg class="ui-250" viewBox="0 0 20 20" fill="currentColor">
                                                                                                        <path class="ui-251" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                                        </path>
                                                                                                    </svg>
                                                                                                </div><span class="ui-122">Booked</span>
                                                                                                <div class="ui-252">Direct Hotel
                                                                                                </div>
                                                                                            </div><a class="ui-27" title="Update Booking Status" href="#preview" role="button">
                                                                                            <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                                                </path>
                                                                                            </svg></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-210">
                                                                            <div class="ui-216">
                                                                                <div class="ui-398">
                                                                                </div>
                                                                                <div class="ui-398"><a class="ui-146" href="#preview" role="button">
                                                                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                                        </path>
                                                                                    </svg></a>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-217">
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
