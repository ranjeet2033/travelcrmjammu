@extends('layouts.travelcrm')

@section('title', 'Add Transport Service')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-514">
                <div class="ui-515">
                    <nav class="ui-25">
                        <div class="ui-209"><a class="ui-516" href="{{ url('/screens/transport-services.html') }}">
                            <svg class="ui-517" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path class="ui-98" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                </path>
                            </svg></a>
                            <h1 class="ui-187">New Service
                            </h1>
                        </div>
                        <div class="ui-0">
                            <div class="ui-518"><a class="ui-138" href="{{ url('/screens/transport-services.html') }}">Transport Services</a>
                                <div class="ui-138">
                                    <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-9" d="M19 9l-7 7-7-7">
                                        </path>
                                    </svg>
                                </div><a class="ui-138" href="{{ url('/screens/transport-services-new.html') }}">New</a>
                            </div>
                        </div>
                    </nav>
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
                                            <div class="ui-119">
                                                <div class="ui-0">
                                                    <svg class="ui-1223" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-98" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                                        </path>
                                                        <path class="ui-98" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div class="ui-55">
                                                    <h3 class="ui-3">Locations
                                                    </h3>
                                                    <p class="ui-138">Add pickup-drop location along with a short code for quick identification.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ui-495">
                                            <div class="ui-22">
                                                <div class="ui-0">
                                                    <div class="ui-484">
                                                        <div class="ui-495">
                                                            <div class="ui-131">
                                                                <div class="ui-528"><label class="ui-137">Start City</label>
                                                                </div>
                                                                <div class="ui-0">
                                                                    <div class="ui-1"><input class="ui-531" placeholder="Type to search..." type="search">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="ui-495">
                                                            <div class="ui-131">
                                                                <div class="ui-528"><label class="ui-137">End City</label>
                                                                    <div class="ui-51">(optional)
                                                                    </div>
                                                                </div>
                                                                <div class="ui-0">
                                                                    <div class="ui-1"><input class="ui-531" placeholder="Type to search..." type="search">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ui-0">
                                                    <div class="ui-484">
                                                        <div class="ui-495">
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
                                            </div>
                                        </div>
                                    </div>
                                </div><hr class="ui-777">
                                <div class="ui-0">
                                    <div class="ui-484">
                                        <div class="ui-526">
                                            <div class="ui-119">
                                                <div class="ui-0">
                                                    <svg class="ui-1223" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-98" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div class="ui-131">
                                                    <h3 class="ui-3">Service and Itinerary Details
                                                    </h3>
                                                    <p class="ui-138">Please provide the service name with inclusions, distance, duration and itinerary description.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ui-495">
                                            <div class="ui-15">
                                                <div class="ui-1224">
                                                    <div class="ui-647">
                                                        <div class="ui-131">
                                                            <div class="ui-528"><label class="ui-137">Service Name</label>
                                                            </div><input class="ui-1225" placeholder="Onway sightseeing" type="text">
                                                        </div>
                                                        <div class="ui-131">
                                                            <div class="ui-528"><label class="ui-137">Description</label>
                                                            </div>
                                                            <div class="ui-55">
                                                                <div class="ui-1023">
                                                                    <div class="ui-196">
                                                                        <div class="ui-1024"><a class="ui-1025" href="#preview" role="button">Write</a><a class="ui-1026" href="#preview" role="button">Preview</a>
                                                                        </div>
                                                                        <div class="ui-1226">
                                                                            <div class="ui-219"><a class="ui-492" title="Heading" href="#preview" role="button">
                                                                                <svg class="ui-28" viewBox="0 0 16 16" fill="currentColor">
                                                                                    <path class="ui-29" d="M3.75 2a.75.75 0 0 1 .75.75V7h7V2.75a.75.75 0 0 1 1.5 0v10.5a.75.75 0 0 1-1.5 0V8.5h-7v4.75a.75.75 0 0 1-1.5 0V2.75A.75.75 0 0 1 3.75 2Z">
                                                                                    </path>
                                                                                </svg></a><a class="ui-492" title="Bold [Control+b]" href="#preview" role="button">
                                                                                <svg class="ui-28" viewBox="0 0 16 16" fill="currentColor">
                                                                                    <path class="ui-29" d="M4 2h4.5a3.501 3.501 0 0 1 2.852 5.53A3.499 3.499 0 0 1 9.5 14H4a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1Zm1 7v3h4.5a1.5 1.5 0 0 0 0-3Zm3.5-2a1.5 1.5 0 0 0 0-3H5v3Z">
                                                                                    </path>
                                                                                </svg></a><a class="ui-492" title="Italic [Control+i]" href="#preview" role="button">
                                                                                <svg class="ui-28" viewBox="0 0 16 16" fill="currentColor">
                                                                                    <path class="ui-29" d="M6 2.75A.75.75 0 0 1 6.75 2h6.5a.75.75 0 0 1 0 1.5h-2.505l-3.858 9H9.25a.75.75 0 0 1 0 1.5h-6.5a.75.75 0 0 1 0-1.5h2.505l3.858-9H6.75A.75.75 0 0 1 6 2.75Z">
                                                                                    </path>
                                                                                </svg></a><a class="ui-492" title="Link [Control+k]" href="#preview" role="button">
                                                                                <svg class="ui-28" viewBox="0 0 16 16" fill="currentColor">
                                                                                    <path class="ui-29" d="m7.775 3.275 1.25-1.25a3.5 3.5 0 1 1 4.95 4.95l-2.5 2.5a3.5 3.5 0 0 1-4.95 0 .751.751 0 0 1 .018-1.042.751.751 0 0 1 1.042-.018 1.998 1.998 0 0 0 2.83 0l2.5-2.5a2.002 2.002 0 0 0-2.83-2.83l-1.25 1.25a.751.751 0 0 1-1.042-.018.751.751 0 0 1-.018-1.042Zm-4.69 9.64a1.998 1.998 0 0 0 2.83 0l1.25-1.25a.751.751 0 0 1 1.042.018.751.751 0 0 1 .018 1.042l-1.25 1.25a3.5 3.5 0 1 1-4.95-4.95l2.5-2.5a3.5 3.5 0 0 1 4.95 0 .751.751 0 0 1-.018 1.042.751.751 0 0 1-1.042.018 1.998 1.998 0 0 0-2.83 0l-2.5 2.5a1.998 1.998 0 0 0 0 2.83Z">
                                                                                    </path>
                                                                                </svg></a><a class="ui-492" title="Numbered List [Control+Shift+7]" href="#preview" role="button">
                                                                                <svg class="ui-28" viewBox="0 0 16 16" fill="currentColor">
                                                                                    <path class="ui-29" d="M5 3.25a.75.75 0 0 1 .75-.75h8.5a.75.75 0 0 1 0 1.5h-8.5A.75.75 0 0 1 5 3.25Zm0 5a.75.75 0 0 1 .75-.75h8.5a.75.75 0 0 1 0 1.5h-8.5A.75.75 0 0 1 5 8.25Zm0 5a.75.75 0 0 1 .75-.75h8.5a.75.75 0 0 1 0 1.5h-8.5a.75.75 0 0 1-.75-.75ZM.924 10.32a.5.5 0 0 1-.851-.525l.001-.001.001-.002.002-.004.007-.011c.097-.144.215-.273.348-.384.228-.19.588-.392 1.068-.392.468 0 .858.181 1.126.484.259.294.377.673.377 1.038 0 .987-.686 1.495-1.156 1.845l-.047.035c-.303.225-.522.4-.654.597h1.357a.5.5 0 0 1 0 1H.5a.5.5 0 0 1-.5-.5c0-1.005.692-1.52 1.167-1.875l.035-.025c.531-.396.8-.625.8-1.078a.57.57 0 0 0-.128-.376C1.806 10.068 1.695 10 1.5 10a.658.658 0 0 0-.429.163.835.835 0 0 0-.144.153ZM2.003 2.5V6h.503a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1h.503V3.308l-.28.14a.5.5 0 0 1-.446-.895l1.003-.5a.5.5 0 0 1 .723.447Z">
                                                                                    </path>
                                                                                </svg></a><a class="ui-492" title="Unordered List [Control+Shift+8]" href="#preview" role="button">
                                                                                <svg class="ui-28" viewBox="0 0 16 16" fill="currentColor">
                                                                                    <path class="ui-29" d="M5.75 2.5h8.5a.75.75 0 0 1 0 1.5h-8.5a.75.75 0 0 1 0-1.5Zm0 5h8.5a.75.75 0 0 1 0 1.5h-8.5a.75.75 0 0 1 0-1.5Zm0 5h8.5a.75.75 0 0 1 0 1.5h-8.5a.75.75 0 0 1 0-1.5ZM2 14a1 1 0 1 1 0-2 1 1 0 0 1 0 2Zm1-6a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM2 4a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </div>
                                                                            <div class="ui-0"><a class="ui-32" href="#preview" role="button">
                                                                                <svg class="ui-33" viewBox="0 0 24 24" fill="currentColor">
                                                                                    <path class="ui-34" d="M9 4.5a.75.75 0 01.721.544l.813 2.846a3.75 3.75 0 002.576 2.576l2.846.813a.75.75 0 010 1.442l-2.846.813a3.75 3.75 0 00-2.576 2.576l-.813 2.846a.75.75 0 01-1.442 0l-.813-2.846a3.75 3.75 0 00-2.576-2.576l-2.846-.813a.75.75 0 010-1.442l2.846-.813A3.75 3.75 0 007.466 7.89l.813-2.846A.75.75 0 019 4.5zM18 1.5a.75.75 0 01.728.568l.258 1.036c.236.94.97 1.674 1.91 1.91l1.036.258a.75.75 0 010 1.456l-1.036.258c-.94.236-1.674.97-1.91 1.91l-.258 1.036a.75.75 0 01-1.456 0l-.258-1.036a2.625 2.625 0 00-1.91-1.91l-1.036-.258a.75.75 0 010-1.456l1.036-.258a2.625 2.625 0 001.91-1.91l.258-1.036A.75.75 0 0118 1.5zM16.5 15a.75.75 0 01.712.513l.394 1.183c.15.447.5.799.948.948l1.183.395a.75.75 0 010 1.422l-1.183.395c-.447.15-.799.5-.948.948l-.395 1.183a.75.75 0 01-1.422 0l-.395-1.183a1.5 1.5 0 00-.948-.948l-1.183-.395a.75.75 0 010-1.422l1.183-.395c.447-.15.799-.5.948-.948l.395-1.183A.75.75 0 0116.5 15z">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-0">
                                                                    <textarea class="ui-1028" placeholder="Upon your arrival at Railway Station, your driver will escort you to your hotel..."></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="ui-0">
                                                        </div>
                                                    </div><hr class="ui-1096">
                                                </div>
                                            </div>
                                            <div class="ui-191"><a class="ui-1227" title="Add another service" href="#preview" role="button">
                                                <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                    </path>
                                                </svg> Add another service</a>
                                            </div>
                                        </div>
                                    </div>
                                </div><hr class="ui-532">
                                <div class="ui-1228">
                                    <div class="ui-1229">Summary
                                    </div>
                                    <div class="ui-0">
                                        <h3 class="ui-1230">[Title]
                                        </h3>
                                    </div>
                                    <p class="ui-0">
                                    </p>
                                    <div class="ui-138">[Itinerary]
                                    </div>
                                </div><hr class="ui-777">
                                <div class="ui-556">
                                    <div class="ui-557">
                                        <div class="ui-1217">
                                            <div class="ui-22">
                                                <div class="ui-321"><a class="ui-569" href="#preview" role="button">Save Service</a><a class="ui-570" href="#preview" role="button">Cancel</a>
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
