@extends('layouts.travelcrm')

@section('title', 'New Integration | Integrations')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .ni-page {
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        .ni-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 28px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .ni-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .ni-crumb {
            font-size: 13px;
            color: #64748b;
            border-left: 1px solid #e2e8f0;
            padding-left: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .ni-crumb a {
            color: #64748b;
            text-decoration: none;
        }
        .ni-container {
            max-width: 780px;
            margin: 28px auto 40px;
            padding: 0 16px;
        }
        .ni-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 26px 28px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }
        .ni-section {
            padding-bottom: 24px;
            margin-bottom: 24px;
            border-bottom: 1px solid #e2e8f0;
        }
        .ni-section:last-of-type {
            margin-bottom: 20px;
        }
        .ni-sec-title {
            margin: 0 0 4px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }
        .ni-sec-desc {
            margin: 0 0 16px;
            font-size: 12.5px;
            color: #64748b;
        }
        .ni-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        @media (max-width: 640px) {
            .ni-grid-2 {
                grid-template-columns: 1fr;
            }
        }
        .ni-option {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            text-align: left;
            padding: 16px 18px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #ffffff;
            cursor: pointer;
            transition: border-color .15s, box-shadow .15s;
        }
        .ni-option:hover {
            border-color: #2563eb;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.08);
        }
        .ni-option-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 2px;
        }
        .ni-option-sub {
            font-size: 12px;
            color: #64748b;
        }
        .ni-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 36px;
            padding: 0 16px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
        }
        .ni-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 60;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .ni-modal {
            width: 100%;
            max-width: 500px;
            background: #ffffff;
            border-radius: 10px;
            padding: 22px;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2);
        }
    </style>
@endpush

