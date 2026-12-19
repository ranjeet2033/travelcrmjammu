@extends('layouts.travelcrm')

@section('title', 'Supplier Details')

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
                            <div class="ui-209"><a class="ui-516" href="{{ url('/screens/suppliers-transport.html') }}">
                                <svg class="ui-517" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path class="ui-98" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                    </path>
                                </svg></a>
                                <h1 class="ui-187">ABC Cars
                                </h1>
                            </div>
                            <div class="ui-0">
                                <div class="ui-518"><a class="ui-138" href="{{ url('/screens/suppliers-transport.html') }}">Suppliers</a>
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
                <div class="ui-0">
                    <div class="ui-451">
                        <ul class="ui-227">
                            <li class="ui-228"><a class="ui-229" href="{{ url('/screens/suppliers-1347.html') }}">Details</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Package Bookings</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Cab Bookings</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Activity Bookings</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Hotel Bookings</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Payments</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Visa Bookings</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Accounting</a>
                            </li>
                            <li class="ui-230"><a class="ui-231" href="#preview">Activities</a>
                            </li>
                        </ul>
                        <div class="ui-5">
                            <div class="ui-0">
                                <div class="ui-1374">
                                    <div class="ui-488">
                                        <div class="ui-1375">
                                            <h2 class="ui-78">ABC Cars
                                            </h2>
                                            <div class="ui-131">
                                                <h3 class="ui-187">Payment Preferences
                                                </h3><span class="ui-138">
                                                <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path class="ui-9" d="M10 20v2">
                                                    </path>
                                                    <path class="ui-9" d="M14 20v2">
                                                    </path>
                                                    <path class="ui-9" d="M18 20v2">
                                                    </path>
                                                    <path class="ui-9" d="M21 20H3">
                                                    </path>
                                                    <path class="ui-9" d="M6 20v2">
                                                    </path>
                                                    <path class="ui-9" d="M8 16V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v12">
                                                    </path>
                                                    <rect class="ui-9" x="4" y="6">
                                                    </rect>
                                                </svg> Packages : N/A</span><span class="ui-138">
                                                <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                    <path class="ui-9" d="M10 2h4">
                                                    </path>
                                                    <path class="ui-9" d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8">
                                                    </path>
                                                    <path class="ui-9" d="M7 14h.01">
                                                    </path>
                                                    <path class="ui-9" d="M17 14h.01">
                                                    </path>
                                                    <rect class="ui-9" x="3" y="10">
                                                    </rect>
                                                    <path class="ui-9" d="M5 18v2">
                                                    </path>
                                                    <path class="ui-9" d="M19 18v2">
                                                    </path>
                                                </svg> Cabs : 50% 10 days after Booking Date, 50% 20 days after Service Date</span><span class="ui-138">
                                                <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                    <path class="ui-9" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" stroke-linecap="round" stroke-linejoin="round">
                                                    </path>
                                                </svg> TravelActivities : N/A</span><span class="ui-138">
                                                <svg class="ui-96" viewBox="0 0 24 24" fill="currentColor">
                                                    <path class="ui-9" d="M5.252 12.742h15.181a.51.51 0 01.394.173.64.64 0 01.173.393v3.937h-2.252v-2.252H5.252v2.252H3V6.568a.56.56 0 01.173-.41.49.49 0 01.394-.157h1.118c.158 0 .289.053.394.158a.61.61 0 01.173.41v6.173zm5.055-2.804c0-.62-.22-1.15-.661-1.59a2.169 2.169 0 00-1.59-.662c-.62 0-1.15.22-1.591.662a2.11 2.11 0 00-.646 1.59c.01.62.226 1.15.646 1.59.42.442.95.662 1.59.662.64 0 1.17-.22 1.59-.661.42-.441.641-.971.662-1.59zM21 12.19v-.567c0-.934-.33-1.732-.992-2.393-.662-.662-1.454-.987-2.378-.977h-6.19a.534.534 0 00-.393.158.593.593 0 00-.173.393v3.386H21z">
                                                    </path>
                                                </svg> Hotel : N/A</span><span class="ui-138">
                                                <svg class="ui-96" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path class="ui-9" d="M20.4965 27.1797H4.49902V4.55434H20.4965C22.1559 4.55434 23.501 5.87755 23.501 7.50978V24.2242C23.501 25.8565 22.1559 27.1797 20.4965 27.1797Z">
                                                    </path>
                                                    <path class="ui-9" d="M4.49902 4.55435L17.0306 1.36145C19.0192 0.78487 21.0163 2.5356 20.762 4.55435">
                                                    </path>
                                                    <path class="ui-9" d="M20.1097 14.17C20.1097 17.7573 17.3742 20.6654 13.9997 20.6654C10.6252 20.6654 7.88965 17.7573 7.88965 14.17C7.88965 10.5827 10.6252 7.67457 13.9997 7.67457C17.3742 7.67457 20.1097 10.5827 20.1097 14.17Z">
                                                    </path>
                                                    <path class="ui-9" d="M13.4798 8.69272C11.2119 13.1321 11.1942 16.1939 13.4432 20.6157">
                                                    </path>
                                                    <path class="ui-9" d="M14.5452 20.6156C16.7964 16.1864 16.7972 13.1247 14.5312 8.69261">
                                                    </path>
                                                    <path class="ui-9" d="M8.07129 14.6548H19.9182">
                                                    </path>
                                                    <path class="ui-9" d="M8.11426 23.9465H10.9508">
                                                    </path>
                                                    <path class="ui-9" d="M14.2383 23.9465H20.1105">
                                                    </path>
                                                </svg> Visa</span>
                                            </div>
                                            <div class="ui-219">
                                                <p class="ui-138">Country:
                                                </p><span class="ui-0">N/A</span>
                                            </div>
                                        </div>
                                        <div class="ui-129"><a class="ui-145" href="#preview" role="button">
                                            <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path class="ui-34" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg> Edit Payment Preference</a><a class="ui-1376" href="#preview" role="button">
                                            <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path class="ui-34" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg> Edit</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="ui-1377">
                                    <div class="ui-0">
                                        <div class="ui-1378">
                                            <div class="ui-649">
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
                                                        </div><label class="ui-909"><input class="ui-237" type="checkbox">
                                                        <p class="ui-137">Only Disabled
                                                        </p></label>
                                                    </div>
                                                    <div class="ui-35">
                                                        <table class="ui-36">
                                                            <thead class="ui-37">
                                                                <tr class="ui-38">
                                                                    <th class="ui-39">
                                                                    </th>
                                                                    <th class="ui-40">Name
                                                                    </th>
                                                                    <th class="ui-40">Designation
                                                                    </th>
                                                                    <th class="ui-40">Phone Number
                                                                    </th>
                                                                    <th class="ui-90">Email
                                                                    </th>
                                                                    <th class="ui-41">
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="ui-42">
                                                                <tr class="ui-38">
                                                                    <td class="ui-43">
                                                                        <div class="ui-1379">
                                                                            <svg class="ui-1380" viewBox="0 0 20 20" fill="currentColor">
                                                                                <path class="ui-564" d="M3 6a3 3 0 013-3h10a1 1 0 01.8 1.6L14.25 8l2.55 3.4A1 1 0 0116 13H6a1 1 0 00-1 1v3a1 1 0 11-2 0V6z">
                                                                                </path>
                                                                            </svg>
                                                                        </div>
                                                                    </td>
                                                                    <td class="ui-49">
                                                                        <div class="ui-131">
                                                                            <p class="ui-0">Sudeep
                                                                            </p>
                                                                        </div>
                                                                    </td>
                                                                    <td class="ui-49">
                                                                        <p class="ui-138">-
                                                                        </p>
                                                                    </td>
                                                                    <td class="ui-49">
                                                                        <div class="ui-94"><a class="ui-138" href="#preview"> +91-1234656522</a>
                                                                        </div>
                                                                    </td>
                                                                    <td class="ui-99">
                                                                    </td>
                                                                    <td class="ui-63">
                                                                        <div class="ui-65"><a class="ui-146" href="#preview" role="button">
                                                                            <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                                                </path>
                                                                            </svg></a>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                            <tfoot class="ui-826">
                                                                <tr class="ui-38">
                                                                    <td class="ui-827" colspan="6"><a class="ui-32" href="#preview" role="button">
                                                                        <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                            </path>
                                                                        </svg> Add Contact</a>
                                                                    </td>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ui-495">
                                                <div class="ui-22">
                                                    <div class="ui-209">
                                                        <div class="ui-0">
                                                            <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                <path class="ui-9" d="M7.05 16.05a7 7 0 019.9 0m-9.9 0A7 7 0 005 21h7m-4.95-4.95L12 21m4.95-4.95A7 7 0 0119 21h-7m4.95-4.95L12 21m4-14a4 4 0 11-8 0 4 4 0 018 0z">
                                                                </path>
                                                            </svg>
                                                        </div>
                                                        <h4 class="ui-187">Drivers
                                                        </h4>
                                                    </div>
                                                    <div class="ui-35">
                                                        <table class="ui-36">
                                                            <thead class="ui-37">
                                                                <tr class="ui-38">
                                                                    <th class="ui-39">Name
                                                                    </th>
                                                                    <th class="ui-40">Phone Number(s)
                                                                    </th>
                                                                    <th class="ui-40">Email
                                                                    </th>
                                                                    <th class="ui-91">
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody class="ui-42">
                                                                <tr class="ui-38">
                                                                    <td class="ui-43">Raju
                                                                    </td>
                                                                    <td class="ui-49">
                                                                        <div class="ui-94"><a class="ui-138" href="#preview"> +91-8998898989</a>
                                                                        </div>
                                                                    </td>
                                                                    <td class="ui-49">
                                                                    </td>
                                                                    <td class="ui-107"><a class="ui-146" title="Edit Driver Details" href="#preview" role="button">
                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                            </path>
                                                                        </svg></a>
                                                                    </td>
                                                                </tr>
                                                                <tr class="ui-38">
                                                                    <td class="ui-43">Raam
                                                                    </td>
                                                                    <td class="ui-49">
                                                                        <div class="ui-94"><a class="ui-138" href="#preview"> +91-8998898989</a>
                                                                        </div>
                                                                    </td>
                                                                    <td class="ui-49">
                                                                    </td>
                                                                    <td class="ui-107"><a class="ui-146" title="Edit Driver Details" href="#preview" role="button">
                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                            </path>
                                                                        </svg></a>
                                                                    </td>
                                                                </tr>
                                                                <tr class="ui-38">
                                                                    <td class="ui-43">Mohan
                                                                    </td>
                                                                    <td class="ui-49">
                                                                        <div class="ui-94"><a class="ui-138" href="#preview"> +91-232423434</a>
                                                                        </div>
                                                                    </td>
                                                                    <td class="ui-49">
                                                                    </td>
                                                                    <td class="ui-107"><a class="ui-146" title="Edit Driver Details" href="#preview" role="button">
                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                            </path>
                                                                        </svg></a>
                                                                    </td>
                                                                </tr>
                                                                <tr class="ui-38">
                                                                    <td class="ui-43">Shyam
                                                                    </td>
                                                                    <td class="ui-49">
                                                                        <div class="ui-94"><a class="ui-138" href="#preview"> +91-9999999999</a>
                                                                        </div>
                                                                    </td>
                                                                    <td class="ui-49">
                                                                    </td>
                                                                    <td class="ui-107"><a class="ui-146" title="Edit Driver Details" href="#preview" role="button">
                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                            </path>
                                                                        </svg></a>
                                                                    </td>
                                                                </tr>
                                                                <tr class="ui-38">
                                                                    <td class="ui-43">Aman
                                                                    </td>
                                                                    <td class="ui-49">
                                                                        <div class="ui-94"><a class="ui-138" href="#preview"> +91-66787899898</a>
                                                                        </div>
                                                                    </td>
                                                                    <td class="ui-49">
                                                                    </td>
                                                                    <td class="ui-107"><a class="ui-146" title="Edit Driver Details" href="#preview" role="button">
                                                                        <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-29" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                                            </path>
                                                                        </svg></a>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                            <tfoot class="ui-826">
                                                                <tr class="ui-38">
                                                                    <td class="ui-827" colspan="4"><a class="ui-128" href="#preview" role="button">
                                                                        <svg class="ui-33" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-34" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                                                            </path>
                                                                        </svg> Add Driver</a>
                                                                    </td>
                                                                </tr>
                                                            </tfoot>
                                                        </table>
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
            </div>
        </main>
    </div>
@endsection
