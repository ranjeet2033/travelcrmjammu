@extends('layouts.travelcrm')

@section('title', 'Transport Supplier')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-1">
                <div class="ui-2">
                    <div class="ui-0">
                        <h2 class="ui-3">Transport Suppliers
                        </h2>
                    </div>
                    <div class="ui-4">
                        <div class="ui-5">
                            <section class="ui-0" aria-label="Primary">
                                <div class="ui-481">
                                    <div class="ui-7">
                                        <svg class="ui-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path class="ui-9" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                            </path>
                                        </svg>
                                    </div><input class="ui-10" placeholder="Search..." type="search"><a class="ui-11" title="Advanced Filters" href="#preview" role="button">
                                    <svg class="ui-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-13" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                                        </path>
                                    </svg></a>
                                </div>
                            </section>
                        </div>
                        <div class="ui-0">
                            <div class="ui-119"><a class="ui-123" href="{{ url('/screens/suppliers-new-a626b2af.html') }}">
                                <svg class="ui-272" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path class="ui-125" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                                    </path>
                                </svg> Add Supplier</a><a class="ui-120" href="#preview">Merge Suppliers</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ui-15">
                    <div class="ui-5">
                        <div class="ui-21">
                            <div class="ui-22">
                                <div class="ui-23">
                                    <div class="ui-24">
                                        <div class="ui-25">
                                            <p class="ui-26">Showing 1 - 15 of 51 Items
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
                                                                <th class="ui-39">Name
                                                                </th>
                                                                <th class="ui-40">Contacts
                                                                </th>
                                                                <th class="ui-91">
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="ui-42">
                                                            <tr class="ui-38">
                                                                <td class="ui-43"><a class="ui-45" href="{{ url('/screens/suppliers-1347.html') }}">
                                                                    <div class="ui-475">
                                                                        <p class="ui-47">ABC Cars
                                                                        </p><span class="ui-82">
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-477" d="M10 20v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M14 20v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M18 20v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M21 20H3">
                                                                            </path>
                                                                            <path class="ui-477" d="M6 20v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M8 16V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v12">
                                                                            </path>
                                                                            <rect class="ui-477" x="4" y="6">
                                                                            </rect>
                                                                        </svg><span class="ui-478">•</span>
                                                                        <div class="ui-479">
                                                                            <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-477" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                                                                </path>
                                                                            </svg>
                                                                        </div><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-477" d="M10 2h4">
                                                                            </path>
                                                                            <path class="ui-477" d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8">
                                                                            </path>
                                                                            <path class="ui-477" d="M7 14h.01">
                                                                            </path>
                                                                            <path class="ui-477" d="M17 14h.01">
                                                                            </path>
                                                                            <rect class="ui-477" x="3" y="10">
                                                                            </rect>
                                                                            <path class="ui-477" d="M5 18v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M19 18v2">
                                                                            </path>
                                                                        </svg><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                                            <path class="ui-477" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" stroke-linecap="round" stroke-linejoin="round">
                                                                            </path>
                                                                        </svg><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="currentColor">
                                                                            <path class="ui-477" d="M5.252 12.742h15.181a.51.51 0 01.394.173.64.64 0 01.173.393v3.937h-2.252v-2.252H5.252v2.252H3V6.568a.56.56 0 01.173-.41.49.49 0 01.394-.157h1.118c.158 0 .289.053.394.158a.61.61 0 01.173.41v6.173zm5.055-2.804c0-.62-.22-1.15-.661-1.59a2.169 2.169 0 00-1.59-.662c-.62 0-1.15.22-1.591.662a2.11 2.11 0 00-.646 1.59c.01.62.226 1.15.646 1.59.42.442.95.662 1.59.662.64 0 1.17-.22 1.59-.661.42-.441.641-.971.662-1.59zM21 12.19v-.567c0-.934-.33-1.732-.992-2.393-.662-.662-1.454-.987-2.378-.977h-6.19a.534.534 0 00-.393.158.593.593 0 00-.173.393v3.386H21z">
                                                                            </path>
                                                                        </svg><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-477" d="M20.4965 27.1797H4.49902V4.55434H20.4965C22.1559 4.55434 23.501 5.87755 23.501 7.50978V24.2242C23.501 25.8565 22.1559 27.1797 20.4965 27.1797Z">
                                                                            </path>
                                                                            <path class="ui-477" d="M4.49902 4.55435L17.0306 1.36145C19.0192 0.78487 21.0163 2.5356 20.762 4.55435">
                                                                            </path>
                                                                            <path class="ui-477" d="M20.1097 14.17C20.1097 17.7573 17.3742 20.6654 13.9997 20.6654C10.6252 20.6654 7.88965 17.7573 7.88965 14.17C7.88965 10.5827 10.6252 7.67457 13.9997 7.67457C17.3742 7.67457 20.1097 10.5827 20.1097 14.17Z">
                                                                            </path>
                                                                            <path class="ui-477" d="M13.4798 8.69272C11.2119 13.1321 11.1942 16.1939 13.4432 20.6157">
                                                                            </path>
                                                                            <path class="ui-477" d="M14.5452 20.6156C16.7964 16.1864 16.7972 13.1247 14.5312 8.69261">
                                                                            </path>
                                                                            <path class="ui-477" d="M8.07129 14.6548H19.9182">
                                                                            </path>
                                                                            <path class="ui-477" d="M8.11426 23.9465H10.9508">
                                                                            </path>
                                                                            <path class="ui-477" d="M14.2383 23.9465H20.1105">
                                                                            </path>
                                                                        </svg></span>
                                                                    </div></a>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-0">
                                                                        <div class="ui-0">Sudeep<span class="ui-97">•</span>
                                                                            <div class="ui-94"><a class="ui-138" href="#preview">
                                                                                <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-9" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-107">
                                                                    <div class="ui-64">
                                                                        <div class="ui-65"><a class="ui-146" href="#preview" role="button">
                                                                            <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                                                </path>
                                                                            </svg></a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="ui-38">
                                                                <td class="ui-43"><a class="ui-45" href="#preview">
                                                                    <div class="ui-475">
                                                                        <p class="ui-47">ABC DMC
                                                                        </p><span class="ui-82">
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-477" d="M10 20v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M14 20v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M18 20v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M21 20H3">
                                                                            </path>
                                                                            <path class="ui-477" d="M6 20v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M8 16V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v12">
                                                                            </path>
                                                                            <rect class="ui-477" x="4" y="6">
                                                                            </rect>
                                                                        </svg><span class="ui-478">•</span>
                                                                        <div class="ui-479">
                                                                            <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-477" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                                                                </path>
                                                                            </svg>
                                                                        </div><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-477" d="M10 2h4">
                                                                            </path>
                                                                            <path class="ui-477" d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8">
                                                                            </path>
                                                                            <path class="ui-477" d="M7 14h.01">
                                                                            </path>
                                                                            <path class="ui-477" d="M17 14h.01">
                                                                            </path>
                                                                            <rect class="ui-477" x="3" y="10">
                                                                            </rect>
                                                                            <path class="ui-477" d="M5 18v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M19 18v2">
                                                                            </path>
                                                                        </svg><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                                            <path class="ui-477" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" stroke-linecap="round" stroke-linejoin="round">
                                                                            </path>
                                                                        </svg><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="currentColor">
                                                                            <path class="ui-477" d="M5.252 12.742h15.181a.51.51 0 01.394.173.64.64 0 01.173.393v3.937h-2.252v-2.252H5.252v2.252H3V6.568a.56.56 0 01.173-.41.49.49 0 01.394-.157h1.118c.158 0 .289.053.394.158a.61.61 0 01.173.41v6.173zm5.055-2.804c0-.62-.22-1.15-.661-1.59a2.169 2.169 0 00-1.59-.662c-.62 0-1.15.22-1.591.662a2.11 2.11 0 00-.646 1.59c.01.62.226 1.15.646 1.59.42.442.95.662 1.59.662.64 0 1.17-.22 1.59-.661.42-.441.641-.971.662-1.59zM21 12.19v-.567c0-.934-.33-1.732-.992-2.393-.662-.662-1.454-.987-2.378-.977h-6.19a.534.534 0 00-.393.158.593.593 0 00-.173.393v3.386H21z">
                                                                            </path>
                                                                        </svg><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-477" d="M20.4965 27.1797H4.49902V4.55434H20.4965C22.1559 4.55434 23.501 5.87755 23.501 7.50978V24.2242C23.501 25.8565 22.1559 27.1797 20.4965 27.1797Z">
                                                                            </path>
                                                                            <path class="ui-477" d="M4.49902 4.55435L17.0306 1.36145C19.0192 0.78487 21.0163 2.5356 20.762 4.55435">
                                                                            </path>
                                                                            <path class="ui-477" d="M20.1097 14.17C20.1097 17.7573 17.3742 20.6654 13.9997 20.6654C10.6252 20.6654 7.88965 17.7573 7.88965 14.17C7.88965 10.5827 10.6252 7.67457 13.9997 7.67457C17.3742 7.67457 20.1097 10.5827 20.1097 14.17Z">
                                                                            </path>
                                                                            <path class="ui-477" d="M13.4798 8.69272C11.2119 13.1321 11.1942 16.1939 13.4432 20.6157">
                                                                            </path>
                                                                            <path class="ui-477" d="M14.5452 20.6156C16.7964 16.1864 16.7972 13.1247 14.5312 8.69261">
                                                                            </path>
                                                                            <path class="ui-477" d="M8.07129 14.6548H19.9182">
                                                                            </path>
                                                                            <path class="ui-477" d="M8.11426 23.9465H10.9508">
                                                                            </path>
                                                                            <path class="ui-477" d="M14.2383 23.9465H20.1105">
                                                                            </path>
                                                                        </svg></span>
                                                                    </div></a>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-0">
                                                                        <div class="ui-0">Vishal Ji<span class="ui-97">•</span>
                                                                            <div class="ui-94"><a class="ui-138" href="#preview">
                                                                                <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-9" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-107">
                                                                    <div class="ui-64">
                                                                        <div class="ui-65"><a class="ui-146" href="#preview" role="button">
                                                                            <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                                                </path>
                                                                            </svg></a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="ui-38">
                                                                <td class="ui-43"><a class="ui-45" href="#preview">
                                                                    <div class="ui-475">
                                                                        <p class="ui-47">ABC Transports
                                                                        </p><span class="ui-82">
                                                                        <div class="ui-479">
                                                                            <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-477" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                                                                </path>
                                                                            </svg>
                                                                        </div><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-477" d="M10 2h4">
                                                                            </path>
                                                                            <path class="ui-477" d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8">
                                                                            </path>
                                                                            <path class="ui-477" d="M7 14h.01">
                                                                            </path>
                                                                            <path class="ui-477" d="M17 14h.01">
                                                                            </path>
                                                                            <rect class="ui-477" x="3" y="10">
                                                                            </rect>
                                                                            <path class="ui-477" d="M5 18v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M19 18v2">
                                                                            </path>
                                                                        </svg></span>
                                                                    </div></a>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-0">
                                                                        <div class="ui-0">Akash<span class="ui-97">•</span>
                                                                            <div class="ui-94"><a class="ui-138" href="#preview">
                                                                                <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-9" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-107">
                                                                    <div class="ui-64">
                                                                        <div class="ui-65"><a class="ui-146" href="#preview" role="button">
                                                                            <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                                                </path>
                                                                            </svg></a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="ui-38">
                                                                <td class="ui-43"><a class="ui-45" href="#preview">
                                                                    <div class="ui-475">
                                                                        <p class="ui-47">ABC Travel Company
                                                                        </p><span class="ui-82">
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-477" d="M10 20v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M14 20v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M18 20v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M21 20H3">
                                                                            </path>
                                                                            <path class="ui-477" d="M6 20v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M8 16V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v12">
                                                                            </path>
                                                                            <rect class="ui-477" x="4" y="6">
                                                                            </rect>
                                                                        </svg><span class="ui-478">•</span>
                                                                        <div class="ui-479">
                                                                            <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-477" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                                                                </path>
                                                                            </svg>
                                                                        </div><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-477" d="M10 2h4">
                                                                            </path>
                                                                            <path class="ui-477" d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8">
                                                                            </path>
                                                                            <path class="ui-477" d="M7 14h.01">
                                                                            </path>
                                                                            <path class="ui-477" d="M17 14h.01">
                                                                            </path>
                                                                            <rect class="ui-477" x="3" y="10">
                                                                            </rect>
                                                                            <path class="ui-477" d="M5 18v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M19 18v2">
                                                                            </path>
                                                                        </svg><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                                            <path class="ui-477" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" stroke-linecap="round" stroke-linejoin="round">
                                                                            </path>
                                                                        </svg><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="currentColor">
                                                                            <path class="ui-477" d="M5.252 12.742h15.181a.51.51 0 01.394.173.64.64 0 01.173.393v3.937h-2.252v-2.252H5.252v2.252H3V6.568a.56.56 0 01.173-.41.49.49 0 01.394-.157h1.118c.158 0 .289.053.394.158a.61.61 0 01.173.41v6.173zm5.055-2.804c0-.62-.22-1.15-.661-1.59a2.169 2.169 0 00-1.59-.662c-.62 0-1.15.22-1.591.662a2.11 2.11 0 00-.646 1.59c.01.62.226 1.15.646 1.59.42.442.95.662 1.59.662.64 0 1.17-.22 1.59-.661.42-.441.641-.971.662-1.59zM21 12.19v-.567c0-.934-.33-1.732-.992-2.393-.662-.662-1.454-.987-2.378-.977h-6.19a.534.534 0 00-.393.158.593.593 0 00-.173.393v3.386H21z">
                                                                            </path>
                                                                        </svg><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-477" d="M20.4965 27.1797H4.49902V4.55434H20.4965C22.1559 4.55434 23.501 5.87755 23.501 7.50978V24.2242C23.501 25.8565 22.1559 27.1797 20.4965 27.1797Z">
                                                                            </path>
                                                                            <path class="ui-477" d="M4.49902 4.55435L17.0306 1.36145C19.0192 0.78487 21.0163 2.5356 20.762 4.55435">
                                                                            </path>
                                                                            <path class="ui-477" d="M20.1097 14.17C20.1097 17.7573 17.3742 20.6654 13.9997 20.6654C10.6252 20.6654 7.88965 17.7573 7.88965 14.17C7.88965 10.5827 10.6252 7.67457 13.9997 7.67457C17.3742 7.67457 20.1097 10.5827 20.1097 14.17Z">
                                                                            </path>
                                                                            <path class="ui-477" d="M13.4798 8.69272C11.2119 13.1321 11.1942 16.1939 13.4432 20.6157">
                                                                            </path>
                                                                            <path class="ui-477" d="M14.5452 20.6156C16.7964 16.1864 16.7972 13.1247 14.5312 8.69261">
                                                                            </path>
                                                                            <path class="ui-477" d="M8.07129 14.6548H19.9182">
                                                                            </path>
                                                                            <path class="ui-477" d="M8.11426 23.9465H10.9508">
                                                                            </path>
                                                                            <path class="ui-477" d="M14.2383 23.9465H20.1105">
                                                                            </path>
                                                                        </svg></span>
                                                                    </div></a>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-0">
                                                                        <div class="ui-0">Sneha Sharma<span class="ui-97">•</span>
                                                                            <div class="ui-94"><a class="ui-138" href="#preview">
                                                                                <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-9" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </div><span class="ui-97">•</span><a class="ui-147" href="#preview">
                                                                            <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-9" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                                                </path>
                                                                            </svg></a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-107">
                                                                    <div class="ui-64">
                                                                        <div class="ui-65"><a class="ui-146" href="#preview" role="button">
                                                                            <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                                                </path>
                                                                            </svg></a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="ui-38">
                                                                <td class="ui-43"><a class="ui-45" href="#preview">
                                                                    <div class="ui-475">
                                                                        <p class="ui-47">Akash Transport
                                                                        </p><span class="ui-82">
                                                                        <div class="ui-479">
                                                                            <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-477" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                                                                </path>
                                                                            </svg>
                                                                        </div><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-477" d="M10 2h4">
                                                                            </path>
                                                                            <path class="ui-477" d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8">
                                                                            </path>
                                                                            <path class="ui-477" d="M7 14h.01">
                                                                            </path>
                                                                            <path class="ui-477" d="M17 14h.01">
                                                                            </path>
                                                                            <rect class="ui-477" x="3" y="10">
                                                                            </rect>
                                                                            <path class="ui-477" d="M5 18v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M19 18v2">
                                                                            </path>
                                                                        </svg></span>
                                                                    </div></a>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-0">
                                                                        <div class="ui-0">Akash<span class="ui-97">•</span>
                                                                            <div class="ui-94"><a class="ui-138" href="#preview">
                                                                                <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-9" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </div><span class="ui-97">•</span><a class="ui-147" href="#preview">
                                                                            <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-9" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                                                </path>
                                                                            </svg></a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-107">
                                                                    <div class="ui-64">
                                                                        <div class="ui-65"><a class="ui-146" href="#preview" role="button">
                                                                            <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                                                </path>
                                                                            </svg></a>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr class="ui-38">
                                                                <td class="ui-43"><a class="ui-45" href="#preview">
                                                                    <div class="ui-475">
                                                                        <p class="ui-47">Amit
                                                                        </p><span class="ui-82">
                                                                        <div class="ui-479">
                                                                            <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-477" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                                                                </path>
                                                                            </svg>
                                                                        </div><span class="ui-478">•</span>
                                                                        <svg class="ui-476" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-477" d="M10 2h4">
                                                                            </path>
                                                                            <path class="ui-477" d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8">
                                                                            </path>
                                                                            <path class="ui-477" d="M7 14h.01">
                                                                            </path>
                                                                            <path class="ui-477" d="M17 14h.01">
                                                                            </path>
                                                                            <rect class="ui-477" x="3" y="10">
                                                                            </rect>
                                                                            <path class="ui-477" d="M5 18v2">
                                                                            </path>
                                                                            <path class="ui-477" d="M19 18v2">
                                                                            </path>
                                                                        </svg></span>
                                                                    </div></a>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <div class="ui-0">
                                                                        <div class="ui-0">Amit<span class="ui-97">•</span>
                                                                            <div class="ui-94"><a class="ui-138" href="#preview">
                                                                                <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path class="ui-9" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                                                    </path>
                                                                                </svg></a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-107">
                                                                    <div class="ui-64">
                                                                        <div class="ui-65"><a class="ui-146" href="#preview" role="button">
                                                                            <svg class="ui-28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-29" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z">
                                                                                </path>
                                                                            </svg></a>
                                                                        </div>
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
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