@section('content')
    <div class="ni-page">
        <div class="ni-topbar">
            <a href="{{ route('crm.organization.integrations') }}" class="ni-back">
                <span aria-hidden="true">&larr;</span>
                <span>New Integration</span>
            </a>
            <div class="ni-crumb">
                <a href="{{ route('crm.organization.integrations') }}">Integrations</a>
                <span>&rsaquo;</span>
                <span>New</span>
            </div>
        </div>

        <div class="ni-container">
            <div class="ni-card">
                <div class="ni-section">
                    <h2 class="ni-sec-title">Lead Platform Integrations</h2>
                    <p class="ni-sec-desc">Use the official integrations to bring leads from following Ads platforms.</p>
                    <div class="ni-grid-2">
                        <button type="button" class="ni-option" onclick="openProviderModal('google_ads', 'Google Ads Lead Form', 'Leads from Google Ads Leads Forms', 'Lead Form / Campaign ID', 'Webhook Key / Secret')">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" style="flex-shrink:0;"><path d="M14.5 3.5L5.2 19.6a2 2 0 0 0 3.5 2L18 5.5a2 2 0 0 0-3.5-2z" fill="#fbbc04"/><path d="M14.5 3.5a2 2 0 0 1 3.5 2l3.8 14.1a2 2 0 0 1-3.8 1.1L14.5 3.5z" fill="#4285f4"/><circle cx="6.5" cy="18.5" r="2.5" fill="#34a853"/></svg>
                            <div>
                                <div class="ni-option-title">Google Ads Lead Form</div>
                                <div class="ni-option-sub">Integrate Lead Form on Ads</div>
                            </div>
                        </button>

                        <button type="button" class="ni-option" onclick="openProviderModal('meta', 'Meta (FB/Insta) Page Leads', 'Leads from Meta (Facebook / Instagram) Page\'s Ads', 'Facebook / Instagram Page ID', 'Page Access Token')">
                            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#0081fb" stroke-width="2.2" style="flex-shrink:0;"><path d="M12 12c-2-3.2-4.2-5-6.2-5C3.5 7 2 8.9 2 11.5 2 14.2 3.7 16 6 16c2 0 4-1.8 6-4zm0 0c2 3.2 4.2 5 6.2 5 2.3 0 3.8-1.9 3.8-4.5C22 9.8 20.3 8 18 8c-2 0-4 1.8-6 4z"/></svg>
                            <div>
                                <div class="ni-option-title">Meta (FB/Insta) Page Leads</div>
                                <div class="ni-option-sub">Bring leads from FB/Insta Pages</div>
                            </div>
                        </button>
                    </div>
                </div>

                <div class="ni-section">
                    <h2 class="ni-sec-title">Custom API Integrations</h2>
                    <p class="ni-sec-desc">Use the APIs to integrate with any platform such as Website, Landing Pages, ChatBots etc.</p>
                    <button type="button" class="ni-option" onclick="openProviderModal('api', 'API Integration', 'Integrate with Landing Page, ChatBots using API and Tokens', 'Webhook / Source URL', 'API Bearer Token')">
                        <span style="display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:6px;background:#0f172a;color:#fff;font-size:13px;font-weight:700;flex-shrink:0;">&lt;&gt;</span>
                        <div>
                            <div class="ni-option-title">API Integration</div>
                            <div class="ni-option-sub">Integrate with Landing Page, ChatBots using API and Tokens</div>
                        </div>
                    </button>
                </div>

                <div class="ni-section">
                    <h2 class="ni-sec-title">Email Mailboxes</h2>
                    <p class="ni-sec-desc">Connect shared inboxes (Gmail, IMAP/SMTP) to manage incoming and outgoing email workflows.</p>
                    <button type="button" class="ni-option" onclick="openProviderModal('mailbox', 'Email Mailbox', 'Mailbox integration for shared inboxes and team mailboxes', 'Mailbox Email / IMAP Host', 'SMTP / App Password')">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#0f172a" stroke-width="1.8" style="flex-shrink:0;"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                        <div>
                            <div class="ni-option-title">Email Mailbox</div>
                            <div class="ni-option-sub">Connect Gmail, IMAP and SMTP mailboxes for inbox and send workflows</div>
                        </div>
                    </button>
                </div>

                <div>
                    <a href="{{ route('crm.organization.integrations') }}" class="ni-cancel">Cancel</a>
                </div>
            </div>
        </div>
    </div>

    <div id="providerModal" class="ni-modal-backdrop" role="dialog" aria-modal="true">
        <div class="ni-modal">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                <h3 id="providerModalHeading" style="margin:0;font-size:16px;font-weight:700;">Connect Integration</h3>
                <button type="button" onclick="document.getElementById('providerModal').style.display='none'" style="border:0;background:#f1f5f9;border-radius:6px;width:28px;height:28px;cursor:pointer;">×</button>
            </div>
            <form method="POST" action="{{ route('crm.organization.integrations.store') }}">
                @csrf
                <input type="hidden" name="provider" id="providerKey" value="api">
                <div style="margin-bottom:10px;">
                    <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Integration Name</label>
                    <input id="providerTitle" name="title" type="text" required placeholder="e.g. Website Leads" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                </div>
                <div style="margin-bottom:10px;">
                    <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Description</label>
                    <input id="providerDesc" name="description" type="text" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                </div>
                <div style="margin-bottom:10px;">
                    <label id="providerEndpointLabel" style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Endpoint / ID</label>
                    <input name="endpoint" type="text" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                </div>
                <div style="margin-bottom:12px;">
                    <label id="providerTokenLabel" style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Token / Secret</label>
                    <input name="token" type="text" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
                </div>
                <label style="display:flex;align-items:center;gap:8px;font-size:13px;margin-bottom:16px;">
                    <input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" checked> Enable immediately
                </label>
                <div style="display:flex;gap:10px;justify-content:flex-end;">
                    <button type="button" onclick="document.getElementById('providerModal').style.display='none'" style="height:36px;padding:0 14px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;cursor:pointer;">Cancel</button>
                    <button type="submit" style="height:36px;padding:0 16px;border:0;border-radius:6px;background:#2563eb;color:#fff;font-size:13px;font-weight:600;cursor:pointer;">Save Integration</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openProviderModal(provider, heading, defaultDesc, endpointLabel, tokenLabel) {
            document.getElementById('providerKey').value = provider;
            document.getElementById('providerModalHeading').textContent = heading;
            document.getElementById('providerTitle').value = heading;
            document.getElementById('providerDesc').value = defaultDesc;
            document.getElementById('providerEndpointLabel').textContent = endpointLabel;
            document.getElementById('providerTokenLabel').textContent = tokenLabel;
            document.getElementById('providerModal').style.display = 'flex';
        }
    </script>
@endsection
