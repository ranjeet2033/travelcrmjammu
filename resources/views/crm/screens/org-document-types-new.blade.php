@extends('layouts.travelcrm')

@section('title', 'New Document Type | Document Types')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    @php
        $destList = $destinations ?? collect();
        $availableDestinations = $destList->isNotEmpty()
            ? $destList->pluck('name')->all()
            : ['Andaman', 'Goa', 'Kashmir', 'Kerala', 'Bhutan', 'Dubai'];
    @endphp

    <div style="min-height:calc(100vh - 96px);background:#f8fafc;">
        <div style="display:flex;align-items:center;gap:14px;padding:14px 28px;background:#fff;border-bottom:1px solid #e2e8f0;">
            <a href="{{ route('crm.organization.document-types') }}" style="display:inline-flex;align-items:center;gap:8px;font-size:16px;font-weight:700;color:#0f172a;text-decoration:none;">
                <span aria-hidden="true">←</span>
                <span>New Document Type</span>
            </a>
            <div style="font-size:13px;color:#64748b;border-left:1px solid #e2e8f0;padding-left:14px;">
                <a href="{{ route('crm.organization.document-types') }}" style="color:#64748b;text-decoration:none;">Document Types</a> &rsaquo; New
            </div>
        </div>

        <div style="max-width:780px;margin:32px auto;padding:0 16px;">
            @if ($errors->any())
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:13px;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:26px 30px;box-shadow:0 1px 4px rgba(15,23,42,0.04);">
                <form method="POST" action="{{ route('crm.organization.document-types.store') }}">
                    @csrf

                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px;margin-bottom:20px;">
                        <div>
                            <label for="doc_type_name" style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Name</label>
                            <input id="doc_type_name" name="name" type="text" required value="{{ old('name') }}" placeholder="e.g. Govt. ID" style="width:100%;height:40px;border:1px solid #cbd5e1;border-radius:6px;padding:0 12px;font-size:13.5px;">
                        </div>

                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Destinations</label>
                            <input type="text" id="docDestFilter" placeholder="Select destinations..." style="width:100%;height:40px;border:1px solid #cbd5e1;border-radius:6px;padding:0 12px;font-size:13.5px;margin-bottom:8px;">
                            <div style="display:flex;flex-wrap:wrap;gap:8px;" id="docDestPills">
                                @foreach ($availableDestinations as $destName)
                                    <label class="doc-dest-opt" data-dest-name="{{ strtolower($destName) }}" style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:6px;border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8;font-size:12.5px;cursor:pointer;">
                                        <input type="checkbox" name="destinations[]" value="{{ $destName }}" {{ in_array($destName, old('destinations', []), true) ? 'checked' : '' }}>
                                        <span>{{ $destName }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div style="display:flex;align-items:center;gap:14px;">
                        <button type="submit" style="height:38px;padding:0 20px;border:0;border-radius:6px;background:#3b66f5;color:#fff;font-size:13.5px;font-weight:600;cursor:pointer;">Save Details</button>
                        <a href="{{ route('crm.organization.document-types') }}" style="font-size:13.5px;color:#475569;text-decoration:none;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var filter = document.getElementById('docDestFilter');
            var opts = document.querySelectorAll('.doc-dest-opt');
            if (filter) {
                filter.addEventListener('input', function () {
                    var q = filter.value.trim().toLowerCase();
                    opts.forEach(function (el) {
                        var name = el.getAttribute('data-dest-name') || '';
                        el.style.display = (!q || name.indexOf(q) !== -1) ? 'inline-flex' : 'none';
                    });
                });
            }
        })();
    </script>
@endpush
