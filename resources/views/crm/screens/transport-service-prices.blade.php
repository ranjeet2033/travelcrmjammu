@extends('layouts.travelcrm')

@section('title', 'Transport Service Prices Listing')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-1">
                <div class="ui-2">
                    <div class="ui-0">
                        <h2 class="ui-3">Transport Service Prices
                        </h2>
                    </div>
                    <div class="ui-4">
                        <div class="ui-5">
                            <section class="ui-0" aria-label="Primary">
                                <div class="ui-444">
                                    <div class="ui-7">
                                        <svg class="ui-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path class="ui-9" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                            </path>
                                        </svg>
                                    </div><input class="ui-154" placeholder="Search..." type="search">
                                </div>
                            </section>
                        </div>
                        <div class="ui-0">
                            <div class="ui-321"><a class="ui-123" href="#preview">Upload Prices</a>
                                <div class="ui-1"><a class="ui-410" href="#preview" role="button">
                                    <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                        </path>
                                    </svg></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ui-15">
                    <div class="ui-5">
                    </div>
                </div>
            </div>
            <div class="ui-21">
                <div class="ui-22">
                    <div class="ui-23">
                        <div class="ui-24">
                            <div class="ui-25">
                                <p class="ui-26">Showing 50 Items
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
                                                    <th class="ui-39">Start Date
                                                    </th>
                                                    <th class="ui-40">End Date
                                                    </th>
                                                    <th class="ui-40">Cab Type
                                                    </th>
                                                    <th class="ui-40">Service
                                                    </th>
                                                    <th class="ui-90">Price
                                                    </th>
                                                    <th class="ui-41">Added On
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody class="ui-42">
                                                <tr class="ui-38">
                                                    <td class="ui-43">01 Apr, 2026
                                                    </td>
                                                    <td class="ui-49">31 Mar, 2028
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Tempo Traveller
                                                            </p>
                                                            <p class="ui-51">Cap: 13 Pax &amp; C.age&gt; 4y 
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Dharamashala to Manali
                                                            </p>
                                                            <p class="ui-51">Transfer
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-445"><span class="ui-64" title="INR 5,000">5,000</span>
                                                            <p class="ui-104">INR
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-63">
                                                        <div class="ui-55">
                                                            <div class="ui-0"><time class="ui-98">30 Nov, 2026</time>
                                                            </div>
                                                            <p class="ui-51">by Rajesh Saini
                                                            </p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="ui-38">
                                                    <td class="ui-43">01 Apr, 2026
                                                    </td>
                                                    <td class="ui-49">31 Mar, 2028
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Innova
                                                            </p>
                                                            <p class="ui-51">Cap: 5 Pax &amp; C.age&gt; 5y 
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Dharamashala to Manali
                                                            </p>
                                                            <p class="ui-51">Transfer
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-445"><span class="ui-64" title="INR 3,200">3,200</span>
                                                            <p class="ui-104">INR
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-63">
                                                        <div class="ui-55">
                                                            <div class="ui-0"><time class="ui-98">30 Nov, 2026</time>
                                                            </div>
                                                            <p class="ui-51">by Rajesh Saini
                                                            </p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="ui-38">
                                                    <td class="ui-43">01 Apr, 2026
                                                    </td>
                                                    <td class="ui-49">31 Mar, 2028
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Innova Crysta
                                                            </p>
                                                            <p class="ui-51">Cap: 6 Pax &amp; C.age&gt; 4y 
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Dharamashala to Manali
                                                            </p>
                                                            <p class="ui-51">Transfer
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-445"><span class="ui-64" title="INR 2,900">2,900</span>
                                                            <p class="ui-104">INR
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-63">
                                                        <div class="ui-55">
                                                            <div class="ui-0"><time class="ui-98">30 Nov, 2026</time>
                                                            </div>
                                                            <p class="ui-51">by Rajesh Saini
                                                            </p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="ui-38">
                                                    <td class="ui-43">01 Apr, 2026
                                                    </td>
                                                    <td class="ui-49">31 Mar, 2028
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Sedan Car
                                                            </p>
                                                            <p class="ui-51">
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Dharamashala to Manali
                                                            </p>
                                                            <p class="ui-51">Transfer
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-445"><span class="ui-64" title="INR 2,500">2,500</span>
                                                            <p class="ui-104">INR
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-63">
                                                        <div class="ui-55">
                                                            <div class="ui-0"><time class="ui-98">30 Nov, 2026</time>
                                                            </div>
                                                            <p class="ui-51">by Rajesh Saini
                                                            </p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="ui-38">
                                                    <td class="ui-43">01 Apr, 2026
                                                    </td>
                                                    <td class="ui-49">31 Mar, 2028
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Tempo Traveller
                                                            </p>
                                                            <p class="ui-51">Cap: 13 Pax &amp; C.age&gt; 4y 
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Dharamashala to Shimla
                                                            </p>
                                                            <p class="ui-51">Transfer
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-445"><span class="ui-64" title="INR 6,000">6,000</span>
                                                            <p class="ui-104">INR
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-63">
                                                        <div class="ui-55">
                                                            <div class="ui-0"><time class="ui-98">30 Nov, 2026</time>
                                                            </div>
                                                            <p class="ui-51">by Rajesh Saini
                                                            </p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="ui-38">
                                                    <td class="ui-43">01 Apr, 2026
                                                    </td>
                                                    <td class="ui-49">31 Mar, 2028
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Innova
                                                            </p>
                                                            <p class="ui-51">Cap: 5 Pax &amp; C.age&gt; 5y 
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Dharamashala to Shimla
                                                            </p>
                                                            <p class="ui-51">Transfer
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-445"><span class="ui-64" title="INR 4,000">4,000</span>
                                                            <p class="ui-104">INR
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-63">
                                                        <div class="ui-55">
                                                            <div class="ui-0"><time class="ui-98">30 Nov, 2026</time>
                                                            </div>
                                                            <p class="ui-51">by Rajesh Saini
                                                            </p>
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
        </main>
    </div>
@endsection
