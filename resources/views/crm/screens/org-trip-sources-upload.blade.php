@extends('layouts.travelcrm')

@section('title', 'Upload Trip Sources | Trip Sources')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    @php
        $teamList = $teams ?? collect();
        $availableTeams = $teamList->isNotEmpty()
            ? $teamList->pluck('name')->all()
            : ['Sales Team', 'FIT Team', 'Sneha Team', 'B2B Operations'];
    @endphp

    <div style="min-height:calc(100vh - 96px);background:#f8fafc;">
        <div style="display:flex;align-items:center;gap:14px;padding:14px 28px;background:#fff;border-bottom:1px solid #e2e8f0;">
            <a href="{{ route('crm.organization.trip-sources') }}" style="display:inline-flex;align-items:center;gap:8px;font-size:16px;font-weight:700;color:#0f172a;text-decoration:none;">
                <span aria-hidden="true">←</span>
                <span>Upload Trip Sources</span>
            </a>
            <div style="font-size:13px;color:#64748b;border-left:1px solid #e2e8f0;padding-left:14px;">
                <a href="{{ route('crm.organization.trip-sources') }}" style="color:#64748b;text-decoration:none;">Trip Sources</a> &rsaquo; Upload CSV
            </div>
        </div>

        <div style="max-width:1180px;margin:24px auto;padding:0 20px;">
            @if ($errors->any())
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:13px;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('crm.organization.trip-sources.bulk-upload') }}" enctype="multipart/form-data" style="margin-bottom:28px;">
                @csrf

                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:6px;">Teams <span style="font-weight:400;color:#64748b;">(optional)</span></label>
                    <div style="display:flex;flex-wrap:wrap;gap:8px;">
                        @foreach ($availableTeams as $teamName)
                            <label style="display:inline-flex;align-items:center;gap:6px;padding:5px 10px;border-radius:6px;background:#fff;border:1px solid #cbd5e1;font-size:12.5px;cursor:pointer;">
                                <input type="checkbox" name="teams[]" value="{{ $teamName }}">
                                <span>{{ $teamName }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div style="margin-bottom:16px;max-width:420px;">
                    <label for="csv_file" style="display:block;font-size:12.5px;font-weight:600;margin-bottom:6px;">Select CSV file</label>
                    <input id="csv_file" name="csv_file" type="file" accept=".csv,text/csv" required style="width:100%;padding:8px;background:#fff;border:1px solid #cbd5e1;border-radius:6px;font-size:13px;">
                </div>

                <div style="display:flex;align-items:center;gap:14px;">
                    <button type="submit" style="height:38px;padding:0 18px;border:0;border-radius:6px;background:#3b66f5;color:#fff;font-size:13.5px;font-weight:600;cursor:pointer;">Upload Trip Source CSV</button>
                    <a href="{{ route('crm.organization.trip-sources') }}" style="font-size:13.5px;color:#475569;text-decoration:none;">Cancel</a>
                </div>
            </form>

            <h3 style="font-size:18px;font-weight:700;color:#0f172a;margin:0 0 6px;">CSV File Format</h3>
            <p style="font-size:13px;color:#475569;margin:0 0 14px;">When creating your CSV file for trip sources, please follow this format only. If you are unsure about what/why a column is, please feel free to contact our support team.</p>

            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow-x:auto;margin-bottom:14px;">
                <table style="width:100%;border-collapse:collapse;font-size:12.5px;">
                    <thead>
                        <tr style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                            <th style="padding:10px 12px;text-align:left;">Name</th>
                            <th style="padding:10px 12px;text-align:left;">Short Name</th>
                            <th style="padding:10px 12px;text-align:left;">Tag</th>
                            <th style="padding:10px 12px;text-align:left;">Contact Name</th>
                            <th style="padding:10px 12px;text-align:left;">Email</th>
                            <th style="padding:10px 12px;text-align:left;">Phone Dial Code</th>
                            <th style="padding:10px 12px;text-align:left;">Phone Number</th>
                            <th style="padding:10px 12px;text-align:left;">Street Address</th>
                            <th style="padding:10px 12px;text-align:left;">Locality</th>
                            <th style="padding:10px 12px;text-align:left;">Pin Code</th>
                            <th style="padding:10px 12px;text-align:left;">City</th>
                            <th style="padding:10px 12px;text-align:left;">State</th>
                            <th style="padding:10px 12px;text-align:left;">Country</th>
                            <th style="padding:10px 12px;text-align:left;">Billing Address Name</th>
                            <th style="padding:10px 12px;text-align:left;">Additional Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:10px 12px;">Travel World India</td>
                            <td style="padding:10px 12px;">TWITRQ</td>
                            <td style="padding:10px 12px;">Facebook, B2B</td>
                            <td style="padding:10px 12px;">Amit Verma</td>
                            <td style="padding:10px 12px;">amit@travelworld.in</td>
                            <td style="padding:10px 12px;">+91</td>
                            <td style="padding:10px 12px;">9999999999</td>
                            <td style="padding:10px 12px;">Suite 201, Tonk Road</td>
                            <td style="padding:10px 12px;">Malviya Nagar</td>
                            <td style="padding:10px 12px;">302017</td>
                            <td style="padding:10px 12px;">Jaipur</td>
                            <td style="padding:10px 12px;">Rajasthan</td>
                            <td style="padding:10px 12px;">India</td>
                            <td style="padding:10px 12px;">Travel World India</td>
                            <td style="padding:10px 12px;">GSTIN: 08AAAAA1111A1Z1</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <button type="button" id="copyCsvTemplateBtn" style="height:36px;padding:0 16px;border:0;border-radius:6px;background:#3b66f5;color:#fff;font-size:13px;font-weight:600;cursor:pointer;">
                Copy Template Format
            </button>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var btn = document.getElementById('copyCsvTemplateBtn');
            if (btn) {
                btn.addEventListener('click', function () {
                    var header = 'Name,Short Name,Tag,Contact Name,Email,Phone Dial Code,Phone Number,Street Address,Locality,Pin Code,City,State,Country,Billing Address Name,Additional Details';
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(header);
                    }
                    btn.textContent = '✓ Copied Template Format';
                    window.setTimeout(function () { btn.textContent = 'Copy Template Format'; }, 2500);
                });
            }
        })();
    </script>
@endpush
