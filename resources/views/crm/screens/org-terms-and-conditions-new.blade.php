@extends('layouts.travelcrm')

@section('title', 'New Terms | Terms and Conditions')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .tnc-page {
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        .tnc-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 28px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .tnc-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .tnc-crumb {
            font-size: 13px;
            color: #64748b;
            border-left: 1px solid #e2e8f0;
            padding-left: 14px;
        }
        .tnc-crumb a {
            color: #64748b;
            text-decoration: none;
        }
        .tnc-container {
            max-width: 900px;
            margin: 28px auto 40px;
            padding: 0 16px;
        }
        .tnc-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 28px 32px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }
        .tnc-editor-box {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            overflow: hidden;
        }
        .tnc-editor-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 6px 12px 0;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .tnc-tab-btn {
            border: 1px solid transparent;
            border-bottom: 0;
            background: transparent;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            cursor: pointer;
            border-radius: 6px 6px 0 0;
        }
        .tnc-tab-btn.is-active {
            background: #ffffff;
            border-color: #e2e8f0;
            color: #0f172a;
            font-weight: 600;
        }
        .tnc-fmt-btn {
            border: 0;
            background: transparent;
            padding: 4px 8px;
            font-size: 13px;
            color: #475569;
            cursor: pointer;
            border-radius: 4px;
        }
        .tnc-fmt-btn:hover {
            background: #e2e8f0;
        }
    </style>
@endpush

@section('content')
    <div class="tnc-page">
        <div class="tnc-topbar">
            <a href="{{ route('crm.organization.terms') }}" class="tnc-back">
                <span aria-hidden="true">←</span>
                <span>New Terms</span>
            </a>
            <div class="tnc-crumb">
                <a href="{{ route('crm.organization.terms') }}">Terms</a> &rsaquo; New
            </div>
        </div>

        <div class="tnc-container">
            @if ($errors->any())
                <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font-size:13px;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="tnc-card">
                <form method="POST" action="{{ route('crm.organization.terms.store') }}">
                    @csrf

                    <div style="margin-bottom:18px;">
                        <label for="tnc_name" style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:6px;">Name</label>
                        <input id="tnc_name" name="title" type="text" required value="{{ old('title') }}" placeholder="Destination/Region Name" style="width:100%;height:40px;border:1px solid #cbd5e1;border-radius:6px;padding:0 12px;font-size:13.5px;">
                    </div>

                    <div style="margin-bottom:14px;">
                        <label for="tnc_body" style="display:block;font-size:13px;font-weight:600;color:#0f172a;margin-bottom:6px;">Terms and Conditions Text</label>
                        <div class="tnc-editor-box">
                            <div class="tnc-editor-bar">
                                <div>
                                    <button type="button" id="tncWriteTab" class="tnc-tab-btn is-active">Write</button>
                                    <button type="button" id="tncPreviewTab" class="tnc-tab-btn">Preview</button>
                                </div>
                                <div style="display:flex;gap:4px;padding-bottom:6px;">
                                    <button type="button" class="tnc-fmt-btn js-tnc-fmt" data-prefix="## " title="Heading">H</button>
                                    <button type="button" class="tnc-fmt-btn js-tnc-fmt" data-prefix="**" data-suffix="**" title="Bold"><strong>B</strong></button>
                                    <button type="button" class="tnc-fmt-btn js-tnc-fmt" data-prefix="_" data-suffix="_" title="Italic"><em>I</em></button>
                                    <button type="button" class="tnc-fmt-btn js-tnc-fmt" data-prefix="- " title="Bullet list">• List</button>
                                </div>
                            </div>
                            <textarea id="tnc_body" name="description" rows="10" required placeholder="Type terms and conditions here" style="width:100%;border:0;padding:12px 14px;font-size:13.5px;outline:none;resize:vertical;">{{ old('description') }}</textarea>
                            <div id="tncPreviewPane" style="display:none;min-height:200px;padding:14px;font-size:13.5px;line-height:1.6;white-space:pre-line;color:#1e293b;"></div>
                        </div>
                    </div>

                    <p style="font-size:12.5px;color:#475569;line-height:1.5;margin:0 0 20px;">
                        Please avoid using your business name in Terms and Conditions. Business signature along with contact details will be automatically added to the itinerary. This also allows easy sharing of Terms between businesses when sharing packages.
                    </p>

                    <hr style="border:0;border-top:1px solid #e2e8f0;margin:0 0 18px;">

                    <div style="display:flex;align-items:center;gap:14px;">
                        <button type="submit" style="height:38px;padding:0 20px;border:0;border-radius:6px;background:#3b66f5;color:#fff;font-size:13.5px;font-weight:600;cursor:pointer;">Save Details</button>
                        <a href="{{ route('crm.organization.terms') }}" style="font-size:13.5px;color:#475569;text-decoration:none;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var writeBtn = document.getElementById('tncWriteTab');
            var previewBtn = document.getElementById('tncPreviewTab');
            var textarea = document.getElementById('tnc_body');
            var previewPane = document.getElementById('tncPreviewPane');

            if (writeBtn && previewBtn && textarea && previewPane) {
                writeBtn.addEventListener('click', function () {
                    writeBtn.classList.add('is-active');
                    previewBtn.classList.remove('is-active');
                    textarea.style.display = 'block';
                    previewPane.style.display = 'none';
                });

                previewBtn.addEventListener('click', function () {
                    previewBtn.classList.add('is-active');
                    writeBtn.classList.remove('is-active');
                    previewPane.textContent = textarea.value || 'Nothing to preview yet.';
                    textarea.style.display = 'none';
                    previewPane.style.display = 'block';
                });
            }

            document.querySelectorAll('.js-tnc-fmt').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (!textarea) return;
                    var prefix = btn.getAttribute('data-prefix') || '';
                    var suffix = btn.getAttribute('data-suffix') || '';
                    var start = textarea.selectionStart || 0;
                    var end = textarea.selectionEnd || 0;
                    var selected = textarea.value.substring(start, end) || 'text';
                    textarea.setRangeText(prefix + selected + suffix, start, end, 'end');
                    textarea.focus();
                });
            });
        })();
    </script>
@endpush
