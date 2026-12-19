@extends('layouts.travelcrm')

@section('title', 'Visa Service Types')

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
                            <div class="ui-209"><a class="ui-516" href="{{ url('/screens/visa.html') }}">
                                <svg class="ui-517" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path class="ui-98" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                    </path>
                                </svg></a>
                                <h1 class="ui-187">Service Details
                                </h1>
                            </div>
                            <div class="ui-0">
                                <div class="ui-518"><a class="ui-138" href="{{ url('/screens/visa.html') }}">Visa</a>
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
                <div class="ui-1347">
                    <div class="ui-0">
                        <div class="ui-1348">
                            <svg class="ui-1349" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path class="ui-564" d="M18 8c0 3.613-3.869 7.429-5.393 8.795a1 1 0 0 1-1.214 0C9.87 15.429 6 11.613 6 8a6 6 0 0 1 12 0">
                                </path>
                                <circle class="ui-564" cx="12" cy="8" r="2">
                                </circle>
                                <path class="ui-564" d="M8.714 14h-3.71a1 1 0 0 0-.948.683l-2.004 6A1 1 0 0 0 3 22h18a1 1 0 0 0 .948-1.316l-2-6a1 1 0 0 0-.949-.684h-3.712">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div class="ui-22">
                        <p class="ui-78">E-Visa
                        </p>
                        <div class="ui-484">
                            <div class="ui-131">
                                <div class="ui-1350">
                                    <svg class="ui-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-9" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" stroke-linecap="round" stroke-linejoin="round">
                                        </path>
                                    </svg>
                                    <p class="ui-82">Country
                                    </p>
                                </div>
                                <p class="ui-1049">India
                                </p>
                            </div>
                            <div class="ui-119">
                                <div class="ui-1351">
                                </div>
                                <div class="ui-131">
                                    <div class="ui-1350">
                                        <svg class="ui-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <line class="ui-9" x1="2" y1="12" x2="5" y2="12">
                                            </line>
                                            <line class="ui-9" x1="19" y1="12" x2="22" y2="12">
                                            </line>
                                            <line class="ui-9" x1="12" y1="2" x2="12" y2="5">
                                            </line>
                                            <line class="ui-9" x1="12" y1="19" x2="12" y2="22">
                                            </line>
                                            <circle class="ui-9" cx="12" cy="12" r="7">
                                            </circle>
                                            <circle class="ui-9" cx="12" cy="12" r="3">
                                            </circle>
                                        </svg>
                                        <p class="ui-82">Destination
                                        </p>
                                    </div>
                                    <p class="ui-1049">Andaman
                                    </p>
                                </div>
                            </div>
                            <div class="ui-119">
                                <div class="ui-1351">
                                </div>
                                <div class="ui-131">
                                    <div class="ui-1350">
                                        <svg class="ui-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                            <path class="ui-9" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" stroke-linecap="round" stroke-linejoin="round">
                                            </path>
                                        </svg>
                                        <p class="ui-82">Currency
                                        </p>
                                    </div>
                                    <p class="ui-1049">INR
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="ui-1352">
                            <div class="ui-1353">
                                <p class="ui-339">Documents
                                </p>
                            </div>
                            <div class="ui-1354">
                                <p class="ui-339">Default Document Group
                                </p>
                                <p class="ui-138">Driving License, Voter ID, Health Certificate, Govt. ID
                                </p>
                            </div>
                        </div>
                        <div class="ui-236"><span class="ui-0">
                            <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path class="ui-98" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                </path>
                            </svg> Created By Sneha Email on 23 Nov, 2026</span>
                        </div>
                    </div>
                </div>
                <div class="ui-1096">
                    <div class="ui-55">
                        <ul class="ui-227">
                            <li class="ui-228"><a class="ui-229" href="{{ url('/screens/visa-35.html') }}">Visa Types</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Log</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="ui-0">
                    <div class="ui-1323">
                        <div class="ui-1324">
                            <div class="ui-1319">
                                <h4 class="ui-3">Visa Types
                                </h4>
                                <div class="ui-119"><a class="ui-72" href="#preview" role="button">
                                    <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-34" d="m3 16 4 4 4-4">
                                        </path>
                                        <path class="ui-34" d="M7 20V4">
                                        </path>
                                        <path class="ui-34" d="m21 8-4-4-4 4">
                                        </path>
                                        <path class="ui-34" d="M17 4v16">
                                        </path>
                                    </svg>Re-arrange</a>
                                </div>
                            </div>
                            <ul class="ui-673">
                                <li class="ui-1325">
                                    <div class="ui-1355">
                                        <div class="ui-693">
                                            <div class="ui-1356">
                                                <div class="ui-1357">
                                                    <p class="ui-997">Visa For Tourist (Adults)
                                                    </p>
                                                    <div class="ui-695"><span class="ui-1358">E-Visa</span><span class="ui-1359">Tourism</span>
                                                    </div>
                                                </div>
                                                <div class="ui-1010"><a class="ui-701" href="#preview" role="button">
                                                    <svg class="ui-113" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-114" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                        </path>
                                                    </svg></a>
                                                </div>
                                            </div>
                                            <div class="ui-1360">
                                                <div class="ui-663">
                                                    <p class="ui-663">
                                                        <svg class="ui-1361" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path class="ui-1192" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" stroke-linecap="round" stroke-linejoin="round">
                                                            </path>
                                                        </svg> Processing Day or Hour: 20 Days
                                                    </p>
                                                </div><span class="ui-1338">•</span>
                                                <div class="ui-663">
                                                    <p class="ui-663">
                                                        <svg class="ui-1361" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                            <path class="ui-1192" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                            </path>
                                                        </svg> Rate Valid Upto: 31 Jan, 2027
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ui-993">
                                            <div class="ui-549">
                                                <div class="ui-1362">
                                                    <svg class="ui-1363" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-699" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                        </path>
                                                    </svg>
                                                    <p class="ui-698">Duration
                                                    </p>
                                                </div>
                                                <p class="ui-1364">15 Months
                                                </p>
                                            </div>
                                            <div class="ui-549">
                                                <div class="ui-1362">
                                                    <svg class="ui-1363" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-699" d="m3 16 4 4 4-4">
                                                        </path>
                                                        <path class="ui-699" d="M7 20V4">
                                                        </path>
                                                        <path class="ui-699" d="m21 8-4-4-4 4">
                                                        </path>
                                                        <path class="ui-699" d="M17 4v16">
                                                        </path>
                                                    </svg>
                                                    <p class="ui-698">Entries
                                                    </p>
                                                </div>
                                                <p class="ui-1364">Multiple
                                                </p>
                                            </div>
                                            <div class="ui-549">
                                                <div class="ui-1362">
                                                    <svg class="ui-1363" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                        <path class="ui-699" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" stroke-linecap="round" stroke-linejoin="round">
                                                        </path>
                                                    </svg>
                                                    <p class="ui-698">Cost Price/Person
                                                    </p>
                                                </div><span class="ui-663" title="INR 1,500"><sup class="ui-1191">INR</sup>1,500</span>
                                            </div>
                                            <div class="ui-549">
                                                <div class="ui-1362">
                                                    <svg class="ui-1363" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                        <path class="ui-699" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" stroke-linecap="round" stroke-linejoin="round">
                                                        </path>
                                                    </svg>
                                                    <p class="ui-698">Selling Price/Person
                                                    </p>
                                                </div><span class="ui-663" title="INR 2,000"><sup class="ui-1191">INR</sup>2,000</span>
                                            </div>
                                            <div class="ui-549">
                                                <div class="ui-1362">
                                                    <svg class="ui-1363" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-699" d="M13 5h8">
                                                        </path>
                                                        <path class="ui-699" d="M13 12h8">
                                                        </path>
                                                        <path class="ui-699" d="M13 19h8">
                                                        </path>
                                                        <path class="ui-699" d="m3 17 2 2 4-4">
                                                        </path>
                                                        <path class="ui-699" d="m3 7 2 2 4-4">
                                                        </path>
                                                    </svg>
                                                    <p class="ui-698">Application Minimum Days
                                                    </p>
                                                </div>
                                                <p class="ui-1364">20 Days
                                                </p>
                                            </div>
                                        </div><hr class="ui-1365">
                                        <div class="ui-693">
                                            <div class="ui-1366">
                                                <svg class="ui-1367" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path class="ui-1336" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                                <p class="ui-1329">Documents List
                                                </p>
                                            </div>
                                            <div class="ui-1368"><span class="ui-1369">
                                                <p class="ui-1370">Driving License
                                                </p></span><span class="ui-1369">
                                                <p class="ui-1370">Voter ID
                                                </p></span><span class="ui-1369">
                                                <p class="ui-1370">Health Certificate
                                                </p></span><span class="ui-1369">
                                                <p class="ui-1370">Govt. ID
                                                </p></span><span class="ui-1369">
                                                <p class="ui-1370">MDAC card
                                                </p></span>
                                            </div>
                                        </div>
                                        <div class="ui-675">
                                        </div><hr class="ui-1365">
                                        <div class="ui-1371">
                                            <div class="ui-1372">
                                                <div class="ui-1329">
                                                    <svg class="ui-1361" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-1192" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <p class="ui-698">Created by Sneha Email on <time class="ui-699">23 Nov, 2026</time>
                                                </p>
                                            </div><span class="ui-1373">•</span>
                                            <div class="ui-1372">
                                                <div class="ui-1329">
                                                    <svg class="ui-1361" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-1192" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <p class="ui-698">Last updated by Niharika on <time class="ui-699">10 Dec, 2026</time>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
