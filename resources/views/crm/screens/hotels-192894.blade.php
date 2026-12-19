@extends('layouts.travelcrm')

@section('title', 'Hotel Details')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-0">
                <div class="ui-514">
                    <div class="ui-515">
                        <nav class="ui-25">
                            <div class="ui-209"><a class="ui-516" href="{{ url('/screens/hotels.html') }}">
                                <svg class="ui-517" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path class="ui-98" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                    </path>
                                </svg></a>
                                <h1 class="ui-187">Hotel Details
                                </h1>
                            </div>
                            <div class="ui-0">
                                <div class="ui-518"><a class="ui-138" href="{{ url('/screens/hotels.html') }}">Hotels</a>
                                    <div class="ui-138">
                                        <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path class="ui-9" d="M19 9l-7 7-7-7">
                                            </path>
                                        </svg>
                                    </div><a class="ui-138" href="{{ url('/screens/hotels-192894.html') }}">Fun and Joy Hotel</a>
                                </div>
                            </div>
                        </nav>
                        <div class="ui-519">
                            <div class="ui-0">
                                <div class="ui-321"><a class="ui-145" href="#preview" role="button">
                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-34" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg> Edit</a>
                                    <div class="ui-1"><a class="ui-146" href="#preview" role="button">
                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                            </path>
                                        </svg></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ui-1306">
                    <div class="ui-653">
                        <div class="ui-22">
                            <div class="ui-131">
                                <h3 class="ui-3">
                                    <div class="ui-1129">Fun and Joy Hotel
                                        <div class="ui-3">
                                            <svg class="ui-1130" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                                <path class="ui-199" d="m13.62 38.11 14.36-29.35c.62-1.18 2.08-1.64 3.26-1.02l2.44 1.28c1.18.62 1.63 2.08 1.01 3.26l-12.63 25.83">
                                                </path>
                                                <path class="ui-199" d="m10.53 44.41-2.27 4.65 6.72 3.53 3.89-7.95">
                                                </path>
                                                <path class="ui-199" d="m34.04 13.52-6.68-3.5">
                                                </path>
                                                <path class="ui-199" d="m14.97 52.59-6.35 3.95-.36-7.48">
                                                </path>
                                                <path class="ui-199" d="m29.1 23.7 2.33 1.02c.82.36 1.53.9 2.1 1.59l3.54 4.34c1.06 1.3 2.64 2.05 4.31 2.05h2.83">
                                                </path>
                                                <path class="ui-199" d="m27.36 38.11h-16.36c-1.74 0-3.15 1.41-3.15 3.15v.04c0 1.81 1.52 3.24 3.33 3.14 3.18-.16 7.58-.36 9.92.89 4.94 2.64 5.91 4.8 12.32 4.8h11.28">
                                                </path>
                                                <path class="ui-199" d="m21.58 21.82-2.91-.05c-2.32 0-4.43 1.38-5.35 3.51l-8.66 15.53c-1.11 2.27-.13 5.01 2.17 6.07l2.03.94">
                                                </path>
                                                <path class="ui-199" d="m56.32 51.74h-8.71c-1.92 0-3.47-1.55-3.47-3.47v-14.58c0-1.92 1.55-3.47 3.47-3.47h8.71c1.92 0 3.47 1.55 3.47 3.47v14.58c.01 1.91-1.55 3.47-3.47 3.47z">
                                                </path>
                                                <path class="ui-199" d="m44.21 40.98h7.76">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                </h3>
                                <table class="ui-611">
                                    <tbody class="ui-612">
                                        <tr class="ui-613">
                                            <td class="ui-1307">Location:
                                            </td>
                                            <td class="ui-616">Gangtok
                                            </td>
                                        </tr>
                                        <tr class="ui-613">
                                            <td class="ui-1307">Category:
                                            </td>
                                            <td class="ui-616"><span class="ui-1308" title="4 Stars">
                                                <svg class="ui-1309" viewBox="0 0 20 20" fill="currentColor">
                                                    <path class="ui-1308" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                    </path>
                                                </svg>
                                                <svg class="ui-1309" viewBox="0 0 20 20" fill="currentColor">
                                                    <path class="ui-1308" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                    </path>
                                                </svg>
                                                <svg class="ui-1309" viewBox="0 0 20 20" fill="currentColor">
                                                    <path class="ui-1308" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                    </path>
                                                </svg>
                                                <svg class="ui-1309" viewBox="0 0 20 20" fill="currentColor">
                                                    <path class="ui-1308" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                    </path>
                                                </svg>
                                                <svg class="ui-1309" viewBox="0 0 20 20" fill="currentColor">
                                                    <path class="ui-1308" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                    </path>
                                                </svg></span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="ui-131">
                            <p class="ui-137">Address
                            </p><address class="ui-55">
                            <p class="ui-0">Gangtok, Sikkim
                            </p>
                            <p class="ui-0">India
                            </p></address>
                        </div>
                        <div class="ui-55">
                            <div class="ui-22"><label class="ui-1310">
                                <svg class="ui-1311" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path class="ui-198" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg></label>
                                <div class="ui-0"><a class="ui-128" href="#preview" role="button">Add Image</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ui-1096">
                    <div class="ui-55">
                        <ul class="ui-227">
                            <li class="ui-228"><a class="ui-229" href="{{ url('/screens/hotels-192894.html') }}">Details</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Hotel Notes</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Bookings</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Payments</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Accounting</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Activities</a>
                            </li>
                        </ul>
                        <div class="ui-5">
                            <div class="ui-1306">
                                <div class="ui-0">
                                    <div class="ui-484">
                                        <div class="ui-495">
                                            <div class="ui-0">
                                                <div class="ui-484">
                                                    <div class="ui-495">
                                                        <div class="ui-1312">Available Meal Plans
                                                        </div>
                                                        <div class="ui-0">MAP
                                                        </div>
                                                    </div>
                                                    <div class="ui-495">
                                                        <div class="ui-321">
                                                            <div class="ui-131">
                                                                <div class="ui-26">Check-In
                                                                </div>
                                                                <div class="ui-0">12:00 hrs
                                                                </div>
                                                            </div>
                                                            <div class="ui-131">
                                                                <div class="ui-26">Check-Out
                                                                </div>
                                                                <div class="ui-0">11:00 hrs
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="ui-1313">
                                                        <div class="ui-1312">Extra bed child ages
                                                        </div>
                                                        <div class="ui-0">From 6 to 12 years
                                                        </div>
                                                    </div>
                                                    <div class="ui-868">
                                                        <div class="ui-1312">Available Room Types
                                                        </div>
                                                        <div class="ui-0"><span class="ui-98">A/c Deluxe Villa<span class="ui-1314"> (<span class="ui-1314" title="1 extra bed allowed">1 EBs</span><span class="ui-764">•</span><span class="ui-1314" title="1 Adult extra bed allowed">1 AWEBs</span><span class="ui-764">•</span><span class="ui-1314" title="1 Child extra bed allowed">1 CWEBs</span>)</span></span><span class="ui-97">•</span><span class="ui-98">Deluxe [[Standard 10PAX]]<span class="ui-1314"> (<span class="ui-1314" title="1 extra bed allowed">1 EBs</span><span class="ui-764">•</span><span class="ui-1314" title="1 Adult extra bed allowed">1 AWEBs</span><span class="ui-764">•</span><span class="ui-1314" title="1 Child extra bed allowed">1 CWEBs</span>)</span></span><span class="ui-97">•</span><span class="ui-98">Deluxe [[Deluxe 2PAX]]<span class="ui-1314"> (<span class="ui-1314" title="1 extra bed allowed">1 EBs</span><span class="ui-764">•</span><span class="ui-1314" title="1 Adult extra bed allowed">1 AWEBs</span><span class="ui-764">•</span><span class="ui-1314" title="1 Child extra bed allowed">1 CWEBs</span>)</span></span><span class="ui-97">•</span><span class="ui-98">A/c Deluxe Cottage<span class="ui-1314"> (<span class="ui-1314" title="1 extra bed allowed">1 EBs</span><span class="ui-764">•</span><span class="ui-1314" title="1 Adult extra bed allowed">1 AWEBs</span><span class="ui-764">•</span><span class="ui-1314" title="1 Child extra bed allowed">1 CWEBs</span>)</span></span>
                                                        </div>
                                                    </div>
                                                    <div class="ui-868">
                                                        <div class="ui-26">Soldout Room Types
                                                        </div>
                                                        <div class="ui-1315">
                                                            <p class="ui-57">No soldout date set for any type of room
                                                            </p>
                                                        </div>
                                                        <div class="ui-26">Blackout Room Types
                                                        </div>
                                                        <div class="ui-1315">
                                                            <p class="ui-57">No blackout date set for any type of room
                                                            </p>
                                                        </div><a class="ui-1160" href="#preview" role="button">Add Intervals</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ui-1316">
                                            <div class="ui-22">
                                                <div class="ui-131">
                                                    <div class="ui-26">Payment Preference
                                                    </div>
                                                    <div class="ui-0">100% 2 days before Checkin  Date
                                                    </div>
                                                </div>
                                                <div class="ui-131">
                                                    <div class="ui-26">Trip Destinations
                                                    </div>
                                                    <div class="ui-0">Sikkim-Darjeeling
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div><hr class="ui-777"><span class="ui-98">Created on <time class="ui-98">17 Dec, 2026</time> by Rajesh Saini</span><span class="ui-97">•</span><span class="ui-98">Updated on <time class="ui-98">17 Dec, 2026</time> by Rajesh Saini</span><hr class="ui-777">
                                <div class="ui-857">
                                    <div class="ui-22">
                                        <h4 class="ui-187">
                                            <svg class="ui-1317" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                <path class="ui-504" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" stroke-linecap="round" stroke-linejoin="round">
                                                </path>
                                            </svg> Accounting
                                        </h4>
                                        <div class="ui-143">
                                            <p class="ui-503">No accounting activities for this hotel
                                            </p>
                                            <p class="ui-51">Log payments regarding bookings or services for this hotel to manage the accounting.
                                            </p>
                                            <div class="ui-0"><a class="ui-1318" href="#preview">View Due Payments 
                                                <svg class="ui-156" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path class="ui-157" d="M19 9l-7 7-7-7">
                                                    </path>
                                                </svg></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-5">
                                        <div class="ui-22">
                                            <div class="ui-1319">
                                                <div class="ui-119">
                                                    <div class="ui-0">
                                                        <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path class="ui-9" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                                            </path>
                                                        </svg>
                                                    </div>
                                                    <h4 class="ui-187">Contacts
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="ui-143">
                                                <p class="ui-1072">No contacts found
                                                </p>
                                                <p class="ui-51">Add contacts like spokesperson for better communication and sharing across organisation
                                                </p>
                                                <div class="ui-0"><a class="ui-513" href="#preview" role="button">
                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                        </path>
                                                    </svg> Add Contact</a>
                                                </div>
                                            </div>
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
