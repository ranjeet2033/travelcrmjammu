@extends('layouts.travelcrm')

@section('title', 'Incoming Payments')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-1">
                <div class="ui-2">
                    <div class="ui-0">
                        <h2 class="ui-3">Incoming Payments
                        </h2>
                    </div>
                    <div class="ui-4">
                        <div class="ui-5">
                            <section class="ui-0" aria-label="Primary">
                                <div class="ui-342">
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
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-incoming-4a3a00a1.html') }}">Upcoming </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-incoming-d463af74.html') }}">Past 7 Days </a>
                                </li>
                                <li class="ui-1292"><a class="ui-18" href="{{ url('/screens/payments-incoming-f34620bf.html') }}">Unverified </a>
                                </li>
                                <li class="ui-17"><a class="ui-18" href="{{ url('/screens/payments-incoming-8ee92ccb.html') }}">Paid </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-incoming-61ced9c4.html') }}">Overdue </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-incoming-ea266517.html') }}">All </a>
                                </li>
                            </ul>
                            <div class="ui-343">
                                <div class="ui-21">
                                    <div class="ui-22">
                                        <div class="ui-23">
                                            <div class="ui-24">
                                                <div class="ui-25">
                                                    <p class="ui-26">Showing 1 - 15 of 2515 Items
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
                                                                        <th class="ui-40">Paid On
                                                                        </th>
                                                                        <th class="ui-40">Debit Acc.
                                                                        </th>
                                                                        <th class="ui-40">Credit Acc.
                                                                        </th>
                                                                        <th class="ui-40">Contact
                                                                        </th>
                                                                        <th class="ui-41">
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody class="ui-42">
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 77,590"><sup class="ui-346">INR</sup>77,590</span></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><time class="ui-98">7 hours ago</time>
                                                                                <div class="ui-1290" title="ERTYU">
                                                                                    <p class="ui-62">Ref: ERTYU
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-98" href="#preview">Mr. Shahji - Trip ID: 91420</a>
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-98" href="#preview">ICIC - 1234</a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">91420 • Mr. Shahji • KSMR • Direct Call</a>
                                                                                    <div class="ui-51"><time class="ui-54">13 Jan</time><span class="ui-253">•</span><time class="ui-54">18 Jan</time><span class="ui-253">•</span>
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
                                                                        <td class="ui-63">
                                                                            <div class="ui-335">
                                                                                <div class="ui-131">
                                                                                    <div class="ui-0"><span class="ui-1298">
                                                                                        <svg class="ui-1173" viewBox="0 0 20 20" fill="currentColor">
                                                                                            <path class="ui-580" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                            </path>
                                                                                        </svg> Verified</span>
                                                                                    </div><time class="ui-51">
                                                                                    <p class="ui-104">by Rajesh Saini
                                                                                    </p></time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-348">
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 63,930"><sup class="ui-346">INR</sup>63,930</span></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><time class="ui-98">8 hours ago</time>
                                                                                <div class="ui-1290" title="345678">
                                                                                    <p class="ui-62">Ref: 345678
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330"><a class="ui-98" href="#preview">Mr. Milind bhai - Trip ID: 91407</a>
                                                                        </td>
                                                                        <td class="ui-330"><a class="ui-98" href="#preview">ICIC - 1234</a>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">91407 • Mr. Milind bhai • RJ • Direct Call</a>
                                                                                    <div class="ui-51"><time class="ui-54">14 Jan</time><span class="ui-253">•</span><time class="ui-54">18 Jan</time><span class="ui-253">•</span>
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
                                                                        <td class="ui-349">
                                                                            <div class="ui-335">
                                                                                <div class="ui-131">
                                                                                    <div class="ui-0"><span class="ui-1298">
                                                                                        <svg class="ui-1173" viewBox="0 0 20 20" fill="currentColor">
                                                                                            <path class="ui-580" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                            </path>
                                                                                        </svg> Verified</span>
                                                                                    </div><time class="ui-51">
                                                                                    <p class="ui-104">by Rajesh Saini
                                                                                    </p></time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 79,890"><sup class="ui-346">INR</sup>79,890</span></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><time class="ui-98">20 hours ago</time>
                                                                                <div class="ui-1290" title="12345678">
                                                                                    <p class="ui-62">Ref: 12345678
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-98" href="#preview">Mr. Akash Singh - Trip ID: 91461</a>
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-98" href="#preview">ICIC - 1234</a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">91461 • Mr. Akash Singh • ANDAMAN • DQ</a>
                                                                                    <div class="ui-51"><time class="ui-54">02 Jan</time><span class="ui-253">•</span><time class="ui-54">07 Jan</time><span class="ui-253">•</span>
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
                                                                        <td class="ui-63">
                                                                            <div class="ui-335">
                                                                                <div class="ui-131">
                                                                                    <div class="ui-0"><span class="ui-1298">
                                                                                        <svg class="ui-1173" viewBox="0 0 20 20" fill="currentColor">
                                                                                            <path class="ui-580" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                            </path>
                                                                                        </svg> Verified</span>
                                                                                    </div><time class="ui-51">
                                                                                    <p class="ui-104">by Akash Singh
                                                                                    </p></time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-348">
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 15,586"><sup class="ui-346">INR</sup>15,586</span></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><time class="ui-98">20 hours ago</time>
                                                                                <div class="ui-1290" title="GFGGHJK">
                                                                                    <p class="ui-62">Ref: GFGGHJK
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330"><a class="ui-98" href="#preview">A Tour &amp; Travels</a>
                                                                        </td>
                                                                        <td class="ui-330"><a class="ui-98" href="#preview">ICIC - 1234</a>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">91427 • Mr. sutirtha sir • NE • A Tour &amp; Travel-dsfghjk</a>
                                                                                    <div class="ui-51"><time class="ui-54">25 Dec</time><span class="ui-253">•</span><time class="ui-54">30 Dec</time><span class="ui-253">•</span>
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
                                                                        <td class="ui-349">
                                                                            <div class="ui-335">
                                                                                <div class="ui-131">
                                                                                    <div class="ui-0"><span class="ui-1298">
                                                                                        <svg class="ui-1173" viewBox="0 0 20 20" fill="currentColor">
                                                                                            <path class="ui-580" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                            </path>
                                                                                        </svg> Verified</span>
                                                                                    </div><time class="ui-51">
                                                                                    <p class="ui-104">by Saptrishi Saha
                                                                                    </p></time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 25,000"><sup class="ui-346">INR</sup>25,000</span></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><time class="ui-98">20 hours ago</time>
                                                                                <div class="ui-1290" title="1234567">
                                                                                    <p class="ui-62">Ref: 1234567
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-98" href="#preview">Mr. Akash Singh - Trip ID: 91412</a>
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-98" href="#preview">ICIC - 1234</a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">91412 • Mr. Akash Singh • FLK • DQ</a>
                                                                                    <div class="ui-51"><time class="ui-54">01 Jan</time><span class="ui-253">•</span><time class="ui-54">02 Jan</time><span class="ui-253">•</span>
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
                                                                        <td class="ui-63">
                                                                            <div class="ui-335">
                                                                                <div class="ui-131">
                                                                                    <div class="ui-0"><span class="ui-1298">
                                                                                        <svg class="ui-1173" viewBox="0 0 20 20" fill="currentColor">
                                                                                            <path class="ui-580" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                            </path>
                                                                                        </svg> Verified</span>
                                                                                    </div><time class="ui-51">
                                                                                    <p class="ui-104">by Akash Singh
                                                                                    </p></time>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-348">
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 67,000"><sup class="ui-346">INR</sup>67,000</span></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><time class="ui-98">a day ago</time>
                                                                                <div class="ui-1290" title="456789">
                                                                                    <p class="ui-62">Ref: 456789
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330"><a class="ui-98" href="#preview">Ms. Pallavi ji - Trip ID: 91349</a>
                                                                        </td>
                                                                        <td class="ui-330"><a class="ui-98" href="#preview">ICIC - 1234</a>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">91349 • Ms. Pallavi ji • RANN • Direct Call</a>
                                                                                    <div class="ui-51"><time class="ui-54">29 Dec</time><span class="ui-253">•</span><time class="ui-54">31 Dec</time><span class="ui-253">•</span>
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
                                                                        <td class="ui-349">
                                                                            <div class="ui-335">
                                                                                <div class="ui-131">
                                                                                    <div class="ui-0"><span class="ui-1298">
                                                                                        <svg class="ui-1173" viewBox="0 0 20 20" fill="currentColor">
                                                                                            <path class="ui-580" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                            </path>
                                                                                        </svg> Verified</span>
                                                                                    </div><time class="ui-51">
                                                                                    <p class="ui-104">by Rajesh Saini
                                                                                    </p></time>
                                                                                </div>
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
