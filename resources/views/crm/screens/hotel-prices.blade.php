@extends('layouts.travelcrm')

@section('title', 'Hotel Prices')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-1">
                <div class="ui-2">
                    <div class="ui-0">
                        <h2 class="ui-3">Hotel Prices
                        </h2>
                    </div>
                    <div class="ui-4">
                        <div class="ui-5">
                            <section class="ui-0" aria-label="Primary">
                                <div class="ui-422">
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
                            <div class="ui-119"><a class="ui-123" href="#preview">Upload Prices</a>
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
                                                    <th class="ui-40">Hotel
                                                    </th>
                                                    <th class="ui-40">Meal Plan
                                                    </th>
                                                    <th class="ui-40">Room Type
                                                    </th>
                                                    <th class="ui-90">Base Price
                                                    </th>
                                                    <th class="ui-90">Persons
                                                    </th>
                                                    <th class="ui-90">A.W.E.B.
                                                    </th>
                                                    <th class="ui-90">C.W.E.B.
                                                    </th>
                                                    <th class="ui-91">C.Wo.E.B
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody class="ui-42">
                                                <tr class="ui-38">
                                                    <td class="ui-43">01 Mar, 2027
                                                    </td>
                                                    <td class="ui-49">31 Oct, 2027
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-137"><a class="ui-198" href="{{ url('/screens/hotels-191731.html') }}">D Courtyard Resort</a>
                                                            </p>
                                                            <div class="ui-57">(Kaziranga - 2* Standard)
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="ui-49">MAP
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Deluxe Room
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-391"><span class="ui-64" title="INR 4,300">4,300</span>
                                                            <div class="ui-104"><time class="ui-106">12 Dec</time>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-391">
                                                            <p class="ui-64">2
                                                            </p>
                                                            <p class="ui-104">Sachin
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-391"><span class="ui-64" title="INR 1,400">1,400</span>
                                                            <p class="ui-104">INR
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99"><span class="ui-100" title="INR 1,400">1,400</span>
                                                    </td>
                                                    <td class="ui-107"><span class="ui-100" title="INR 1,000">1,000</span>
                                                    </td>
                                                </tr>
                                                <tr class="ui-38">
                                                    <td class="ui-348">01 Mar, 2027
                                                    </td>
                                                    <td class="ui-330">31 Oct, 2027
                                                    </td>
                                                    <td class="ui-330">
                                                        <div class="ui-55">
                                                            <p class="ui-137"><a class="ui-198" href="{{ url('/screens/hotels-191731.html') }}">D Courtyard Resort</a>
                                                            </p>
                                                            <div class="ui-57">(Kaziranga - 2* Standard)
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="ui-330">MAP
                                                    </td>
                                                    <td class="ui-330">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Deluxe Room
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-393">
                                                        <div class="ui-391"><span class="ui-64" title="INR 4,300">4,300</span>
                                                            <div class="ui-104"><time class="ui-106">12 Dec</time>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="ui-393">
                                                        <div class="ui-391">
                                                            <p class="ui-64">1
                                                            </p>
                                                            <p class="ui-104">Sachin
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-393">
                                                        <div class="ui-391"><span class="ui-64" title="INR 1,400">1,400</span>
                                                            <p class="ui-104">INR
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-393"><span class="ui-100" title="INR 1,400">1,400</span>
                                                    </td>
                                                    <td class="ui-394"><span class="ui-100" title="INR 1,000">1,000</span>
                                                    </td>
                                                </tr>
                                                <tr class="ui-38">
                                                    <td class="ui-43">01 Mar, 2027
                                                    </td>
                                                    <td class="ui-49">31 Oct, 2027
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-137"><a class="ui-198" href="{{ url('/screens/hotels-191731.html') }}">D Courtyard Resort</a>
                                                            </p>
                                                            <div class="ui-57">(Kaziranga - 2* Standard)
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="ui-49">CP
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Deluxe Room
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-391"><span class="ui-64" title="INR 3,400">3,400</span>
                                                            <div class="ui-104"><time class="ui-106">12 Dec</time>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-391">
                                                            <p class="ui-64">2
                                                            </p>
                                                            <p class="ui-104">Sachin
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-391"><span class="ui-64" title="INR 900">900</span>
                                                            <p class="ui-104">INR
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99"><span class="ui-100" title="INR 900">900</span>
                                                    </td>
                                                    <td class="ui-107"><span class="ui-100" title="INR 600">600</span>
                                                    </td>
                                                </tr>
                                                <tr class="ui-38">
                                                    <td class="ui-348">01 Mar, 2027
                                                    </td>
                                                    <td class="ui-330">31 Oct, 2027
                                                    </td>
                                                    <td class="ui-330">
                                                        <div class="ui-55">
                                                            <p class="ui-137"><a class="ui-198" href="{{ url('/screens/hotels-191731.html') }}">D Courtyard Resort</a>
                                                            </p>
                                                            <div class="ui-57">(Kaziranga - 2* Standard)
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="ui-330">CP
                                                    </td>
                                                    <td class="ui-330">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Deluxe Room
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-393">
                                                        <div class="ui-391"><span class="ui-64" title="INR 3,400">3,400</span>
                                                            <div class="ui-104"><time class="ui-106">12 Dec</time>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="ui-393">
                                                        <div class="ui-391">
                                                            <p class="ui-64">1
                                                            </p>
                                                            <p class="ui-104">Sachin
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-393">
                                                        <div class="ui-391"><span class="ui-64" title="INR 900">900</span>
                                                            <p class="ui-104">INR
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-393"><span class="ui-100" title="INR 900">900</span>
                                                    </td>
                                                    <td class="ui-394"><span class="ui-100" title="INR 600">600</span>
                                                    </td>
                                                </tr>
                                                <tr class="ui-38">
                                                    <td class="ui-43">01 Dec, 2026
                                                    </td>
                                                    <td class="ui-49">28 Feb, 2027
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-137"><a class="ui-198" href="{{ url('/screens/hotels-191731.html') }}">D Courtyard Resort</a>
                                                            </p>
                                                            <div class="ui-57">(Kaziranga - 2* Standard)
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="ui-49">MAP
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Deluxe Room
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-391"><span class="ui-64" title="INR 3,800">3,800</span>
                                                            <div class="ui-104"><time class="ui-106">12 Dec</time>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-391">
                                                            <p class="ui-64">2
                                                            </p>
                                                            <p class="ui-104">Sachin
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-391"><span class="ui-64" title="INR 1,200">1,200</span>
                                                            <p class="ui-104">INR
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99"><span class="ui-100" title="INR 1,200">1,200</span>
                                                    </td>
                                                    <td class="ui-107"><span class="ui-100" title="INR 800">800</span>
                                                    </td>
                                                </tr>
                                                <tr class="ui-38">
                                                    <td class="ui-348">01 Dec, 2026
                                                    </td>
                                                    <td class="ui-330">28 Feb, 2027
                                                    </td>
                                                    <td class="ui-330">
                                                        <div class="ui-55">
                                                            <p class="ui-137"><a class="ui-198" href="{{ url('/screens/hotels-191731.html') }}">D Courtyard Resort</a>
                                                            </p>
                                                            <div class="ui-57">(Kaziranga - 2* Standard)
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="ui-330">MAP
                                                    </td>
                                                    <td class="ui-330">
                                                        <div class="ui-55">
                                                            <p class="ui-0">Deluxe Room
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-393">
                                                        <div class="ui-391"><span class="ui-64" title="INR 3,800">3,800</span>
                                                            <div class="ui-104"><time class="ui-106">12 Dec</time>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="ui-393">
                                                        <div class="ui-391">
                                                            <p class="ui-64">1
                                                            </p>
                                                            <p class="ui-104">Sachin
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-393">
                                                        <div class="ui-391"><span class="ui-64" title="INR 1,200">1,200</span>
                                                            <p class="ui-104">INR
                                                            </p>
                                                        </div>
                                                    </td>
                                                    <td class="ui-393"><span class="ui-100" title="INR 1,200">1,200</span>
                                                    </td>
                                                    <td class="ui-394"><span class="ui-100" title="INR 800">800</span>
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
