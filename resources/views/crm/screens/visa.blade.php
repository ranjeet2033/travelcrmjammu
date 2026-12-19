@extends('layouts.travelcrm')

@section('title', 'Sembark')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-1">
                <div class="ui-2">
                    <div class="ui-0">
                        <h2 class="ui-3">Visa
                        </h2>
                    </div>
                    <div class="ui-4">
                        <div class="ui-5">
                            <section class="ui-0" aria-label="Primary">
                                <div class="ui-463">
                                    <div class="ui-7">
                                        <svg class="ui-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path class="ui-9" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                            </path>
                                        </svg>
                                    </div><input class="ui-10" placeholder="Search by visa name, or visa type…" type="search"><a class="ui-11" title="Advanced Filters" href="#preview" role="button">
                                    <svg class="ui-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-13" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                                        </path>
                                    </svg></a>
                                </div>
                            </section>
                        </div>
                        <div class="ui-0">
                            <div class="ui-464"><a class="ui-120" href="{{ url('/screens/visa-new.html') }}">New Visa</a>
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
                <div class="ui-15">
                    <div class="ui-5">
                        <div class="ui-21">
                            <div class="ui-22">
                                <div class="ui-23">
                                    <div class="ui-24">
                                        <div class="ui-25">
                                            <p class="ui-26">Showing 1 - 1 of 1 Items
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
                                                                <th class="ui-39">
                                                                </th>
                                                                <th class="ui-40">
                                                                    <div class="ui-424">Country
                                                                    </div>
                                                                </th>
                                                                <th class="ui-40">
                                                                    <div class="ui-424">Visa
                                                                    </div>
                                                                </th>
                                                                <th class="ui-41">
                                                                    <div class="ui-425">
                                                                        <div class="ui-465">Visa Types
                                                                        </div>
                                                                        <div class="ui-466">Rate &amp; Validity
                                                                        </div>
                                                                        <div class="ui-466">Last Updated
                                                                        </div>
                                                                    </div>
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="ui-42">
                                                            <tr class="ui-38">
                                                                <td class="ui-340">
                                                                    <div class="ui-0">
                                                                        <svg class="ui-467" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-98" d="M20.4965 27.1797H4.49902V4.55434H20.4965C22.1559 4.55434 23.501 5.87755 23.501 7.50978V24.2242C23.501 25.8565 22.1559 27.1797 20.4965 27.1797Z">
                                                                            </path>
                                                                            <path class="ui-98" d="M4.49902 4.55435L17.0306 1.36145C19.0192 0.78487 21.0163 2.5356 20.762 4.55435">
                                                                            </path>
                                                                            <path class="ui-98" d="M20.1097 14.17C20.1097 17.7573 17.3742 20.6654 13.9997 20.6654C10.6252 20.6654 7.88965 17.7573 7.88965 14.17C7.88965 10.5827 10.6252 7.67457 13.9997 7.67457C17.3742 7.67457 20.1097 10.5827 20.1097 14.17Z">
                                                                            </path>
                                                                            <path class="ui-98" d="M13.4798 8.69272C11.2119 13.1321 11.1942 16.1939 13.4432 20.6157">
                                                                            </path>
                                                                            <path class="ui-98" d="M14.5452 20.6156C16.7964 16.1864 16.7972 13.1247 14.5312 8.69261">
                                                                            </path>
                                                                            <path class="ui-98" d="M8.07129 14.6548H19.9182">
                                                                            </path>
                                                                            <path class="ui-98" d="M8.11426 23.9465H10.9508">
                                                                            </path>
                                                                            <path class="ui-98" d="M14.2383 23.9465H20.1105">
                                                                            </path>
                                                                        </svg>
                                                                    </div>
                                                                </td>
                                                                <td class="ui-49">
                                                                    <p class="ui-0">India
                                                                    </p>
                                                                </td>
                                                                <td class="ui-49"><a class="ui-45" href="{{ url('/screens/visa-35.html') }}">E-Visa</a>
                                                                </td>
                                                                <td class="ui-341">
                                                                    <div class="ui-0">
                                                                        <div class="ui-451">
                                                                            <div class="ui-0">
                                                                                <div class="ui-468">
                                                                                    <div class="ui-469">
                                                                                        <div class="ui-209">
                                                                                            <div class="ui-470">
                                                                                                <svg class="ui-193" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-98" d="m13.62 38.11 14.36-29.35c.62-1.18 2.08-1.64 3.26-1.02l2.44 1.28c1.18.62 1.63 2.08 1.01 3.26l-12.63 25.83">
                                                                                                    </path>
                                                                                                    <path class="ui-98" d="m10.53 44.41-2.27 4.65 6.72 3.53 3.89-7.95">
                                                                                                    </path>
                                                                                                    <path class="ui-98" d="m34.04 13.52-6.68-3.5">
                                                                                                    </path>
                                                                                                    <path class="ui-98" d="m14.97 52.59-6.35 3.95-.36-7.48">
                                                                                                    </path>
                                                                                                    <path class="ui-98" d="m29.1 23.7 2.33 1.02c.82.36 1.53.9 2.1 1.59l3.54 4.34c1.06 1.3 2.64 2.05 4.31 2.05h2.83">
                                                                                                    </path>
                                                                                                    <path class="ui-98" d="m27.36 38.11h-16.36c-1.74 0-3.15 1.41-3.15 3.15v.04c0 1.81 1.52 3.24 3.33 3.14 3.18-.16 7.58-.36 9.92.89 4.94 2.64 5.91 4.8 12.32 4.8h11.28">
                                                                                                    </path>
                                                                                                    <path class="ui-98" d="m21.58 21.82-2.91-.05c-2.32 0-4.43 1.38-5.35 3.51l-8.66 15.53c-1.11 2.27-.13 5.01 2.17 6.07l2.03.94">
                                                                                                    </path>
                                                                                                    <path class="ui-98" d="m56.32 51.74h-8.71c-1.92 0-3.47-1.55-3.47-3.47v-14.58c0-1.92 1.55-3.47 3.47-3.47h8.71c1.92 0 3.47 1.55 3.47 3.47v14.58c.01 1.91-1.55 3.47-3.47 3.47z">
                                                                                                    </path>
                                                                                                    <path class="ui-98" d="m44.21 40.98h7.76">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                            <p class="ui-0">Visa For Tourist (Adults)
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ui-471">
                                                                                        <div class="ui-472"><span class="ui-0" title="INR 1,500"><sup class="ui-473">INR</sup>1,500</span>
                                                                                            <p class="ui-0">31 Jan, 2027
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="ui-469">
                                                                                        <div class="ui-15"><time class="ui-64">10 Dec, 2026</time>
                                                                                        </div>
                                                                                        <div class="ui-15">
                                                                                            <div class="ui-0">
                                                                                                <svg class="ui-193" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                                    <path class="ui-98" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                                                                    </path>
                                                                                                </svg>
                                                                                            </div>
                                                                                            <p class="ui-138">Niharika
                                                                                            </p>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
