@extends('layouts.travelcrm')

@section('title', 'Travel Activity Details')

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
                            <div class="ui-209"><a class="ui-516" href="{{ url('/screens/travel-activities.html') }}">
                                <svg class="ui-517" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path class="ui-98" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                    </path>
                                </svg></a>
                                <h1 class="ui-187">Travel Activity Details
                                </h1>
                            </div>
                            <div class="ui-0">
                                <div class="ui-518"><a class="ui-138" href="{{ url('/screens/travel-activities.html') }}">Travel Activities</a>
                                    <div class="ui-138">
                                        <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path class="ui-9" d="M19 9l-7 7-7-7">
                                            </path>
                                        </svg>
                                    </div><a class="ui-138" href="{{ url('/screens/travel-activities-23922.html') }}">Albert Hall</a>
                                </div>
                            </div>
                        </nav>
                        <div class="ui-519">
                            <div class="ui-0">
                                <div class="ui-321"><a class="ui-1346" href="#preview">
                                    <svg class="ui-156" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-157" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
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
                <div class="ui-1321">
                    <div class="ui-755">
                        <div class="ui-22">
                            <header class="ui-131">
                                <h2 class="ui-3">Albert Hall
                                </h2>
                            </header>
                            <div class="ui-321">
                                <div class="ui-131">
                                    <p class="ui-51">Trip Destinations
                                    </p>
                                    <p class="ui-0">Rajasthan
                                    </p>
                                </div>
                                <div class="ui-131">
                                    <p class="ui-51">Tickets For
                                    </p>
                                    <p class="ui-0">Adult, Child (0-5)
                                    </p>
                                </div>
                                <div class="ui-131">
                                    <p class="ui-51">Complimentary Till
                                    </p>
                                    <p class="ui-0">2 yrs
                                    </p>
                                </div>
                            </div>
                            <div class="ui-484">
                                <div class="ui-131">
                                    <p class="ui-51">Created By
                                    </p>
                                    <p class="ui-0">Ravi
                                    </p>
                                    <p class="ui-51"><time class="ui-54">on 16 May, 2025</time>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="ui-22">
                            <div class="ui-22"><label class="ui-1310">
                                <svg class="ui-1311" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path class="ui-198" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg></label>
                                <div class="ui-0"><a class="ui-128" href="#preview" role="button">Add Image</a>
                                </div>
                            </div>
                            <p class="ui-51">
                                <svg class="ui-53" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path class="ui-54" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg> Fallback image when individual tickets/packages image is not available.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="ui-1096">
                    <div class="ui-55">
                        <ul class="ui-227">
                            <li class="ui-228"><a class="ui-229" href="{{ url('/screens/travel-activities-23922.html') }}">Tickets/Packages</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Log</a>
                            </li>
                        </ul>
                        <div class="ui-5">
                            <div class="ui-1323">
                                <div class="ui-1324">
                                    <div class="ui-1319">
                                        <h4 class="ui-3">Tickets/Packages
                                        </h4>
                                        <div class="ui-209">
                                        </div>
                                    </div>
                                    <ul class="ui-673">
                                        <li class="ui-1325">
                                            <div class="ui-663">
                                                <div class="ui-993">
                                                    <div class="ui-672">
                                                        <div class="ui-673">
                                                            <div class="ui-693">
                                                                <div class="ui-1326">
                                                                    <div class="ui-1327">
                                                                        <div class="ui-549">
                                                                            <h5 class="ui-674">Entry Ticket 
                                                                            </h5>
                                                                            <div class="ui-1328">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-663">
                                                                        <div class="ui-700"><a class="ui-701" href="#preview" role="button">
                                                                            <svg class="ui-113" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-114" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                                                </path>
                                                                            </svg></a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-1329">
                                                                    <div class="ui-1330">
                                                                        <p class="ui-1332">Jaipur’s central museum showcasing art, artifacts, and Rajasthani culture.
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="ui-1334">
                                                                <div class="ui-1014">
                                                                    <div class="ui-663">
                                                                        <svg class="ui-1335" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-1336" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                    <p class="ui-874">Created by Ravi on <time class="ui-1337">16 May, 2025</time>
                                                                    </p><span class="ui-1338">•</span>
                                                                    <p class="ui-874">Last Updated by Sneha Email on <time class="ui-1337">19 Aug, 2026</time>
                                                                    </p><span class="ui-1338">•</span>
                                                                    <p class="ui-874">Rates Updated by Kuldeep
                                                                    </p><span class="ui-1338">•</span>
                                                                    <p class="ui-874">Rate Validity on <time class="ui-1337">30 Apr, 2026</time>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="ui-1339">
                                                        <div class="ui-673"><label class="ui-1344">
                                                            <svg class="ui-1345" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                <path class="ui-1190" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                                </path>
                                                            </svg></label>
                                                            <div class="ui-663"><a class="ui-115" href="#preview" role="button">Add Image</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
