@extends('layouts.travelcrm')

@section('title', 'Tasks')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-1">
                <div class="ui-2">
                    <div class="ui-0">
                        <h2 class="ui-3">All Tasks
                        </h2>
                    </div>
                    <div class="ui-4">
                        <div class="ui-5">
                            <section class="ui-0" aria-label="Primary">
                                <div class="ui-1291">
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
                    </div>
                </div>
                <div class="ui-15">
                    <div class="ui-5">
                        <div class="ui-15">
                            <ul class="ui-16">
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/all-tasks-696f8400.html') }}">Today</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/all-tasks-a8252bb8.html') }}">Yesterday</a>
                                </li>
                                <li class="ui-1292"><a class="ui-18" href="{{ url('/screens/all-tasks-c5e8df2d.html') }}">Overdue</a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/all-tasks-2f67b14d.html') }}">Upcoming</a>
                                </li>
                                <li class="ui-17"><a class="ui-18" href="{{ url('/screens/all-tasks-ca989be3.html') }}">All</a>
                                </li>
                            </ul>
                            <div class="ui-5">
                                <div class="ui-21">
                                    <div class="ui-22">
                                        <div class="ui-23">
                                            <div class="ui-24">
                                                <div class="ui-25">
                                                    <p class="ui-26">Showing 1 - 30 of 3980 Items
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
                                                                        <th class="ui-39">Due At
                                                                        </th>
                                                                        <th class="ui-40">Description
                                                                        </th>
                                                                        <th class="ui-40">Trip Source
                                                                        </th>
                                                                        <th class="ui-40">Guest
                                                                        </th>
                                                                        <th class="ui-40">For
                                                                        </th>
                                                                        <th class="ui-40">Created by
                                                                        </th>
                                                                        <th class="ui-40">Assigned To
                                                                        </th>
                                                                        <th class="ui-91">
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="ui-42">
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-219"><time class="ui-239">11:00 AM Sunday 20 Dec</time>
                                                                                <div class="ui-0">
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-509">call back
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0" title="Direct Call">Direct Call
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0">Mr. Milind bhai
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
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-92" href="#preview">Trip#91407</a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-0">Rajesh Saini on <time class="ui-98">19 Dec</time>
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-0">Rajesh Saini
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-107">
                                                                            <div class="ui-65"><a class="ui-146" href="#preview" role="button">
                                                                                <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-219"><time class="ui-239">11:00 AM Monday 21 Dec</time>
                                                                                <div class="ui-0">
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-509">Call back
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0" title="Direct Query">DQ
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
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
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-92" href="#preview">Trip#91461</a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-0">Akash Singh on <time class="ui-98">19 Dec</time>
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-0">Akash Singh
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-107">
                                                                            <div class="ui-65"><a class="ui-146" href="#preview" role="button">
                                                                                <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-219"><time class="ui-239">12:00 PM Monday 21 Dec</time>
                                                                                <div class="ui-0">
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-509">cx asked me to call after 2 dAYS
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0" title="A Tour &amp; Travels">A Tour &amp; Travel-dsfghjk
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
                                                                                <div class="ui-0">Mr. sutirtha sir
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
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-92" href="#preview">Trip#91427</a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-0">Saptrishi Saha on <time class="ui-98">19 Dec</time>
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-0">Saptrishi Saha
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-107">
                                                                            <div class="ui-65"><a class="ui-146" href="#preview" role="button">
                                                                                <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-219"><time class="ui-239">12:00 AM Thursday 24 Dec</time>
                                                                                <div class="ui-0">
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-509">Urgent Payment
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0" title="Reference Query">RQ
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-44">
                                                                                <div class="ui-0">Ms. Soumya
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
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-92" href="#preview">Instalment#133482</a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-0">Aalok Aashish on <time class="ui-98">11 Dec</time>
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-0">Aalok Aashish
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-107">
                                                                            <div class="ui-65"><a class="ui-146" href="#preview" role="button">
                                                                                <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-219"><time class="ui-239">11:00 AM Friday 1 Jan</time>
                                                                                <div class="ui-0">
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-509">CALL BACK REMIND FOR TRAIN TICKET 1ST JAN
                                                                            </p>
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
                                                                                <div class="ui-51"><span class="ui-54">2A</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-92" href="#preview">Trip#89222</a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-0">Rajesh Saini on <time class="ui-98">23 Nov</time>
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-0">Rajesh Saini
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-107">
                                                                            <div class="ui-65"><a class="ui-146" href="#preview" role="button">
                                                                                <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-219"><time class="ui-239">12:00 AM Sunday 3 Jan</time>
                                                                                <div class="ui-0">
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-509">Random Followup
                                                                            </p>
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
                                                                                <div class="ui-51"><span class="ui-54">4A</span>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-92" href="#preview">Trip#56611</a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-0">Company Owner on <time class="ui-98">29 Aug</time>
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <p class="ui-0">Company Owner
                                                                            </p>
                                                                        </td>
                                                                        <td class="ui-107">
                                                                            <div class="ui-65"><a class="ui-146" href="#preview" role="button">
                                                                                <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                                                    </path>
                                                                                </svg></a>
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
