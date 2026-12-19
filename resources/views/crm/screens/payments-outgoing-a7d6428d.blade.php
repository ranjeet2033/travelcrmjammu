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
                                <li class="ui-17"><a class="ui-18" href="{{ url('/screens/payments-outgoing-a7d6428d.html') }}">Paid </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-outgoing-7334bbdd.html') }}">Overdue </a>
                                </li>
                                <li class="ui-19"><a class="ui-20" href="{{ url('/screens/payments-outgoing-75799565.html') }}">All </a>
                                </li>
                            </ul>
                            <div class="ui-343">
                                <div class="ui-21">
                                    <div class="ui-22">
                                        <div class="ui-23">
                                            <div class="ui-24">
                                                <div class="ui-25">
                                                    <p class="ui-26">Showing 1 - 15 of 1330 Items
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
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 14,000"><sup class="ui-346">INR</sup>14,000</span></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><time class="ui-98">20 hours ago</time>
                                                                                <div class="ui-1290" title="123456">
                                                                                    <p class="ui-62">Ref: 123456
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-98" href="#preview">ICIC - 1234</a>
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-98" href="#preview">Credit Note</a>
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
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 10,000"><sup class="ui-346">INR</sup>10,000</span></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><time class="ui-98">4 days ago</time>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330"><a class="ui-98" href="#preview">ICIC - 1234</a>
                                                                        </td>
                                                                        <td class="ui-330"><a class="ui-98" href="#preview">The Gateway Hotel Marine Drive Ernakulam</a>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">The Gateway Hotel Marine Drive Ernakulam<span class="ui-353">•</span>Trip 91110</a>
                                                                                    <div class="ui-51">Cochin<span class="ui-253">•</span>Mr. Amit<span class="ui-253">•</span>Direct Hotel
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-349">
                                                                            <div class="ui-335">
                                                                                <div class="ui-0"><a class="ui-1289" href="#preview" role="button">
                                                                                    <svg class="ui-825" viewBox="0 0 20 20" fill="currentColor">
                                                                                        <path class="ui-772" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                        </path>
                                                                                    </svg> Verify</a>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 2,500"><sup class="ui-346">INR</sup>2,500</span></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><time class="ui-98">9 days ago</time>
                                                                                <div class="ui-1290" title="uiewiw89587">
                                                                                    <p class="ui-62">Ref: uiewiw89587
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-98" href="#preview">ICIC - 1234</a>
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-98" href="#preview">ABC Cars</a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">ABC Cars<span class="ui-353">•</span>Trip 89535 - Mr. Test</a>
                                                                                    <div class="ui-51">Udaipur
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                            <div class="ui-335">
                                                                                <div class="ui-0"><a class="ui-1289" href="#preview" role="button">
                                                                                    <svg class="ui-825" viewBox="0 0 20 20" fill="currentColor">
                                                                                        <path class="ui-772" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                        </path>
                                                                                    </svg> Verify</a>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-348">
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 15,000"><sup class="ui-346">INR</sup>15,000</span></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><time class="ui-98">9 days ago</time>
                                                                                <div class="ui-1290" title="uiewiw89587">
                                                                                    <p class="ui-62">Ref: uiewiw89587
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330"><a class="ui-98" href="#preview">ICIC - 1234</a>
                                                                        </td>
                                                                        <td class="ui-330"><a class="ui-98" href="#preview">ABC Cars</a>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">ABC Cars<span class="ui-353">•</span>Trip 89277 - Ms. Deepmala</a>
                                                                                    <div class="ui-51">Port Blair to Havelock - Makruzz Ferry: Royal
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-349">
                                                                            <div class="ui-335">
                                                                                <div class="ui-0"><a class="ui-1289" href="#preview" role="button">
                                                                                    <svg class="ui-825" viewBox="0 0 20 20" fill="currentColor">
                                                                                        <path class="ui-772" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                        </path>
                                                                                    </svg> Verify</a>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-43">
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 500"><sup class="ui-346">INR</sup>500</span></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0"><time class="ui-98">9 days ago</time>
                                                                                <div class="ui-1290" title="uiewiw89587">
                                                                                    <p class="ui-62">Ref: uiewiw89587
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-98" href="#preview">ICIC - 1234</a>
                                                                        </td>
                                                                        <td class="ui-49"><a class="ui-98" href="#preview">ABC Cars</a>
                                                                        </td>
                                                                        <td class="ui-49">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">ABC Cars<span class="ui-353">•</span>Trip 89281 - Mr. Balram Sharma</a>
                                                                                    <div class="ui-51">Port Blair Departure
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-63">
                                                                            <div class="ui-335">
                                                                                <div class="ui-0"><a class="ui-1289" href="#preview" role="button">
                                                                                    <svg class="ui-825" viewBox="0 0 20 20" fill="currentColor">
                                                                                        <path class="ui-772" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                        </path>
                                                                                    </svg> Verify</a>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                    <tr class="ui-38">
                                                                        <td class="ui-348">
                                                                            <div class="ui-0"><a class="ui-31" href="#preview" role="button"><span class="ui-344"><span class="ui-345" title="INR 500"><sup class="ui-346">INR</sup>500</span></span></a>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0"><time class="ui-98">9 days ago</time>
                                                                                <div class="ui-1290" title="uiewiw89587">
                                                                                    <p class="ui-62">Ref: uiewiw89587
                                                                                    </p>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-330"><a class="ui-98" href="#preview">ICIC - 1234</a>
                                                                        </td>
                                                                        <td class="ui-330"><a class="ui-98" href="#preview">ABC Cars</a>
                                                                        </td>
                                                                        <td class="ui-330">
                                                                            <div class="ui-0">
                                                                                <div class="ui-0"><a class="ui-45" href="#preview">ABC Cars<span class="ui-353">•</span>Trip 89281 - Mr. Balram Sharma</a>
                                                                                    <div class="ui-51">Port Blair Arrival
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                        <td class="ui-349">
                                                                            <div class="ui-335">
                                                                                <div class="ui-0"><a class="ui-1289" href="#preview" role="button">
                                                                                    <svg class="ui-825" viewBox="0 0 20 20" fill="currentColor">
                                                                                        <path class="ui-772" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z">
                                                                                        </path>
                                                                                    </svg> Verify</a>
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
