@extends('layouts.travelcrm')

@section('title', 'New Visa')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-514">
                <div class="ui-515">
                    <nav class="ui-25">
                        <div class="ui-209"><a class="ui-516" href="{{ url('/screens/visa.html') }}">
                            <svg class="ui-517" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path class="ui-98" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                </path>
                            </svg></a>
                            <h1 class="ui-187">New Service
                            </h1>
                        </div>
                        <div class="ui-0">
                            <div class="ui-518"><a class="ui-138" href="{{ url('/screens/visa.html') }}">Visa</a>
                                <div class="ui-138">
                                    <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-9" d="M19 9l-7 7-7-7">
                                        </path>
                                    </svg>
                                </div><a class="ui-138" href="{{ url('/screens/visa-new.html') }}">New</a>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
            <div class="ui-1239">
                <div class="ui-1240">
                    <div class="ui-1241">
                        <div class="ui-511">
                            <section class="ui-0">
                                <div class="ui-1242">
                                    <div class="ui-22">
                                        <div class="ui-1243">
                                            <div class="ui-1244">
                                                <div class="ui-1245">
                                                    <svg class="ui-563" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-564" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" stroke-linecap="round" stroke-linejoin="round">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div class="ui-55">
                                                    <h4 class="ui-3">Visa Details
                                                    </h4>
                                                    <p class="ui-138">Enter the basic information to create and manage a visa service.
                                                    </p>
                                                </div>
                                            </div>
                                        </div><hr class="ui-1096">
                                        <div class="ui-556">
                                            <div class="ui-557">
                                                <div class="ui-1246">
                                                    <div class="ui-131">
                                                        <div class="ui-131">
                                                            <div class="ui-528"><label class="ui-137">Country</label>
                                                            </div>
                                                            <div class="ui-0">
                                                                <div class="ui-1"><input class="ui-1247" placeholder="Type to search..." type="search">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <p class="ui-269">Select the country for which this visa applies
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="ui-558">
                                                    <div class="ui-131">
                                                        <div class="ui-131">
                                                            <div class="ui-528"><label class="ui-137">Destinations</label>
                                                            </div>
                                                            <div class="ui-0">
                                                                <div class="ui-1"><input class="ui-1248" placeholder="Select destinations..." type="search">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <p class="ui-269">Select the destinations where this visa is applicable.
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="ui-558">
                                                    <div class="ui-131">
                                                        <div class="ui-131">
                                                            <div class="ui-528"><label class="ui-137">Visa Name</label>
                                                            </div><input class="ui-1248" placeholder="ex-Australia Tourist Visa" type="text">
                                                        </div>
                                                        <p class="ui-269">Provide a descriptive visa name for easy identification.
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="ui-1246">
                                                    <div class="ui-131">
                                                        <div class="ui-131">
                                                            <div class="ui-528"><label class="ui-137">Currency</label>
                                                            </div>
                                                            <select class="ui-1249">
                                                                <option class="ui-75">INR
                                                                </option>
                                                                <option class="ui-75">USD
                                                                </option>
                                                                <option class="ui-75">EUR
                                                                </option>
                                                                <option class="ui-75">THB
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <p class="ui-269">Choose the default currency for this visa service
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1250">
                                                <div class="ui-868">
                                                    <div class="ui-131">
                                                        <div class="ui-143">
                                                            <div class="ui-0"><a class="ui-1227" href="#preview" role="button">
                                                                <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                    <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                    </path>
                                                                </svg> Add Documents</a>
                                                            </div>
                                                        </div>
                                                        <p class="ui-269">Add all mandatory documents applicants need to submit.
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><hr class="ui-1251">
                                    <div class="ui-1252">
                                        <div class="ui-55">
                                            <div class="ui-1244">
                                                <div class="ui-1245">
                                                    <svg class="ui-563" viewBox="0 0 24 24" fill="currentColor">
                                                        <g class="ui-564">
                                                            <path class="ui-564" d="M16.5 18.75C16.5 19.164 16.1648 19.5 15.75 19.5H8.25C7.83525 19.5 7.5 19.164 7.5 18.75C7.5 18.336 7.83525 18 8.25 18H15.75C16.1648 18 16.5 18.336 16.5 18.75ZM18.75 0.75H5.25C4.0125 0.75 3 1.7625 3 3V21C3 22.2375 4.0125 23.25 5.25 23.25H18.75C19.9875 23.25 21 22.2375 21 21V3C21 1.7625 19.9875 0.75 18.75 0.75ZM12 15.75C8.6925 15.75 6 13.0575 6 9.75C6 6.4425 8.6925 3.75 12 3.75C15.3075 3.75 18 6.4425 18 9.75C18 13.0575 15.3075 15.75 12 15.75ZM14.355 5.925C14.7 6.81 14.91 7.89 14.9775 9H16.4325C16.215 7.7025 15.435 6.5925 14.355 5.925ZM14.355 13.575C15.435 12.9075 16.215 11.7975 16.4332 10.5H14.9783C14.91 11.61 14.7 12.69 14.355 13.575ZM12 5.25C11.52 5.25 10.6875 6.66 10.53 9H13.47C13.3125 6.66 12.48 5.25 12 5.25ZM12 14.25C12.48 14.25 13.3125 12.84 13.47 10.5H10.53C10.6875 12.84 11.52 14.25 12 14.25ZM7.5675 9H9.0225C9.09 7.89 9.3 6.81 9.645 5.925C8.565 6.5925 7.785 7.7025 7.5675 9ZM7.5675 10.5C7.785 11.7975 8.565 12.9075 9.64575 13.575C9.30075 12.69 9.09075 11.61 9.02325 10.5H7.5675ZM14.9775 10.5C14.91 11.61 14.7 12.69 14.355 13.575C15.435 12.9075 16.215 11.7975 16.4332 10.5H14.9775ZM9.0225 10.5H7.5675C7.785 11.7975 8.565 12.9075 9.64575 13.575C9.3 12.69 9.09 11.61 9.0225 10.5ZM7.5675 9H9.0225C9.09 7.89 9.3 6.81 9.645 5.925C8.565 6.5925 7.785 7.7025 7.5675 9ZM12 5.25C11.52 5.25 10.6875 6.66 10.53 9H13.47C13.3125 6.66 12.48 5.25 12 5.25ZM10.53 10.5C10.6875 12.84 11.52 14.25 12 14.25C12.48 14.25 13.3125 12.84 13.47 10.5H10.53ZM14.355 5.925C14.7 6.81 14.91 7.89 14.9775 9H16.4325C16.215 7.7025 15.435 6.5925 14.355 5.925ZM16.4325 9C16.215 7.7025 15.435 6.5925 14.355 5.925C14.7 6.81 14.91 7.89 14.9775 9H16.4325ZM14.355 13.575C15.435 12.9075 16.215 11.7975 16.4332 10.5H14.9783C14.91 11.61 14.7 12.69 14.355 13.575ZM12 5.25C11.52 5.25 10.6875 6.66 10.53 9H13.47C13.3125 6.66 12.48 5.25 12 5.25ZM12 14.25C12.48 14.25 13.3125 12.84 13.47 10.5H10.53C10.6875 12.84 11.52 14.25 12 14.25ZM7.5675 9H9.0225C9.09 7.89 9.3 6.81 9.645 5.925C8.565 6.5925 7.785 7.7025 7.5675 9ZM7.5675 10.5C7.785 11.7975 8.565 12.9075 9.64575 13.575C9.30075 12.69 9.09075 11.61 9.02325 10.5H7.5675Z">
                                                            </path>
                                                        </g>
                                                    </svg>
                                                </div>
                                                <div class="ui-55">
                                                    <h4 class="ui-3">Visa Types
                                                    </h4>
                                                    <p class="ui-138">Add one or more visa types with pricing and processing details.
                                                    </p>
                                                </div>
                                            </div><hr class="ui-777">
                                        </div>
                                        <div class="ui-22">
                                            <div class="ui-55">
                                                <div class="ui-55">
                                                    <div class="ui-916">
                                                        <div class="ui-1253">
                                                            <div class="ui-0">
                                                                <div class="ui-484">
                                                                    <div class="ui-526">
                                                                        <div class="ui-131">
                                                                            <div class="ui-131">
                                                                                <div class="ui-528"><label class="ui-137">Name</label>
                                                                                </div><input class="ui-1254" placeholder="e.g.- Visa for Tourists (Adults)" type="text">
                                                                            </div>
                                                                            <p class="ui-269">Provide a descriptive name
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-526">
                                                                        <div class="ui-131">
                                                                            <div class="ui-131">
                                                                                <div class="ui-528"><label class="ui-137">Type of Visa</label>
                                                                                </div>
                                                                                <div class="ui-0">
                                                                                    <div class="ui-1"><input class="ui-1254" placeholder="Type to search..." type="search">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <p class="ui-269">Choose the applicable visa type (e.g., E-visa, Transit Visa).
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-1255">
                                                                        <div class="ui-131">
                                                                            <div class="ui-131">
                                                                                <div class="ui-528"><label class="ui-137">Processing Day or Hour</label>
                                                                                </div>
                                                                                <div class="ui-119"><input class="ui-1256" aria-label="Processing days" placeholder="Days" type="number"><input class="ui-1257" aria-label="Processing hours" placeholder="Hours" type="number">
                                                                                </div>
                                                                            </div>
                                                                            <p class="ui-269">Enter the expected processing duration in days or hours.
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-1258">
                                                                        <div class="ui-131">
                                                                            <div class="ui-131">
                                                                                <div class="ui-528"><label class="ui-137">Visa Duration</label>
                                                                                </div>
                                                                                <div class="ui-119"><input class="ui-1259" type="number">
                                                                                    <select class="ui-1260" placeholder="Min">
                                                                                        <option class="ui-75">
                                                                                        </option>
                                                                                        <option class="ui-75">Mins
                                                                                        </option>
                                                                                        <option class="ui-75">Hrs
                                                                                        </option>
                                                                                        <option class="ui-75">Days
                                                                                        </option>
                                                                                        <option class="ui-75">Months
                                                                                        </option>
                                                                                    </select>
                                                                                </div>
                                                                            </div>
                                                                            <p class="ui-269">Specify how long the visa remains valid.
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-1258">
                                                                        <div class="ui-131">
                                                                            <div class="ui-131">
                                                                                <div class="ui-528"><label class="ui-137">Entries</label>
                                                                                </div>
                                                                                <div class="ui-0">
                                                                                    <div class="ui-1"><input class="ui-1261" placeholder="Type to search..." type="search">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <p class="ui-269">Choose whether the visa allows Single or Multiple entries.
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-1255">
                                                                        <div class="ui-131">
                                                                            <div class="ui-131">
                                                                                <div class="ui-528"><label class="ui-137">Purpose of Visa</label>
                                                                                </div>
                                                                                <div class="ui-0">
                                                                                    <div class="ui-1"><input class="ui-1262" placeholder="Type to search..." type="search">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <p class="ui-269">Choose the intended travel purpose.
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-1258">
                                                                        <div class="ui-131">
                                                                            <div class="ui-131">
                                                                                <div class="ui-528"><label class="ui-137">Cost Price/Person</label>
                                                                                    <div class="ui-51">(INR)
                                                                                    </div>
                                                                                </div><input class="ui-1263" placeholder="0" type="number">
                                                                            </div>
                                                                            <p class="ui-269">Specify the cost per person for this visa type.
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-1258">
                                                                        <div class="ui-131">
                                                                            <div class="ui-131">
                                                                                <div class="ui-528"><label class="ui-137">Selling Price/Person</label>
                                                                                    <div class="ui-51">(INR)
                                                                                    </div>
                                                                                </div><input class="ui-1263" placeholder="0" type="number">
                                                                            </div>
                                                                            <p class="ui-269">Specify the selling per person for this visa type.
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-1258">
                                                                        <div class="ui-131">
                                                                            <div class="ui-131">
                                                                                <div class="ui-528"><label class="ui-137">Rate Valid Upto</label>
                                                                                </div>
                                                                                <div class="ui-1"><input class="ui-1261" placeholder="MMMM D, YYYY h:mm A" type="text">
                                                                                </div>
                                                                            </div>
                                                                            <p class="ui-269">Specify until when the current rate is valid.
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-526">
                                                                        <div class="ui-131">
                                                                            <div class="ui-131">
                                                                                <div class="ui-528"><label class="ui-137">Application Minimum Days</label>
                                                                                    <div class="ui-51">(optional)
                                                                                    </div>
                                                                                </div><input class="ui-1264" placeholder="0" type="number">
                                                                            </div>
                                                                            <p class="ui-269">Enter the minimum advance days required before the travel date.
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-868">
                                                                        <div class="ui-131">
                                                                            <div class="ui-143">
                                                                                <div class="ui-0"><a class="ui-1227" href="#preview" role="button">
                                                                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                        <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                                        </path>
                                                                                    </svg> Add Visa Type Documents</a>
                                                                                </div>
                                                                            </div>
                                                                            <p class="ui-269">Add the mandatory documents applicants must submit.
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-868">
                                                                        <div class="ui-131">
                                                                            <div class="ui-131">
                                                                                <div class="ui-528"><label class="ui-137">Description</label>
                                                                                    <div class="ui-51">(optional)
                                                                                    </div>
                                                                                </div>
                                                                                <div class="ui-55">
                                                                                    <div class="ui-1023">
                                                                                        <div class="ui-196">
                                                                                            <div class="ui-1024"><a class="ui-1025" href="#preview" role="button">Write</a><a class="ui-1026" href="#preview" role="button">Preview</a>
                                                                                            </div>
                                                                                            <div class="ui-1265">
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
                                                                                        <textarea class="ui-1028" placeholder="Enter Notes Here"></textarea>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <p class="ui-269">Include any instructions, terms, or remarks related to this visa type.
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="ui-1266"><a class="ui-27" href="#preview" role="button">
                                                                <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                    <path class="ui-29" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                                                    </path>
                                                                </svg> Duplicate</a><a class="ui-27" href="#preview" role="button">
                                                                <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                    <path class="ui-29" d="M6 18L18 6M6 6l12 12">
                                                                    </path>
                                                                </svg> Remove</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ui-0"><a class="ui-1227" href="#preview" role="button">
                                                <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                    </path>
                                                </svg> Add More Type</a>
                                            </div>
                                        </div>
                                    </div><hr class="ui-777">
                                    <div class="ui-0">
                                        <div class="ui-1250">
                                            <div class="ui-495">
                                                <div class="ui-22">
                                                    <div class="ui-321"><a class="ui-569" href="#preview" role="button">Save Service</a><a class="ui-570" href="#preview" role="button">Cancel</a>
                                                    </div>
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
