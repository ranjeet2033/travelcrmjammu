@extends('layouts.travelcrm')

@section('title', 'Incoming Payments')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    <div class="replica">
        <div class="ui-1435">
            <div class="ui-1436">
                <div class="ui-1437"><a class="ui-1438" href="#preview" role="button"><span class="ui-1439"></span></a>
                    <h3 class="ui-1440">Log Payment
                    </h3>
                </div>
                <div class="ui-1441">
                    <div class="ui-0">
                        <div class="ui-1442">
                            <div class="ui-1443">
                                <h4 class="ui-339">Please review the full payment details
                                </h4>
                            </div>
                            <div class="ui-507">
                                <div class="ui-0">
                                    <div class="ui-755">
                                        <div class="ui-0">
                                            <div class="ui-1444">Due Amount (INR)
                                            </div>
                                            <div class="ui-0">
                                                <div class="ui-55">
                                                    <div class="ui-187">86,190
                                                    </div>
                                                    <div class="ui-51">1,72,370
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1444">Due Date
                                            </div>
                                            <div class="ui-0">
                                                <div class="ui-55">
                                                    <div class="ui-187"><time class="ui-1445">19 Dec, 2026</time>
                                                    </div>
                                                    <div class="ui-51">in 4 hours
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="ui-0">
                                            <div class="ui-1444">Contact
                                            </div>
                                            <div class="ui-0">
                                                <div class="ui-0">
                                                    <div class="ui-0">
                                                        <div class="ui-0"><a class="ui-45" href="#preview">91399 • Mr. Akash Singh • LDK • A Tour &amp; Travel</a>
                                                            <div class="ui-51"><time class="ui-54">01 Jan</time><span class="ui-253">•</span><time class="ui-54">06 Jan</time>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><hr class="ui-777">
                                    <div class="ui-35">
                                        <table class="ui-36"><caption class="ui-1446">All instalments for this payment</caption>
                                            <thead class="ui-37">
                                                <tr class="ui-38">
                                                    <th class="ui-39"># ID
                                                    </th>
                                                    <th class="ui-40">Due
                                                    </th>
                                                    <th class="ui-90">
                                                        <div class="ui-1447">Amount (INR)
                                                        </div>
                                                    </th>
                                                    <th class="ui-41">Status
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody class="ui-42">
                                                <tr class="ui-38">
                                                    <td class="ui-43">
                                                        <div class="ui-0">135900 <span class="ui-1081">You are here</span>
                                                        </div>
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-0"><time class="ui-98">19 Dec, 2026</time><span class="ui-1448">(in 4 hours)</span>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-64">86,190
                                                        </div>
                                                    </td>
                                                    <td class="ui-63">
                                                        <div class="ui-0"><span class="ui-508">Due</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr class="ui-38">
                                                    <td class="ui-43">
                                                        <div class="ui-0">135901 
                                                        </div>
                                                    </td>
                                                    <td class="ui-49">
                                                        <div class="ui-0"><time class="ui-98">6 Jan, 2027</time><span class="ui-1448">(in 18 days)</span>
                                                        </div>
                                                    </td>
                                                    <td class="ui-99">
                                                        <div class="ui-64">86,180
                                                        </div>
                                                    </td>
                                                    <td class="ui-63">
                                                        <div class="ui-0"><span class="ui-508">Due</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tfoot class="ui-826">
                                                <tr class="ui-38">
                                                    <td class="ui-1449" colspan="2">Total (INR)
                                                    </td>
                                                    <td class="ui-99">1,72,370
                                                    </td>
                                                    <td class="ui-341">
                                                        <div class="ui-588"><span class="ui-1450" title="Paid Amount">+0</span><span class="ui-1451" title="Due Amount">1,72,370</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="ui-22">
                            <h4 class="ui-3">Payment Transaction details
                            </h4>
                            <section class="ui-0">
                                <div class="ui-22">
                                    <div class="ui-0">
                                        <div class="ui-484">
                                            <div class="ui-495">
                                                <div class="ui-131">
                                                    <div class="ui-528"><label class="ui-137">Debit Account</label>
                                                    </div>
                                                    <div class="ui-0">
                                                        <div class="ui-1"><input class="ui-1248" placeholder="Type to search..." type="search">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ui-495">
                                                <div class="ui-131">
                                                    <div class="ui-528"><label class="ui-137">Credit Account</label>
                                                    </div>
                                                    <div class="ui-0">
                                                        <div class="ui-1"><input class="ui-1248" placeholder="Type to search..." type="search">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><hr class="ui-777">
                                    <div class="ui-0">
                                        <div class="ui-484">
                                            <div class="ui-1452">
                                                <div class="ui-321">
                                                    <div class="ui-5">
                                                        <div class="ui-131">
                                                            <div class="ui-528"><label class="ui-137">Paid Amount (INR)</label>
                                                            </div><input class="ui-1453" type="number">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ui-495">
                                                <div class="ui-131">
                                                    <div class="ui-528"><label class="ui-137">Paid on</label>
                                                    </div>
                                                    <div class="ui-1"><input class="ui-1454" placeholder="MMMM D, YYYY h:mm A" type="text">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-528"><label class="ui-137">Reference Id</label>
                                            <div class="ui-51">(optional)
                                            </div>
                                        </div><input class="ui-1455" placeholder="Reference Id of the payment" type="text">
                                    </div>
                                    <div class="ui-131">
                                        <div class="ui-528"><label class="ui-137">Select Payment Proof</label>
                                            <div class="ui-51">(optional)
                                            </div>
                                        </div>
                                        <div class="ui-1051"><label class="ui-1052">
                                            <div class="ui-1053">Choose File
                                            </div><input class="ui-1054" type="text"></label>
                                            <div class="ui-1055">
                                                <p class="ui-165">No file selected
                                                </p>
                                            </div>
                                        </div>
                                        <div class="ui-51">
                                            <p class="ui-51">PDF must be 2MB or less and images must be 5MB or less
                                            </p>
                                        </div>
                                    </div><hr class="ui-777">
                                    <div class="ui-321"><a class="ui-569" href="#preview" role="button">Save</a><a class="ui-570" href="#preview" role="button">Cancel</a>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
