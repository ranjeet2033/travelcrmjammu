@extends('layouts.travelcrm')

@section('title', 'New Tag | Tags')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .tag-page {
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        .tag-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 28px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .tag-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .tag-crumb {
            font-size: 13px;
            color: #64748b;
            border-left: 1px solid #e2e8f0;
            padding-left: 14px;
        }
        .tag-crumb a {
            color: #64748b;
            text-decoration: none;
        }
        .tag-container {
            max-width: 820px;
            margin: 32px auto;
            padding: 0 16px;
        }
        .tag-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 28px 32px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }
        .tag-swatch {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 2px solid transparent;
            cursor: pointer;
            padding: 0;
        }
        .tag-swatch.is-selected {
            border-color: #0f172a;
            transform: scale(1.1);
        }
    </style>
@endpush

@section('content')
    @php
        $swatches = ['#ef4444', '#f97316', '#eab308', '#16a34a', '#06b6d4', '#2563eb', '#7c3aed', '#ec4899', '#475569'];
        $initialColor = old('color', '#2563eb');
    @endphp

    <div class="tag-page">
        <div class="tag-topbar">
            <a href="{{ route('crm.organization.tags') }}" class="tag-back">
                <span aria-hidden="true">←</span>
                <span>New Tag</span>
            </a>
            <div class="tag-crumb">
                <a href="{{ route('crm.organization.tags') }}">Tags</a> &rsaquo; Trip &rsaquo; New
            </div>
        </div>

        <div class="tag-container">
            @if ($errors->any())
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:13px;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="tag-card">
                <form method="POST" action="{{ route('crm.organization.tags.store') }}">
                    @csrf

                    <div style="display:grid;grid-template-columns:minmax(220px,1.4fr) minmax(200px,1.2fr) minmax(130px,0.8fr);gap:20px;align-items:start;margin-bottom:20px;">
                        <div>
                            <label for="tagTitleInput" style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Title</label>
                            <input id="tagTitleInput" name="name" type="text" required value="{{ old('name') }}" placeholder="e.g. VIP Client" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 12px;font-size:13.5px;">
                        </div>

                        <div>
                            <label for="tagColorInput" style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Color <span style="font-weight:400;color:#64748b;">(Optional)</span></label>
                            <input id="tagColorInput" name="color" type="text" value="{{ $initialColor }}" placeholder="#2563eb" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 12px;font-size:13.5px;margin-bottom:8px;">
                            <div style="display:flex;gap:7px;flex-wrap:wrap;">
                                @foreach ($swatches as $hex)
                                    <button type="button" class="tag-swatch js-tag-swatch {{ strtolower($initialColor) === $hex ? 'is-selected' : '' }}" data-color="{{ $hex }}" style="background:{{ $hex }};" aria-label="Color {{ $hex }}"></button>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:8px;">Preview</label>
                            <span id="tagPreviewBadge" style="display:inline-block;padding:4px 12px;border-radius:5px;font-size:12.5px;font-weight:600;color:#fff;background:{{ $initialColor }};">
                                Sample Tag
                            </span>
                        </div>
                    </div>

                    <div style="margin-bottom:20px;">
                        <label for="tagDescInput" style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;">Description <span style="font-weight:400;color:#64748b;">(Optional)</span></label>
                        <textarea id="tagDescInput" name="description" rows="3" placeholder="Add a short description" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:10px 12px;font-size:13.5px;">{{ old('description') }}</textarea>
                    </div>

                    <hr style="border:0;border-top:1px solid #e2e8f0;margin:0 0 18px;">

                    <div style="display:flex;align-items:center;gap:14px;">
                        <button type="submit" style="height:38px;padding:0 20px;border:0;border-radius:6px;background:#3b66f5;color:#fff;font-size:13.5px;font-weight:600;cursor:pointer;">Save Tag</button>
                        <a href="{{ route('crm.organization.tags') }}" style="font-size:13.5px;color:#475569;text-decoration:none;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var titleInput = document.getElementById('tagTitleInput');
            var colorInput = document.getElementById('tagColorInput');
            var preview = document.getElementById('tagPreviewBadge');
            var swatches = document.querySelectorAll('.js-tag-swatch');

            function syncPreview() {
                if (!preview) return;
                preview.textContent = (titleInput && titleInput.value.trim()) ? titleInput.value.trim() : 'Sample Tag';
                if (colorInput && /^#[0-9a-fA-F]{3,8}$/.test(colorInput.value.trim())) {
                    preview.style.background = colorInput.value.trim();
                }
            }

            if (titleInput) titleInput.addEventListener('input', syncPreview);
            if (colorInput) colorInput.addEventListener('input', syncPreview);

            swatches.forEach(function (sw) {
                sw.addEventListener('click', function () {
                    var c = sw.getAttribute('data-color');
                    if (colorInput) colorInput.value = c;
                    swatches.forEach(function (s) { s.classList.remove('is-selected'); });
                    sw.classList.add('is-selected');
                    syncPreview();
                });
            });
        })();
    </script>
@endpush
