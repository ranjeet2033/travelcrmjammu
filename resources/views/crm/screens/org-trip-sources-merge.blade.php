@extends('layouts.travelcrm')

@section('title', 'Merge Trip Sources | Trip Sources')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    @php
        $sourceList = $sources ?? collect();
    @endphp

    <div style="min-height:calc(100vh - 96px);background:#f8fafc;">
        <div style="display:flex;align-items:center;gap:14px;padding:14px 28px;background:#fff;border-bottom:1px solid #e2e8f0;">
            <a href="{{ route('crm.organization.trip-sources') }}" style="display:inline-flex;align-items:center;gap:8px;font-size:16px;font-weight:700;color:#0f172a;text-decoration:none;">
                <span aria-hidden="true">←</span>
                <span>Merge Trip Sources</span>
            </a>
            <div style="font-size:13px;color:#64748b;border-left:1px solid #e2e8f0;padding-left:14px;">
                <a href="{{ route('crm.organization.trip-sources') }}" style="color:#64748b;text-decoration:none;">Trip Source</a> &rsaquo; Merge
            </div>
        </div>

        <div style="max-width:920px;margin:32px auto;padding:0 16px;">
            @if ($errors->any())
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:13px;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:28px 32px;box-shadow:0 1px 4px rgba(15,23,42,0.04);">
                <h2 style="font-size:20px;font-weight:700;color:#0f172a;margin:0 0 20px;">Merge Duplicate Trip Sources</h2>

                <form method="POST" action="{{ route('crm.organization.trip-sources.merge') }}">
                    @csrf

                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px;padding-bottom:22px;border-bottom:1px solid #e2e8f0;">
                        <div>
                            <div style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:4px;">Duplicate Trip Sources</div>
                            <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">Please select the duplicate trip sources.</div>
                            <input type="text" id="mergeSourceFilter" placeholder="Type to filter sources..." style="width:100%;height:38px;border:1px solid #3b66f5;border-radius:6px;padding:0 12px;font-size:13px;margin-bottom:10px;">
                            <div id="mergeSourceCheckboxes" style="max-height:180px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:6px;padding:8px;">
                                @forelse ($sourceList as $src)
                                    <label class="merge-src-opt" data-name="{{ strtolower($src->name) }}" style="display:flex;align-items:center;gap:8px;padding:5px 6px;font-size:13px;cursor:pointer;">
                                        <input type="checkbox" name="duplicate_ids[]" value="{{ $src->id }}">
                                        <span>{{ $src->name }}</span>
                                    </label>
                                @empty
                                    <div style="padding:10px;font-size:12.5px;color:#64748b;">No trip sources available to merge.</div>
                                @endforelse
                            </div>
                        </div>

                        <div>
                            <div style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:4px;">Primary/Master Trip Source</div>
                            <div style="font-size:12.5px;color:#64748b;margin-bottom:10px;">Please select the primary/master Trip Source of duplicates</div>
                            <select name="primary_id" required style="width:100%;height:40px;border:1px solid #cbd5e1;border-radius:6px;padding:0 12px;font-size:13.5px;background:#fff;">
                                <option value="">Select primary Trip Source...</option>
                                @foreach ($sourceList as $src)
                                    <option value="{{ $src->id }}">{{ $src->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;margin-top:20px;">
                        <button type="submit" style="height:38px;padding:0 18px;border:0;border-radius:6px;background:#3b66f5;color:#fff;font-size:13.5px;font-weight:600;cursor:pointer;">Merge Trip Sources</button>
                        <a href="{{ route('crm.organization.trip-sources') }}" style="display:inline-flex;align-items:center;height:38px;padding:0 16px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#2563eb;font-size:13.5px;font-weight:500;text-decoration:none;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var filter = document.getElementById('mergeSourceFilter');
            var opts = document.querySelectorAll('.merge-src-opt');
            if (filter) {
                filter.addEventListener('input', function () {
                    var q = filter.value.trim().toLowerCase();
                    opts.forEach(function (el) {
                        var name = el.getAttribute('data-name') || '';
                        el.style.display = (!q || name.indexOf(q) !== -1) ? 'flex' : 'none';
                    });
                });
            }
        })();
    </script>
@endpush
