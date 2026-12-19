@extends('layouts.travelcrm')

@section('title', 'Add Travel Activity')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-514">
                <div class="ui-515">
                    <nav class="ui-25">
                        <div class="ui-209"><a class="ui-516" href="{{ url('/screens/travel-activities.html') }}">
                            <svg class="ui-517" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path class="ui-98" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                </path>
                            </svg></a>
                            <h1 class="ui-187">New Travel Activity
                            </h1>
                        </div>
                        <div class="ui-0">
                            <div class="ui-518"><a class="ui-138" href="{{ url('/screens/travel-activities.html') }}">Travel Activities</a>
                                <div class="ui-138">
                                    <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-9" d="M19 9l-7 7-7-7">
                                        </path>
                                    </svg>
                                </div><a class="ui-138" href="{{ url('/screens/travel-activities-new.html') }}">New</a>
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
                                <div class="ui-1218">
                                    <div class="ui-1231">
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
                                <div class="ui-0">
                                    <div class="ui-484">
                                        <div class="ui-526">
                                            <div class="ui-131">
                                                <h3 class="ui-187">Activity Details
                                                </h3>
                                                <p class="ui-138">Please provide basic details regarding the activity.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="ui-495">
                                            <div class="ui-22">
                                                <div class="ui-131">
                                                    <div class="ui-528"><label class="ui-137">Name</label>
                                                    </div><input class="ui-1232" placeholder="e.g. Port Blair To Havelock : Private Catamaran Ferry" type="text">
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
                                </div><hr class="ui-777">
                                <div class="ui-0">
                                    <div class="ui-484">
                                        <div class="ui-526">
                                            <div class="ui-131">
                                                <h3 class="ui-187">Tourist Age and Group Configurations and Closing Day/Dates
                                                </h3>
                                                <p class="ui-138">Please provide tourist age and group configuration for tickets available in this activity e.g. Adult, Child(3-5), Child(6-12), Group (8 Pax) (2y+).
                                                </p>
                                            </div>
                                        </div>
                                        <div class="ui-495">
                                            <div class="ui-22">
                                                <div class="ui-131">
                                                    <div class="ui-528"><label class="ui-137">Tourist Age Configuration</label>
                                                    </div><input class="ui-1232" placeholder="e.g. Adult, Child(3-5), Child(6-12), Group(8 Pax)" type="text">
                                                    <div class="ui-51">
                                                        <p class="ui-51">Adult, Child (6-12)
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div><hr class="ui-777">
                                <div class="ui-0">
                                    <div class="ui-484">
                                        <div class="ui-526">
                                            <div class="ui-131">
                                                <h3 class="ui-187">Ticket Type/Packages
                                                </h3>
                                                <p class="ui-138">Please provide the ticket types or packages available for this activity.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="ui-495">
                                            <div class="ui-1233">
                                                <div class="ui-143">
                                                    <div class="ui-1234">
                                                        <div class="ui-601">
                                                            <div class="ui-1235">
                                                                <div class="ui-1236">
                                                                    <div class="ui-5">
                                                                        <div class="ui-22">
                                                                            <div class="ui-131">
                                                                                <div class="ui-528"><label class="ui-137">Name</label>
                                                                                </div><input class="ui-1237" placeholder="e.g.  Premium" type="text">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-947"><a class="ui-146" title="Remove this ticket type from the activity" href="#preview" role="button">
                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-29" d="M6 18L18 6M6 6l12 12">
                                                                            </path>
                                                                        </svg></a>
                                                                    </div>
                                                                </div>
                                                                <div class="ui-947"><a class="ui-128" href="#preview" role="button">Add More Ticket/Package Types</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="ui-131">
                                                            <div class="ui-528"><label class="ui-137">Itinerary/Details</label>
                                                                <div class="ui-51">(optional)
                                                                </div>
                                                            </div>
                                                            <div class="ui-55">
                                                                <div class="ui-1023">
                                                                    <div class="ui-196">
                                                                        <div class="ui-1024"><a class="ui-1025" href="#preview" role="button">Write</a><a class="ui-1026" href="#preview" role="button">Preview</a>
                                                                        </div>
                                                                        <div class="ui-1238">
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
                                                                    <textarea class="ui-1028" placeholder="Some details regarding this ticket type"></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div><hr class="ui-777">
                                <div class="ui-1228">
                                    <div class="ui-1229">Summary
                                    </div>
                                    <div class="ui-143">
                                        <div class="ui-131">
                                            <div class="ui-0">
                                                <h3 class="ui-1230">[Title]
                                                </h3>
                                            </div>
                                            <div class="ui-138">[Ticket Itinerary]
                                            </div>
                                        </div>
                                    </div>
                                </div><hr class="ui-777">
                                <div class="ui-0">
                                    <div class="ui-484">
                                        <div class="ui-567">
                                            <div class="ui-568">
                                                <div class="ui-321"><a class="ui-569" href="#preview" role="button">Save Details</a><a class="ui-570" href="#preview" role="button">Cancel</a>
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
