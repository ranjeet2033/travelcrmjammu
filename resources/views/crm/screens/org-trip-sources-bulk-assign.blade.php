@extends('layouts.travelcrm')

@section('title', ($mode ?? 'teams') === 'tags' ? 'Bulk Tag Assign | Trip Sources' : 'Bulk Team Assign | Trip Sources')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
@endpush

@section('content')
    @php
        $isTags = ($mode ?? 'teams') === 'tags';
        $sourceList = $sources ?? collect();
        $optionList = !empty($options)
            ? $options
            : ($isTags ? ['VIP', 'A+', 'Corporate', 'B2B'] : ['Sales Team', 'FIT Team', 'Sneha Team', 'B2B Operations']);
        $postAction = $isTags ? route('crm.organization.trip-sources.bulk-tag-assign') : route('crm.organization.trip-sources.bulk-team-assign');
        $fieldName = $isTags ? 'tags[]' : 'teams[]';
    @endphp

    <div style="min-height:calc(100vh - 96px);background:#f8fafc;">
        <div style="display:flex;align-items:center;gap:14px;padding:14px 28px;background:#fff;border-bottom:1px solid #e2e8f0;">
            <a href="{{ route('crm.organization.trip-sources') }}" style="display:inline-flex;align-items:center;gap:8px;font-size:16px;font-weight:700;color:#0f172a;text-decoration:none;">
                <span aria-hidden="true">←</span>
                <span>{{ $isTags ? 'Bulk Tag Assign' : 'Bulk Team Assign' }}</span>
            </a>
            <div style="font-size:13px;color:#64748b;border-left:1px solid #e2e8f0;padding-left:14px;">
                <a href="{{ route('crm.organization.trip-sources') }}" style="color:#64748b;text-decoration:none;">Trip Sources</a> &rsaquo; {{ $isTags ? 'Bulk Tag Assign' : 'Bulk Team Assign' }}
            </div>
        </div>

        <div style="max-width:900px;margin:28px auto;padding:0 16px;">
            @if ($errors->any())
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:13px;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:8px;padding:24px 28px;">
                <form method="POST" action="{{ $postAction }}">
                    @csrf

                    <div style="margin-bottom:18px;">
                        <div style="font-size:14px;font-weight:700;margin-bottom:8px;">1. Select {{ $isTags ? 'Tags' : 'Teams' }} to Assign</div>
                        <div style="display:flex;flex-wrap:wrap;gap:8px;">
                            @foreach ($optionList as $opt)
                                <label style="display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:6px;background:#f8fafc;border:1px solid #cbd5e1;font-size:13px;cursor:pointer;">
                                    <input type="checkbox" name="{{ $fieldName }}" value="{{ $opt }}">
                                    <span>{{ $opt }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div style="margin-bottom:18px;">
                        <div style="font-size:14px;font-weight:700;margin-bottom:8px;">2. Select Trip Sources</div>
                        <div style="max-height:240px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:6px;padding:10px;">
                            @forelse ($sourceList as $src)
                                <label style="display:flex;align-items:center;gap:8px;padding:6px;font-size:13px;cursor:pointer;border-bottom:1px solid #f1f5f9;">
                                    <input type="checkbox" name="source_ids[]" value="{{ $src->id }}">
                                    <span><strong>{{ $src->name }}</strong> ({{ $src->short_name ?: '—' }})</span>
                                </label>
                            @empty
                                <div style="padding:12px;font-size:13px;color:#64748b;">No trip sources available.</div>
                            @endforelse
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;">
                        <button type="submit" style="height:38px;padding:0 18px;border:0;border-radius:6px;background:#3b66f5;color:#fff;font-size:13.5px;font-weight:600;cursor:pointer;">
                            Assign {{ $isTags ? 'Tags' : 'Teams' }}
                        </button>
                        <a href="{{ route('crm.organization.trip-sources') }}" style="display:inline-flex;align-items:center;height:38px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#475569;text-decoration:none;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
