@extends('layouts.travelcrm')

@section('title', 'New Hotel')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-514">
                <div class="ui-515">
                    <nav class="ui-25">
                        <div class="ui-209"><a class="ui-516" href="{{ url('/screens/hotels.html') }}">
                            <svg class="ui-517" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path class="ui-98" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                </path>
                            </svg></a>
                            <h1 class="ui-187">New Hotel
                            </h1>
                        </div>
                        <div class="ui-0">
                            <div class="ui-518"><a class="ui-138" href="{{ url('/screens/hotels.html') }}">Hotels</a>
                                <div class="ui-138">
                                    <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-9" d="M19 9l-7 7-7-7">
                                        </path>
                                    </svg>
                                </div><a class="ui-138" href="{{ url('/screens/hotels-new.html') }}">New Hotel</a>
                            </div>
                        </div>
                    </nav>
                    <div class="ui-519">
                        <div class="ui-0">
                            <div class="ui-0"><a class="ui-1216" href="#preview">
                                <svg class="ui-521" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path class="ui-522" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12">
                                    </path>
                                </svg> Upload via CSV</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="ui-523">
                <div class="ui-524">
                    <div class="ui-525">
                        <div class="ui-482">
                            <section class="ui-0">
                                <div class="ui-556">
                                    <div class="ui-557">
                                        <div class="ui-1217">
                                            <div class="ui-1218">
                                                <div class="ui-1219">
                                                    <div class="ui-131">
                                                        <div class="ui-119">
                                                            <div class="ui-0"><input class="ui-910" type="checkbox">
                                                            </div>
                                                            <div class="ui-131">
                                                                <div class="ui-119"><label class="ui-137">Quick Add</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="ui-0">
                                    <div class="ui-484">
                                        <div class="ui-526">
                                            <div class="ui-131">
                                                <h3 class="ui-3">Basic Details
                                                </h3>
                                                <p class="ui-138">Provide basic details e.g. name, star rating and address.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="ui-495">
                                            <div class="ui-22">
                                                <div class="ui-0">
                                                    <div class="ui-484">
                                                        <div class="ui-485">
                                                            <div class="ui-131">
                                                                <div class="ui-528"><label class="ui-137">Name</label>
                                                                </div><input class="ui-531" placeholder="Taj Hotel" type="text">
                                                            </div>
                                                        </div>
                                                        <div class="ui-495">
                                                            <div class="ui-131">
                                                                <div class="ui-528"><label class="ui-137">Stars</label>
                                                                </div><input class="ui-531" type="text">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ui-131">
                                                    <div class="ui-528"><label class="ui-137">Location</label>
                                                    </div>
                                                    <div class="ui-0">
                                                        <div class="ui-1"><input class="ui-529" placeholder="e.g. City, State, Name" type="search">
                                                        </div>
                                                    </div>
                                                    <div class="ui-51">Hotel's city location. Must match with uploaded data. This will used during filters and quote sharing
                                                    </div>
                                                </div>
                                                <div class="ui-131">
                                                    <div class="ui-528"><label class="ui-137">Trip Destinations</label>
                                                    </div>
                                                    <div class="ui-0">
                                                        <div class="ui-1"><input class="ui-529" placeholder="Type to search..." type="search">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div><hr class="ui-532">
                                <div class="ui-0">
                                    <div class="ui-484">
                                        <div class="ui-526">
                                            <div class="ui-131">
                                                <h3 class="ui-3">Services
                                                </h3>
                                                <p class="ui-138">Please provide services details available in this hotel e.g. meal plans and rooms along with checkin/checkout times and child's age range for extra bed.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="ui-495">
                                            <div class="ui-22">
                                                <div class="ui-131">
                                                    <div class="ui-528"><label class="ui-137">Meal Plans</label>
                                                    </div>
                                                    <div class="ui-0">
                                                        <div class="ui-1"><input class="ui-529" placeholder="Select meals..." type="search">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ui-0">
                                                    <ul class="ui-663">
                                                        <li class="ui-694">
                                                            <div class="ui-663">
                                                                <div class="ui-1220">
                                                                    <div class="ui-1221">
                                                                        <div class="ui-549">
                                                                            <div class="ui-1014"><label class="ui-985">Room Types</label>
                                                                            </div>
                                                                            <div class="ui-663">
                                                                                <div class="ui-1010"><input class="ui-1222" placeholder="Type to search..." type="search">
                                                                                </div>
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
                                </div><hr class="ui-532">
                                <div class="ui-556">
                                    <div class="ui-557">
                                        <div class="ui-1217">
                                            <div class="ui-22">
                                                <div class="ui-321"><a class="ui-569" href="#preview" role="button">Save Hotel Details</a><a class="ui-570" href="#preview" role="button">Cancel</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
