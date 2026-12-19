@extends('layouts.travelcrm')

@section('title', 'Travel CRM कार्यप्रवाह')

@section('content')
    <article class="ref-guide" lang="hi">
        <h1>Sembark Travel CRM — कार्यप्रवाह
        </h1>
        <p>यह गाइड दिए गए डैशबोर्ड स्क्रीनशॉट और अधिकृत डेमो में देखे गए पेजों पर आधारित है। डैशबोर्ड के Today आँकड़े मूल छवि के हैं। Week, Month और अंदरूनी रजिस्टर निरीक्षण के समय के डेमो डेटा से बने हैं।
        </p>
        <h2>पूछताछ से यात्रा तक
        </h2>
        <div class="diagram"><b>Trip Plan Request</b> → <b>New Query</b> → <b>Quote</b> → <b>Converted</b> → <b>Bookings</b> → <b>On Trip</b> → <b>Past Trips</b>
        </div>
        <p>बिक्री टीम अनुरोध को यात्रा से जोड़ती है। यात्रा फ़ाइल में कोट तैयार होता है। स्वीकृत कोट के आधार पर ऑपरेशन्स टीम होटल और सेवाओं की बुकिंग देखती है। फ़ॉलो-अप ट्रे आज देय कार्यों की संख्या दिखाती है।
        </p>
        <h2>ट्रिप फ़ाइल से संबंधित रिकॉर्ड
        </h2>
        <div class="diagram"><b>Basic Details</b> → <b>All Quotes</b> → <b>Services Bookings</b> → <b>Accounting</b>
        </div>
        <p>डैशबोर्ड की पहली लाइव यात्रा 90252 खोलें। Basic Details में यात्री और यात्रा का सार है। All Quotes से कोट और यात्रा कार्यक्रम देखें। Services Bookings में होटल या अन्य सेवाओं की स्थिति मिलती है। Accounting से ग्राहक और सप्लायर के खाते खुलते हैं। Docs, Emails और Activities यात्रा से जुड़ा रिकॉर्ड रखते हैं।
        </p>
        <h2>भुगतान कैसे पढ़ें
        </h2>
        <div class="diagram"><b>ग्राहक की किस्त</b> → <b>Incoming Payments</b> → <b>वसूली एवं सत्यापन</b>
        </div>
        <div class="diagram"><b>सप्लायर की बुकिंग</b> → <b>Outgoing Payments</b> → <b>भुगतान एवं सत्यापन</b>
        </div>
        <p>यात्रा 90252 में ₹1,47,460 की कुल बिक्री पर ₹73,730 बकाया दिखता है। Due Incoming और Due Outgoing तारीख-आधारित योग हैं। लाइव यात्राओं की सूची में दिखाई देने वाला शेष पूरी यात्रा का है।
        </p>
        <div class="sheet">
        </div>
        <h2>मुख्य मेनू के सभी 28 विकल्प
        </h2>
        <section>
            <h3 class="h5 mt-3">Trips
            </h3>
            <p>Trip Plan Requests में अनुरोध देखें। Add New Query में स्रोत, संपर्क, गंतव्य, तारीख और यात्रियों की जानकारी भरें। Trips में New Query से In Progress, On Hold या Converted फ़िल्टर खोलें। On Trip और Past Trips से यात्रा के दौरान और बाद का काम देखें।
            </p>
            <p><a class="" href="{{ url('/screens/trips.html') }}">Trips</a> · <a class="" href="{{ url('/screens/trip-sales-reports.html') }}">Sales Reports</a> · <a class="" href="{{ url('/screens/trip-plan-requests.html') }}">Trip Plan Requests</a> · <a class="" href="{{ url('/screens/mail-messages.html') }}">Mail Messages</a>
            </p>
        </section>
        <section>
            <h3 class="h5 mt-3">Bookings
            </h3>
            <p>Hotel Bookings में होटल, रातें, बुकिंग स्थिति और वाउचर की प्रगति दिखती है। Check-In/Outs में तारीख के हिसाब से आगमन और प्रस्थान देखें। Operational Bookings में दिनवार सेवाएँ हैं। Quote Bookings Diff कोट और बुकिंग का अंतर दिखाता है। Visa Bookings में दस्तावेज़ और अपॉइंटमेंट की प्रगति देखें।
            </p>
            <p><a class="" href="{{ url('/screens/hotel-bookings.html') }}">Hotel Bookings</a> · <a class="" href="{{ url('/screens/hotel-check-in-outs.html') }}">Hotel Check-In/Outs</a> · <a class="" href="{{ url('/screens/operational-bookings-calendar.html') }}">Operational Bookings</a> · <a class="" href="{{ url('/screens/trip-quote-bookings-diff.html') }}">Quote Bookings Diff</a> · <a class="" href="{{ url('/screens/visa-bookings.html') }}">Visa Bookings</a>
            </p>
        </section>
        <section>
            <h3 class="h5 mt-3">Accounting
            </h3>
            <p>Incoming Payments ग्राहक से वसूली दिखाता है और Outgoing Payments सप्लायर को देय राशि। Upcoming, Past 7 Days, Unverified, Paid और Overdue में रिकॉर्ड अलग होते हैं। Accounts में खाते, Transactions में लेन-देन और Credit Consumption में उपयोग देखें।
            </p>
            <p><a class="" href="{{ url('/screens/payments-incoming.html') }}">Incoming Payments</a> · <a class="" href="{{ url('/screens/payments-outgoing.html') }}">Outgoing Payments</a> · <a class="" href="{{ url('/screens/trip-check-in-out-reports.html') }}">Trip Check In/Out Report</a> · <a class="" href="{{ url('/screens/accounting-accounts.html') }}">Accounts</a> · <a class="" href="{{ url('/screens/accounting-transactions.html') }}">Transactions</a> · <a class="" href="{{ url('/screens/credit-consumption.html') }}">Credit Consumption</a>
            </p>
        </section>
        <section>
            <h3 class="h5 mt-3">Services
            </h3>
            <p>Hotels, Transport और Travel Activities में सेवा का मास्टर रिकॉर्ड है। हर श्रेणी का अलग Prices पेज समयावधि और लागू दर बताता है। Visa में देश, वीज़ा प्रकार, दर और वैधता दिखती है। Data Drive में गंतव्य और सेवा संबंधी सामग्री मिलती है।
            </p>
            <p><a class="" href="{{ url('/screens/hotels.html') }}">Hotels</a> · <a class="" href="{{ url('/screens/hotel-prices.html') }}">Hotel Prices</a> · <a class="" href="{{ url('/screens/transport-services.html') }}">Transport</a> · <a class="" href="{{ url('/screens/transport-service-prices.html') }}">Transport Prices</a> · <a class="" href="{{ url('/screens/travel-activities.html') }}">Travel Activities</a> · <a class="" href="{{ url('/screens/travel-activity-prices.html') }}">Travel Activity Prices</a> · <a class="" href="{{ url('/screens/data-drive.html') }}">Data Drive</a> · <a class="" href="{{ url('/screens/visa.html') }}">Visa</a>
            </p>
        </section>
        <section>
            <h3 class="h5 mt-3">Suppliers
            </h3>
            <p>पैकेज, वाहन, गतिविधि, होटल और वीज़ा सप्लायरों की अलग सूचियाँ हैं। Add Supplier में दी जाने वाली सेवा चुनकर पार्टनर का विवरण दर्ज किया जाता है।
            </p>
            <p><a class="" href="{{ url('/screens/suppliers-tour-package.html') }}">Package Suppliers</a> · <a class="" href="{{ url('/screens/suppliers-transport.html') }}">Transport Suppliers</a> · <a class="" href="{{ url('/screens/suppliers-activity.html') }}">Activity Suppliers</a> · <a class="" href="{{ url('/screens/suppliers-hotel.html') }}">Hotel Suppliers</a> · <a class="" href="{{ url('/screens/suppliers-visa.html') }}">Visa Suppliers</a>
            </p>
        </section>
        <div class="sheet">
        </div>
        <h2>डैशबोर्ड से शुरुआत
        </h2>
        <table class="table">
            <thead>
                <tr>
                    <th>संकेत
                    </th>
                    <th>उपयोग
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>Trip Sales Stats
                    </th>
                    <td>Today / Week / Month बदलकर Revenue, Leads, Quotes और Conversion पढ़ें। तीर से Sales Report खोलें।
                    </td>
                </tr>
                <tr>
                    <th>Pending Follow-ups
                    </th>
                    <td>आज, बीते कल और अगले सात दिनों की कतार। ऊपर ट्रे भी उसी कार्य सूची का रास्ता है।
                    </td>
                </tr>
                <tr>
                    <th>Trip Starting and Endings
                    </th>
                    <td>आज शुरू, आज समाप्त और आगामी यात्राओं की संख्या। संबंधित यात्रा सूची पर जाएँ।
                    </td>
                </tr>
                <tr>
                    <th>Trips with Due Payments
                    </th>
                    <td>Live, Ended Yesterday और Starts in 7 Days चुनें। ID यात्रा खोलती है और शेष राशि से भुगतान का विवरण मिलता है।
                    </td>
                </tr>
                <tr>
                    <th>Organization
                    </th>
                    <td>Profile मेनू से Repository, Users और Settings खोलें। Repository में गंतव्य, स्रोत, टेम्पलेट, भुगतान शर्तें, करार, कैब प्रकार, टैग और दस्तावेज़ प्रकार हैं। Settings में संगठन, इंटीग्रेशन, ऑटोमेशन, मुद्रा, कर और मार्कअप हैं।
                    </td>
                </tr>
            </tbody>
        </table>
        <h2>स्थानीय UI की सीमा
        </h2>
        <p>मेनू, उपलब्ध सूची दृश्य, यात्रा टैब और फ़ॉर्म HTML और CSS में चलते हैं। रजिस्टर नमूने हैं। रिकॉर्ड सहेजना, असली भुगतान पोस्ट करना, संदेश भेजना, सर्वर-साइड खोज, निर्यात और खाते की अनुमतियाँ लाइव CRM पर निर्भर हैं। कुछ द्वितीयक बटन केवल प्रीव्यू खोलते हैं।
        </p>
    </article>
@endsection
