@extends('layouts.travelcrm')

@section('title', 'New Suppliers')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <main class="ui-0">
            <div class="ui-514">
                <div class="ui-515">
                    <nav class="ui-25">
                        <div class="ui-209"><a class="ui-516" href="{{ url('/screens/suppliers-transport.html') }}">
                            <svg class="ui-517" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path class="ui-98" d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round">
                                </path>
                            </svg></a>
                            <h1 class="ui-187">New Supplier
                            </h1>
                        </div>
                        <div class="ui-0">
                            <div class="ui-518"><a class="ui-138" href="{{ url('/screens/suppliers-transport.html') }}">Suppliers</a>
                                <div class="ui-138">
                                    <svg class="ui-96" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path class="ui-9" d="M19 9l-7 7-7-7">
                                        </path>
                                    </svg>
                                </div><a class="ui-138" href="#preview">New</a>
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
                                <div class="ui-0">
                                    <div class="ui-484">
                                        <div class="ui-526">
                                            <div class="ui-131">
                                                <h4 class="ui-3">
                                                    <svg class="ui-527" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-199" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                                        </path>
                                                        <path class="ui-199" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                                                        </path>
                                                    </svg> Supplied Services
                                                </h4>
                                                <p class="ui-138">Select the types of services supplied by this supplier.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="ui-495">
                                            <div class="ui-484">
                                                <div class="ui-1267">
                                                    <div class="ui-131">
                                                        <div class="ui-119">
                                                            <div class="ui-0"><input class="ui-910" type="checkbox">
                                                            </div>
                                                            <div class="ui-131">
                                                                <div class="ui-119"><label class="ui-137">Packages</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ui-1267">
                                                    <div class="ui-131">
                                                        <div class="ui-119">
                                                            <div class="ui-0"><input class="ui-910" type="checkbox">
                                                            </div>
                                                            <div class="ui-131">
                                                                <div class="ui-119"><label class="ui-137">Hotels</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ui-1267">
                                                    <div class="ui-131">
                                                        <div class="ui-119">
                                                            <div class="ui-0"><input class="ui-910" type="checkbox">
                                                            </div>
                                                            <div class="ui-131">
                                                                <div class="ui-119"><label class="ui-137">Visa</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ui-1267">
                                                    <div class="ui-131">
                                                        <div class="ui-119">
                                                            <div class="ui-0"><input class="ui-910" type="checkbox">
                                                            </div>
                                                            <div class="ui-131">
                                                                <div class="ui-119"><label class="ui-137">Cabs</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="ui-1267">
                                                    <div class="ui-131">
                                                        <div class="ui-119">
                                                            <div class="ui-0"><input class="ui-910" type="checkbox">
                                                            </div>
                                                            <div class="ui-131">
                                                                <div class="ui-119"><label class="ui-137">Travel Activities</label>
                                                                </div>
                                                            </div>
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
                                                <h4 class="ui-3">
                                                    <svg class="ui-527" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-199" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                                        </path>
                                                    </svg> Cab Supplier Type
                                                </h4>
                                                <p class="ui-138">Please select if this is a transporter company or a single driver.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="ui-495">
                                            <div class="ui-0">
                                                <div class="ui-484">
                                                    <div class="ui-485"><label class="ui-1270">
                                                        <div class="ui-1271">
                                                            <div class="ui-1272">
                                                                <div class="ui-137"><input class="ui-1273" type="radio">
                                                                </div>
                                                                <div class="ui-1271">
                                                                    <div class="ui-1272"><label class="ui-137">
                                                                        <div class="ui-1274">Transporter Company
                                                                        </div>
                                                                        <svg class="ui-1275" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path class="ui-477" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                                                            </path>
                                                                        </svg></label>
                                                                    </div>
                                                                    <div class="ui-51">Please select this if this a multi driver/cab transporter company.
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div></label>
                                                    </div>
                                                    <div class="ui-485"><label class="ui-1276">
                                                        <div class="ui-1271">
                                                            <div class="ui-1272">
                                                                <div class="ui-137"><input class="ui-1273" type="radio">
                                                                </div>
                                                                <div class="ui-1271">
                                                                    <div class="ui-1272"><label class="ui-137">
                                                                        <div class="ui-1274">Single Driver
                                                                        </div>
                                                                        <svg class="ui-1275" viewBox="0 0 24 24" fill="currentColor">
                                                                            <path class="ui-477" d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm0 2a8 8 0 0 1 7.38 4.92 29.93 29.93 0 0 0-14.78.02A8 8 0 0 1 12 4Zm-8 8.67 1.11-.13A4.38 4.38 0 0 1 10 16.89v2.85a8 8 0 0 1-6-7.07Zm10 7.07v-2.85a4.38 4.38 0 0 1 4.86-4.35l1.11.13A8 8 0 0 1 14 19.74Z">
                                                                            </path>
                                                                        </svg></label>
                                                                    </div>
                                                                    <div class="ui-51">Please select this if the driver is the only person in this company.
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div></label>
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
                                                <h4 class="ui-3">
                                                    <svg class="ui-527" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-199" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                                        </path>
                                                    </svg> Company Details
                                                </h4>
                                                <p class="ui-138">Please provide the company/agent details e.g. name.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="ui-495">
                                            <div class="ui-22">
                                                <div class="ui-131">
                                                    <div class="ui-528"><label class="ui-137">Name</label>
                                                    </div><input class="ui-529" placeholder="Sample Transportations" type="text">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div><hr class="ui-532">
                                <div class="ui-0">
                                    <div class="ui-484">
                                        <div class="ui-526">
                                            <div class="ui-131">
                                                <h4 class="ui-3">
                                                    <svg class="ui-527" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                        <path class="ui-199" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zm-4 7a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                        </path>
                                                    </svg> Contact Details
                                                </h4>
                                                <p class="ui-138">Please provide a contact's details for the service provide. You can add more contact later.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="ui-495">
                                            <div class="ui-22">
                                                <div class="ui-131">
                                                    <div class="ui-528"><label class="ui-137">Contact Name</label>
                                                    </div><input class="ui-529" placeholder="Sample Name" type="text">
                                                </div>
                                                <div class="ui-0">
                                                    <div class="ui-484">
                                                        <div class="ui-495">
                                                            <div class="ui-131">
                                                                <div class="ui-528"><label class="ui-137">Contact Phone Number(s)</label>
                                                                </div>
                                                                <ul class="ui-549">
                                                                    <li class="ui-549">
                                                                        <div class="ui-550">
                                                                            <select class="ui-551">
                                                                                <option class="ui-552" title="+1 - Virgin Islands, U.S.">1-VI
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Virgin Islands, British">1-VG
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Saint Vincent and the Grenadines">1-VC
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - United States">1-US
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Trinidad and Tobago">1-TT
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Turks and Caicos Islands">1-TC
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Sint Maarten">1-SX
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Puerto Rico">1-PR
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Montserrat">1-MS
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Northern Mariana Islands">1-MP
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Saint Lucia">1-LC
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Cayman Islands">1-KY
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Saint Kitts and Nevis">1-KN
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Jamaica">1-JM
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Guam">1-GU
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Grenada">1-GD
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Dominican Republic">1-DO
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Dominica">1-DM
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Canada">1-CA
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Bahamas">1-BS
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Bermuda">1-BM
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Barbados">1-BB
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - American Samoa">1-AS
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Anguilla">1-AI
                                                                                </option>
                                                                                <option class="ui-552" title="+1 - Antigua and Barbuda">1-AG
                                                                                </option>
                                                                                <option class="ui-552" title="+20 - Egypt">20-EG
                                                                                </option>
                                                                                <option class="ui-552" title="+211 - South Sudan">211-SS
                                                                                </option>
                                                                                <option class="ui-552" title="+212 - Morocco">212-MA
                                                                                </option>
                                                                                <option class="ui-552" title="+212 - Western Sahara">212-EH
                                                                                </option>
                                                                                <option class="ui-552" title="+213 - Algeria">213-DZ
                                                                                </option>
                                                                                <option class="ui-552" title="+216 - Tunisia">216-TN
                                                                                </option>
                                                                                <option class="ui-552" title="+218 - Libya">218-LY
                                                                                </option>
                                                                                <option class="ui-552" title="+220 - Gambia">220-GM
                                                                                </option>
                                                                                <option class="ui-552" title="+221 - Senegal">221-SN
                                                                                </option>
                                                                                <option class="ui-552" title="+222 - Mauritania">222-MR
                                                                                </option>
                                                                                <option class="ui-552" title="+223 - Mali">223-ML
                                                                                </option>
                                                                                <option class="ui-552" title="+224 - Guinea">224-GN
                                                                                </option>
                                                                                <option class="ui-552" title="+225 - Cote d'Ivoire">225-CI
                                                                                </option>
                                                                                <option class="ui-552" title="+226 - Burkina Faso">226-BF
                                                                                </option>
                                                                                <option class="ui-552" title="+227 - Niger">227-NE
                                                                                </option>
                                                                                <option class="ui-552" title="+228 - Togo">228-TG
                                                                                </option>
                                                                                <option class="ui-552" title="+229 - Benin">229-BJ
                                                                                </option>
                                                                                <option class="ui-552" title="+230 - Mauritius">230-MU
                                                                                </option>
                                                                                <option class="ui-552" title="+231 - Liberia">231-LR
                                                                                </option>
                                                                                <option class="ui-552" title="+232 - Sierra Leone">232-SL
                                                                                </option>
                                                                                <option class="ui-552" title="+233 - Ghana">233-GH
                                                                                </option>
                                                                                <option class="ui-552" title="+234 - Nigeria">234-NG
                                                                                </option>
                                                                                <option class="ui-552" title="+235 - Chad">235-TD
                                                                                </option>
                                                                                <option class="ui-552" title="+236 - Central African Republic">236-CF
                                                                                </option>
                                                                                <option class="ui-552" title="+237 - Cameroon">237-CM
                                                                                </option>
                                                                                <option class="ui-552" title="+238 - Cape Verde">238-CV
                                                                                </option>
                                                                                <option class="ui-552" title="+239 - Sao Tome and Principe">239-ST
                                                                                </option>
                                                                                <option class="ui-552" title="+240 - Equatorial Guinea">240-GQ
                                                                                </option>
                                                                                <option class="ui-552" title="+241 - Gabon">241-GA
                                                                                </option>
                                                                                <option class="ui-552" title="+242 - Congo">242-CG
                                                                                </option>
                                                                                <option class="ui-552" title="+243 - Congo, Democratic Republic of the">243-CD
                                                                                </option>
                                                                                <option class="ui-552" title="+244 - Angola">244-AO
                                                                                </option>
                                                                                <option class="ui-552" title="+245 - Guinea-Bissau">245-GW
                                                                                </option>
                                                                                <option class="ui-552" title="+246 - British Indian Ocean Territory">246-IO
                                                                                </option>
                                                                                <option class="ui-552" title="+247 - Ascension Island">247-AC
                                                                                </option>
                                                                                <option class="ui-552" title="+248 - Seychelles">248-SC
                                                                                </option>
                                                                                <option class="ui-552" title="+249 - Sudan">249-SD
                                                                                </option>
                                                                                <option class="ui-552" title="+250 - Rwanda">250-RW
                                                                                </option>
                                                                                <option class="ui-552" title="+251 - Ethiopia">251-ET
                                                                                </option>
                                                                                <option class="ui-552" title="+252 - Somalia">252-SO
                                                                                </option>
                                                                                <option class="ui-552" title="+253 - Djibouti">253-DJ
                                                                                </option>
                                                                                <option class="ui-552" title="+254 - Kenya">254-KE
                                                                                </option>
                                                                                <option class="ui-552" title="+255 - Tanzania">255-TZ
                                                                                </option>
                                                                                <option class="ui-552" title="+256 - Uganda">256-UG
                                                                                </option>
                                                                                <option class="ui-552" title="+257 - Burundi">257-BI
                                                                                </option>
                                                                                <option class="ui-552" title="+258 - Mozambique">258-MZ
                                                                                </option>
                                                                                <option class="ui-552" title="+260 - Zambia">260-ZM
                                                                                </option>
                                                                                <option class="ui-552" title="+261 - Madagascar">261-MG
                                                                                </option>
                                                                                <option class="ui-552" title="+262 - Mayotte">262-YT
                                                                                </option>
                                                                                <option class="ui-552" title="+262 - Reunion">262-RE
                                                                                </option>
                                                                                <option class="ui-552" title="+263 - Zimbabwe">263-ZW
                                                                                </option>
                                                                                <option class="ui-552" title="+264 - Namibia">264-NA
                                                                                </option>
                                                                                <option class="ui-552" title="+265 - Malawi">265-MW
                                                                                </option>
                                                                                <option class="ui-552" title="+266 - Lesotho">266-LS
                                                                                </option>
                                                                                <option class="ui-552" title="+267 - Botswana">267-BW
                                                                                </option>
                                                                                <option class="ui-552" title="+268 - Swaziland">268-SZ
                                                                                </option>
                                                                                <option class="ui-552" title="+269 - Comoros">269-KM
                                                                                </option>
                                                                                <option class="ui-552" title="+27 - South Africa">27-ZA
                                                                                </option>
                                                                                <option class="ui-552" title="+290 - Tristan da Cunha">290-TA
                                                                                </option>
                                                                                <option class="ui-552" title="+290 - Saint Helena">290-SH
                                                                                </option>
                                                                                <option class="ui-552" title="+291 - Eritrea">291-ER
                                                                                </option>
                                                                                <option class="ui-552" title="+297 - Aruba">297-AW
                                                                                </option>
                                                                                <option class="ui-552" title="+298 - Faroe Islands">298-FO
                                                                                </option>
                                                                                <option class="ui-552" title="+299 - Greenland">299-GL
                                                                                </option>
                                                                                <option class="ui-552" title="+30 - Greece">30-GR
                                                                                </option>
                                                                                <option class="ui-552" title="+31 - Netherlands">31-NL
                                                                                </option>
                                                                                <option class="ui-552" title="+32 - Belgium">32-BE
                                                                                </option>
                                                                                <option class="ui-552" title="+33 - France">33-FR
                                                                                </option>
                                                                                <option class="ui-552" title="+34 - Spain">34-ES
                                                                                </option>
                                                                                <option class="ui-552" title="+350 - Gibraltar">350-GI
                                                                                </option>
                                                                                <option class="ui-552" title="+351 - Portugal">351-PT
                                                                                </option>
                                                                                <option class="ui-552" title="+352 - Luxembourg">352-LU
                                                                                </option>
                                                                                <option class="ui-552" title="+353 - Ireland">353-IE
                                                                                </option>
                                                                                <option class="ui-552" title="+354 - Iceland">354-IS
                                                                                </option>
                                                                                <option class="ui-552" title="+355 - Albania">355-AL
                                                                                </option>
                                                                                <option class="ui-552" title="+356 - Malta">356-MT
                                                                                </option>
                                                                                <option class="ui-552" title="+357 - Cyprus">357-CY
                                                                                </option>
                                                                                <option class="ui-552" title="+358 - Finland">358-FI
                                                                                </option>
                                                                                <option class="ui-552" title="+358 - Åland Islands">358-AX
                                                                                </option>
                                                                                <option class="ui-552" title="+359 - Bulgaria">359-BG
                                                                                </option>
                                                                                <option class="ui-552" title="+36 - Hungary">36-HU
                                                                                </option>
                                                                                <option class="ui-552" title="+370 - Lithuania">370-LT
                                                                                </option>
                                                                                <option class="ui-552" title="+371 - Latvia">371-LV
                                                                                </option>
                                                                                <option class="ui-552" title="+372 - Estonia">372-EE
                                                                                </option>
                                                                                <option class="ui-552" title="+373 - Moldova">373-MD
                                                                                </option>
                                                                                <option class="ui-552" title="+374 - Armenia">374-AM
                                                                                </option>
                                                                                <option class="ui-552" title="+375 - Belarus">375-BY
                                                                                </option>
                                                                                <option class="ui-552" title="+376 - Andorra">376-AD
                                                                                </option>
                                                                                <option class="ui-552" title="+377 - Monaco">377-MC
                                                                                </option>
                                                                                <option class="ui-552" title="+378 - San Marino">378-SM
                                                                                </option>
                                                                                <option class="ui-552" title="+380 - Ukraine">380-UA
                                                                                </option>
                                                                                <option class="ui-552" title="+381 - Serbia">381-RS
                                                                                </option>
                                                                                <option class="ui-552" title="+382 - Montenegro">382-ME
                                                                                </option>
                                                                                <option class="ui-552" title="+383 - Kosovo">383-XK
                                                                                </option>
                                                                                <option class="ui-552" title="+385 - Croatia">385-HR
                                                                                </option>
                                                                                <option class="ui-552" title="+386 - Slovenia">386-SI
                                                                                </option>
                                                                                <option class="ui-552" title="+387 - Bosnia and Herzegovina">387-BA
                                                                                </option>
                                                                                <option class="ui-552" title="+389 - North Macedonia">389-MK
                                                                                </option>
                                                                                <option class="ui-552" title="+39 - Holy See (Vatican City State)">39-VA
                                                                                </option>
                                                                                <option class="ui-552" title="+39 - Italy">39-IT
                                                                                </option>
                                                                                <option class="ui-552" title="+40 - Romania">40-RO
                                                                                </option>
                                                                                <option class="ui-552" title="+41 - Switzerland">41-CH
                                                                                </option>
                                                                                <option class="ui-552" title="+420 - Czech Republic">420-CZ
                                                                                </option>
                                                                                <option class="ui-552" title="+421 - Slovakia">421-SK
                                                                                </option>
                                                                                <option class="ui-552" title="+423 - Liechtenstein">423-LI
                                                                                </option>
                                                                                <option class="ui-552" title="+43 - Austria">43-AT
                                                                                </option>
                                                                                <option class="ui-552" title="+44 - Jersey">44-JE
                                                                                </option>
                                                                                <option class="ui-552" title="+44 - Isle of Man">44-IM
                                                                                </option>
                                                                                <option class="ui-552" title="+44 - Guernsey">44-GG
                                                                                </option>
                                                                                <option class="ui-552" title="+44 - United Kingdom">44-GB
                                                                                </option>
                                                                                <option class="ui-552" title="+45 - Denmark">45-DK
                                                                                </option>
                                                                                <option class="ui-552" title="+46 - Sweden">46-SE
                                                                                </option>
                                                                                <option class="ui-552" title="+47 - Svalbard and Jan Mayen">47-SJ
                                                                                </option>
                                                                                <option class="ui-552" title="+47 - Norway">47-NO
                                                                                </option>
                                                                                <option class="ui-552" title="+48 - Poland">48-PL
                                                                                </option>
                                                                                <option class="ui-552" title="+49 - Germany">49-DE
                                                                                </option>
                                                                                <option class="ui-552" title="+500 - Falkland Islands">500-FK
                                                                                </option>
                                                                                <option class="ui-552" title="+501 - Belize">501-BZ
                                                                                </option>
                                                                                <option class="ui-552" title="+502 - Guatemala">502-GT
                                                                                </option>
                                                                                <option class="ui-552" title="+503 - El Salvador">503-SV
                                                                                </option>
                                                                                <option class="ui-552" title="+504 - Honduras">504-HN
                                                                                </option>
                                                                                <option class="ui-552" title="+505 - Nicaragua">505-NI
                                                                                </option>
                                                                                <option class="ui-552" title="+506 - Costa Rica">506-CR
                                                                                </option>
                                                                                <option class="ui-552" title="+507 - Panama">507-PA
                                                                                </option>
                                                                                <option class="ui-552" title="+508 - Saint Pierre and Miquelon">508-PM
                                                                                </option>
                                                                                <option class="ui-552" title="+509 - Haiti">509-HT
                                                                                </option>
                                                                                <option class="ui-552" title="+51 - Peru">51-PE
                                                                                </option>
                                                                                <option class="ui-552" title="+52 - Mexico">52-MX
                                                                                </option>
                                                                                <option class="ui-552" title="+53 - Cuba">53-CU
                                                                                </option>
                                                                                <option class="ui-552" title="+54 - Argentina">54-AR
                                                                                </option>
                                                                                <option class="ui-552" title="+55 - Brazil">55-BR
                                                                                </option>
                                                                                <option class="ui-552" title="+56 - Chile">56-CL
                                                                                </option>
                                                                                <option class="ui-552" title="+57 - Colombia">57-CO
                                                                                </option>
                                                                                <option class="ui-552" title="+58 - Venezuela">58-VE
                                                                                </option>
                                                                                <option class="ui-552" title="+590 - Saint Martin (French Part)">590-MF
                                                                                </option>
                                                                                <option class="ui-552" title="+590 - Guadeloupe">590-GP
                                                                                </option>
                                                                                <option class="ui-552" title="+590 - Saint Barthélemy">590-BL
                                                                                </option>
                                                                                <option class="ui-552" title="+591 - Bolivia">591-BO
                                                                                </option>
                                                                                <option class="ui-552" title="+592 - Guyana">592-GY
                                                                                </option>
                                                                                <option class="ui-552" title="+593 - Ecuador">593-EC
                                                                                </option>
                                                                                <option class="ui-552" title="+594 - French Guiana">594-GF
                                                                                </option>
                                                                                <option class="ui-552" title="+595 - Paraguay">595-PY
                                                                                </option>
                                                                                <option class="ui-552" title="+596 - Martinique">596-MQ
                                                                                </option>
                                                                                <option class="ui-552" title="+597 - Suriname">597-SR
                                                                                </option>
                                                                                <option class="ui-552" title="+598 - Uruguay">598-UY
                                                                                </option>
                                                                                <option class="ui-552" title="+599 - Curaçao">599-CW
                                                                                </option>
                                                                                <option class="ui-552" title="+599 - Bonaire, Sint Eustatius and Saba">599-BQ
                                                                                </option>
                                                                                <option class="ui-552" title="+60 - Malaysia">60-MY
                                                                                </option>
                                                                                <option class="ui-552" title="+61 - Christmas Island">61-CX
                                                                                </option>
                                                                                <option class="ui-552" title="+61 - Cocos (Keeling) Islands">61-CC
                                                                                </option>
                                                                                <option class="ui-552" title="+61 - Australia">61-AU
                                                                                </option>
                                                                                <option class="ui-552" title="+62 - Indonesia">62-ID
                                                                                </option>
                                                                                <option class="ui-552" title="+63 - Philippines">63-PH
                                                                                </option>
                                                                                <option class="ui-552" title="+64 - New Zealand">64-NZ
                                                                                </option>
                                                                                <option class="ui-552" title="+65 - Singapore">65-SG
                                                                                </option>
                                                                                <option class="ui-552" title="+66 - Thailand">66-TH
                                                                                </option>
                                                                                <option class="ui-552" title="+670 - Timor-Leste">670-TL
                                                                                </option>
                                                                                <option class="ui-552" title="+672 - Norfolk Island">672-NF
                                                                                </option>
                                                                                <option class="ui-552" title="+673 - Brunei Darussalam">673-BN
                                                                                </option>
                                                                                <option class="ui-552" title="+674 - Nauru">674-NR
                                                                                </option>
                                                                                <option class="ui-552" title="+675 - Papua New Guinea">675-PG
                                                                                </option>
                                                                                <option class="ui-552" title="+676 - Tonga">676-TO
                                                                                </option>
                                                                                <option class="ui-552" title="+677 - Solomon Islands">677-SB
                                                                                </option>
                                                                                <option class="ui-552" title="+678 - Vanuatu">678-VU
                                                                                </option>
                                                                                <option class="ui-552" title="+679 - Fiji">679-FJ
                                                                                </option>
                                                                                <option class="ui-552" title="+680 - Palau">680-PW
                                                                                </option>
                                                                                <option class="ui-552" title="+681 - Wallis and Futuna">681-WF
                                                                                </option>
                                                                                <option class="ui-552" title="+682 - Cook Islands">682-CK
                                                                                </option>
                                                                                <option class="ui-552" title="+683 - Niue">683-NU
                                                                                </option>
                                                                                <option class="ui-552" title="+685 - Samoa">685-WS
                                                                                </option>
                                                                                <option class="ui-552" title="+686 - Kiribati">686-KI
                                                                                </option>
                                                                                <option class="ui-552" title="+687 - New Caledonia">687-NC
                                                                                </option>
                                                                                <option class="ui-552" title="+688 - Tuvalu">688-TV
                                                                                </option>
                                                                                <option class="ui-552" title="+689 - French Polynesia">689-PF
                                                                                </option>
                                                                                <option class="ui-552" title="+690 - Tokelau">690-TK
                                                                                </option>
                                                                                <option class="ui-552" title="+691 - Federated States of Micronesia">691-FM
                                                                                </option>
                                                                                <option class="ui-552" title="+692 - Marshall Islands">692-MH
                                                                                </option>
                                                                                <option class="ui-552" title="+7 - Russia">7-RU
                                                                                </option>
                                                                                <option class="ui-552" title="+7 - Kazakhstan">7-KZ
                                                                                </option>
                                                                                <option class="ui-552" title="+81 - Japan">81-JP
                                                                                </option>
                                                                                <option class="ui-552" title="+82 - South Korea">82-KR
                                                                                </option>
                                                                                <option class="ui-552" title="+84 - Vietnam">84-VN
                                                                                </option>
                                                                                <option class="ui-552" title="+850 - North Korea">850-KP
                                                                                </option>
                                                                                <option class="ui-552" title="+852 - Hong Kong">852-HK
                                                                                </option>
                                                                                <option class="ui-552" title="+853 - Macao">853-MO
                                                                                </option>
                                                                                <option class="ui-552" title="+855 - Cambodia">855-KH
                                                                                </option>
                                                                                <option class="ui-552" title="+856 - Laos">856-LA
                                                                                </option>
                                                                                <option class="ui-552" title="+86 - China">86-CN
                                                                                </option>
                                                                                <option class="ui-552" title="+880 - Bangladesh">880-BD
                                                                                </option>
                                                                                <option class="ui-552" title="+886 - Taiwan">886-TW
                                                                                </option>
                                                                                <option class="ui-552" title="+90 - Turkey">90-TR
                                                                                </option>
                                                                                <option class="ui-552" title="+91 - India">91-IN
                                                                                </option>
                                                                                <option class="ui-552" title="+92 - Pakistan">92-PK
                                                                                </option>
                                                                                <option class="ui-552" title="+93 - Afghanistan">93-AF
                                                                                </option>
                                                                                <option class="ui-552" title="+94 - Sri Lanka">94-LK
                                                                                </option>
                                                                                <option class="ui-552" title="+95 - Myanmar">95-MM
                                                                                </option>
                                                                                <option class="ui-552" title="+960 - Maldives">960-MV
                                                                                </option>
                                                                                <option class="ui-552" title="+961 - Lebanon">961-LB
                                                                                </option>
                                                                                <option class="ui-552" title="+962 - Jordan">962-JO
                                                                                </option>
                                                                                <option class="ui-552" title="+963 - Syria">963-SY
                                                                                </option>
                                                                                <option class="ui-552" title="+964 - Iraq">964-IQ
                                                                                </option>
                                                                                <option class="ui-552" title="+965 - Kuwait">965-KW
                                                                                </option>
                                                                                <option class="ui-552" title="+966 - Saudi Arabia">966-SA
                                                                                </option>
                                                                                <option class="ui-552" title="+967 - Yemen">967-YE
                                                                                </option>
                                                                                <option class="ui-552" title="+968 - Oman">968-OM
                                                                                </option>
                                                                                <option class="ui-552" title="+970 - Palestine">970-PS
                                                                                </option>
                                                                                <option class="ui-552" title="+971 - United Arab Emirates">971-AE
                                                                                </option>
                                                                                <option class="ui-552" title="+972 - Israel">972-IL
                                                                                </option>
                                                                                <option class="ui-552" title="+973 - Bahrain">973-BH
                                                                                </option>
                                                                                <option class="ui-552" title="+974 - Qatar">974-QA
                                                                                </option>
                                                                                <option class="ui-552" title="+975 - Bhutan">975-BT
                                                                                </option>
                                                                                <option class="ui-552" title="+976 - Mongolia">976-MN
                                                                                </option>
                                                                                <option class="ui-552" title="+977 - Nepal">977-NP
                                                                                </option>
                                                                                <option class="ui-552" title="+98 - Iran">98-IR
                                                                                </option>
                                                                                <option class="ui-552" title="+992 - Tajikistan">992-TJ
                                                                                </option>
                                                                                <option class="ui-552" title="+993 - Turkmenistan">993-TM
                                                                                </option>
                                                                                <option class="ui-552" title="+994 - Azerbaijan">994-AZ
                                                                                </option>
                                                                                <option class="ui-552" title="+995 - Georgia">995-GE
                                                                                </option>
                                                                                <option class="ui-552" title="+996 - Kyrgyzstan">996-KG
                                                                                </option>
                                                                                <option class="ui-552" title="+998 - Uzbekistan">998-UZ
                                                                                </option>
                                                                            </select><input class="ui-553" placeholder="e.g. 9779212232" type="text"><a class="ui-554" title="Add More" href="#preview" role="button">
                                                                            <svg class="ui-116" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                                                <path class="ui-117" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                                                </path>
                                                                            </svg></a>
                                                                        </div>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <div class="ui-495">
                                                            <div class="ui-131">
                                                                <div class="ui-528"><label class="ui-137">Contact Email</label>
                                                                    <div class="ui-51">(optional)
                                                                    </div>
                                                                </div><input class="ui-530" placeholder="domain@example.com" type="email">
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
                                            <div class="ui-131">
                                                <h4 class="ui-3">
                                                    <svg class="ui-527" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                                        <path class="ui-199" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" stroke-linecap="round" stroke-linejoin="round">
                                                        </path>
                                                    </svg> Supplier Payment Preferences
                                                </h4>
                                                <p class="ui-138">Please provide the supplier payment preferences details.
                                                </p>
                                            </div>
                                        </div>
                                        <div class="ui-495">
                                            <div class="ui-0">
                                                <div class="ui-484">
                                                    <div class="ui-1268">
                                                        <div class="ui-131">
                                                            <div class="ui-528"><label class="ui-137">Cab Payment Preferences</label>
                                                            </div>
                                                            <div class="ui-0">
                                                                <div class="ui-1"><input class="ui-1269" placeholder="Type to search..." type="search">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div><hr class="ui-532">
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
