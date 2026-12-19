@extends('layouts.travelcrm')

@section('title', 'New Automation | Automations')

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .na-page {
            min-height: calc(100vh - 96px);
            background: #f8fafc;
        }
        .na-topbar {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 28px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }
        .na-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }
        .na-crumb {
            font-size: 13px;
            color: #64748b;
            border-left: 1px solid #e2e8f0;
            padding-left: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .na-crumb a {
            color: #64748b;
            text-decoration: none;
        }
        .na-wrap {
            max-width: 1220px;
            margin: 26px auto 48px;
            padding: 0 24px;
        }
        .na-picker-grid {
            display: grid;
            grid-template-columns: 205px minmax(0, 1fr);
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 900px) {
            .na-picker-grid {
                grid-template-columns: 1fr;
            }
        }
        .na-cat-list {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }
        .na-cat-btn {
            display: block;
            width: 100%;
            text-align: left;
            padding: 11px 14px;
            border: 0;
            border-right: 3px solid transparent;
            background: #ffffff;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            cursor: pointer;
        }
        .na-cat-btn.active {
            background: #f8fafc;
            color: #0f172a;
            font-weight: 700;
            border-right-color: #2563eb;
        }
        .na-tpl-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 1024px) {
            .na-tpl-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (max-width: 640px) {
            .na-tpl-grid {
                grid-template-columns: 1fr;
            }
        }
        .na-tpl-card {
            display: block;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px 18px;
            text-decoration: none;
            color: inherit;
            transition: border-color .15s, box-shadow .15s;
        }
        .na-tpl-card:hover {
            border-color: #2563eb;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.08);
        }
        .na-tpl-title {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }
        .na-tpl-desc {
            font-size: 12.5px;
            line-height: 1.45;
            color: #475569;
        }
        .na-builder-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px 24px;
            margin-bottom: 18px;
        }
        .na-split {
            display: grid;
            grid-template-columns: 240px minmax(0, 1fr);
            gap: 24px;
        }
        @media (max-width: 760px) {
            .na-split {
                grid-template-columns: 1fr;
            }
        }
        .na-input, .na-select {
            width: 100%;
            height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 0 10px;
            font-size: 13px;
            color: #0f172a;
            background: #ffffff;
            box-sizing: border-box;
        }
        .na-btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 34px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            color: #0f172a;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .na-btn-primary {
            height: 38px;
            padding: 0 18px;
            border: 0;
            border-radius: 6px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .na-rule-empty {
            padding: 10px 14px;
            border-radius: 6px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 12.5px;
        }
        .na-rule-row {
            display: grid;
            grid-template-columns: 1fr 140px 1fr auto;
            gap: 8px;
            margin-top: 8px;
        }
    </style>
@endpush

@section('content')
    @php
        $tpl = $selectedTemplate ?? null;
        $tplList = collect($templates ?? []);
        $editing = $editingItem ?? null;
        $editMeta = is_array($editing?->meta ?? null) ? $editing->meta : [];
        $categories = $tplList->groupBy('category')->map->count();
        $isCustom = ($tpl['slug'] ?? '') === 'custom';
        $actionUrl = $editing
            ? route('crm.organization.automations.update', $editing)
            : route('crm.organization.automations.store');
    @endphp

    <div class="na-page">
        <div class="na-topbar">
            <a href="{{ route('crm.organization.automations') }}" class="na-back">
                <span aria-hidden="true">&larr;</span>
                <span>{{ $editing ? 'Edit Automation' : 'New Automation' }}</span>
            </a>
            <div class="na-crumb">
                <a href="{{ route('crm.organization.automations') }}">Automations</a>
                <span>&rsaquo;</span>
                <a href="{{ route('crm.organization.automations', ['tab' => 'definitions']) }}">Definitions</a>
                <span>&rsaquo;</span>
                <span>{{ $editing ? 'Edit' : 'New' }}</span>
            </div>
        </div>

        <div class="na-wrap">
            @if (! $tpl)
                <h1 style="margin:0 0 6px;font-size:21px;font-weight:700;color:#0f172a;">Choose an Automation Template</h1>
                <p style="margin:0 0 22px;font-size:13.5px;color:#475569;">Pick a ready-made automation and fill in the details, or build one from scratch.</p>

                <div class="na-picker-grid">
                    <div class="na-cat-list">
                        <button type="button" class="na-cat-btn active" onclick="filterAutoCategory('all', this)">All ({{ $tplList->count() }})</button>
                        @foreach ($categories as $catName => $catCount)
                            <button type="button" class="na-cat-btn" onclick="filterAutoCategory(@js($catName), this)">{{ $catName }} ({{ $catCount }})</button>
                        @endforeach
                    </div>

                    <div>
                        <div class="na-tpl-grid" id="autoTemplateGrid">
                            @foreach ($tplList as $item)
                                <a href="{{ route('crm.organization.automations.create', ['template' => $item['slug']]) }}" class="na-tpl-card" data-category="{{ $item['category'] }}">
                                    <div class="na-tpl-title">{{ $item['title'] }}</div>
                                    <div class="na-tpl-desc">{{ $item['description'] }}</div>
                                </a>
                            @endforeach
                        </div>

                        <div style="margin-top:26px;padding-top:18px;border-top:1px solid #e2e8f0;">
                            <div style="font-size:12px;font-weight:600;color:#64748b;margin-bottom:10px;">Or build your own</div>
                            <a href="{{ route('crm.organization.automations.create', ['template' => 'custom']) }}" class="na-tpl-card" style="max-width:340px;">
                                <div class="na-tpl-title">Custom Automation</div>
                                <div class="na-tpl-desc">Start from scratch: pick the trigger, add conditions and lay out the steps yourself.</div>
                            </a>
                        </div>
                    </div>
                </div>
            @elseif ($isCustom)
                <div style="margin-bottom:16px;">
                    <a href="{{ route('crm.organization.automations.create') }}" style="font-size:13px;color:#475569;text-decoration:none;">&larr; Templates</a>
                    <h1 style="margin:10px 0 4px;font-size:20px;font-weight:700;color:#0f172a;">Custom Automation</h1>
                    <p style="margin:0 0 14px;font-size:13px;color:#64748b;">Build a custom automation with your own trigger, filters and ordered steps.</p>
                    <div style="padding:12px 16px;border-radius:8px;background:#eff6ff;border:1px solid #bfdbfe;font-size:12.5px;color:#1e40af;">
                        <strong>Automation Engine Mapping</strong>
                        <div style="margin-top:4px;">When &rarr; Source + Start + Filters &rarr; Then &rarr; Ordered Steps</div>
                    </div>
                </div>

                <form method="POST" action="{{ $actionUrl }}" id="customAutomationForm" onsubmit="serializeAutomationForm()">
                    @csrf
                    @if ($editing)
                        @method('PUT')
                    @endif
                    <input type="hidden" name="template_slug" value="custom">
                    <input type="hidden" name="category" value="Custom">
                    <input type="hidden" name="description" value="{{ $editing?->description ?? 'Custom trigger and ordered automation steps.' }}">
                    <input type="hidden" name="rules_json" id="rulesJsonInput" value="[]">
                    <input type="hidden" name="steps_json" id="stepsJsonInput" value="[]">

                    <div class="na-builder-card">
                        <div style="margin-bottom:14px;">
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Automation Name</label>
                            <input name="title" type="text" required value="{{ old('title', $editing?->title ?? 'Custom Automation') }}" class="na-input" style="max-width:420px;">
                        </div>
                        <h3 style="margin:0 0 4px;font-size:15px;font-weight:700;">When</h3>
                        <p style="margin:0 0 14px;font-size:12.5px;color:#64748b;">Choose the source model and define whether the automation starts from an event or a date-based schedule.</p>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:12px;">
                            <div>
                                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Source Model</label>
                                <select name="source_model" class="na-select">
                                    @foreach (['Trip', 'Trip Plan Request', 'Trip Quotation', 'Trip Instalment', 'Hotel Voucher', 'WhatsApp Conversation'] as $src)
                                        <option value="{{ $src }}" @selected(($editMeta['source_model'] ?? 'Trip') === $src)>{{ $src }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Start Type</label>
                                <select name="start_type" class="na-select">
                                    <option value="Event" @selected(($editMeta['start_type'] ?? 'Event') === 'Event')>Event</option>
                                    <option value="Schedule" @selected(($editMeta['start_type'] ?? 'Event') === 'Schedule')>Schedule</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Event</label>
                            <select name="trigger_event" class="na-select">
                                @foreach (['Created', 'Updated', 'Converted', 'Tagged', 'Due Date Approaching'] as $ev)
                                    <option value="{{ $ev }}" @selected(($editMeta['trigger_event'] ?? 'Created') === $ev)>{{ $ev }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="na-builder-card">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                            <div>
                                <h3 style="margin:0;font-size:15px;font-weight:700;">Start Filters</h3>
                                <div style="font-size:12.5px;color:#64748b;">Add nested AND/OR rules to decide whether this automation should start for a matching record.</div>
                            </div>
                            <select name="match_mode" class="na-select" style="width:160px;">
                                <option value="all" @selected(($editMeta['match_mode'] ?? 'all') === 'all')>Match all rules</option>
                                <option value="any" @selected(($editMeta['match_mode'] ?? 'all') === 'any')>Match any rule</option>
                            </select>
                        </div>
                        <div style="display:flex;gap:8px;margin-bottom:10px;">
                            <button type="button" class="na-btn-outline" onclick="addRuleRow('rulesContainer')">+ Add Rule</button>
                        </div>
                        <div id="rulesContainer">
                            <div class="na-rule-empty" id="rulesEmptyMsg">This group is currently empty.</div>
                        </div>
                    </div>

                    <div class="na-builder-card">
                        <h3 style="margin:0 0 4px;font-size:15px;font-weight:700;">Then</h3>
                        <p style="margin:0 0 14px;font-size:12.5px;color:#64748b;">Add the ordered steps that should run after the automation starts.</p>
                        <div id="stepsContainer">
                            <div class="step-item" style="border:1px solid #e2e8f0;border-radius:8px;padding:16px;margin-bottom:12px;">
                                <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
                                    <span style="padding:2px 8px;border-radius:999px;background:#f1f5f9;font-size:11.5px;font-weight:700;">Step 1</span>
                                    <code style="font-size:12px;color:#334155;">send_whatsapp_message</code>
                                    <span style="padding:2px 8px;border-radius:4px;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:600;">Communication</span>
                                </div>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Action Type</label>
                                        <select class="na-select step-action">
                                            <option value="send_whatsapp_message">Send WhatsApp Message</option>
                                            <option value="send_email">Send Email</option>
                                            <option value="create_task">Create Follow-up Task</option>
                                            <option value="wait_step">Wait / Delay</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Template</label>
                                        <select class="na-select step-template">
                                            @foreach (($whatsappTemplates ?? []) as $wt)
                                                <option value="{{ $wt }}">{{ $wt }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="display:flex;flex-wrap:wrap;gap:10px;">
                            <button type="button" class="na-btn-primary" style="height:34px;font-size:12.5px;" onclick="addCustomStep('Communication')">+ Add Communication Step</button>
                            <button type="button" class="na-btn-outline" onclick="addCustomStep('Task')">+ Add Task Step</button>
                            <button type="button" class="na-btn-outline" onclick="addCustomStep('Wait')">Add Wait Step</button>
                            <button type="button" class="na-btn-outline" onclick="addCustomStep('Condition')">Add Condition Step</button>
                        </div>
                    </div>

                    <div style="display:flex;gap:12px;align-items:center;">
                        <a href="{{ route('crm.organization.automations') }}" class="na-btn-outline" style="text-decoration:none;height:38px;">Cancel</a>
                        <button type="submit" class="na-btn-primary">{{ $editing ? 'Save Automation' : 'Create Automation' }}</button>
                    </div>
                </form>
            @else
                <div style="display:flex;align-items:flex-start;gap:18px;margin-bottom:20px;">
                    <a href="{{ route('crm.organization.automations.create') }}" style="font-size:13px;color:#475569;text-decoration:none;padding-top:4px;">&larr; Templates</a>
                    <div>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <h1 style="margin:0;font-size:19px;font-weight:700;color:#0f172a;">{{ $tpl['title'] }}</h1>
                            <span style="padding:2px 8px;border-radius:4px;border:1px solid #cbd5e1;font-size:11px;color:#475569;">{{ $tpl['channel'] ?? 'whatsapp' }}</span>
                        </div>
                        <p style="margin:4px 0 0;font-size:13px;color:#475569;">{{ $tpl['description'] }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ $actionUrl }}" onsubmit="serializeAutomationForm()">
                    @csrf
                    @if ($editing)
                        @method('PUT')
                    @endif
                    <input type="hidden" name="template_slug" value="{{ $tpl['slug'] }}">
                    <input type="hidden" name="category" value="{{ $tpl['category'] }}">
                    <input type="hidden" name="title" value="{{ old('title', $editing?->title ?? $tpl['title']) }}">
                    <input type="hidden" name="description" value="{{ $tpl['description'] }}">
                    <input type="hidden" name="rules_json" id="rulesJsonInput" value="[]">
                    <input type="hidden" name="messages_json" id="messagesJsonInput" value="[]">

                    <div class="na-builder-card na-split">
                        <div>
                            <h3 style="margin:0 0 6px;font-size:15px;font-weight:700;">Conditions</h3>
                            <p style="margin:0;font-size:12.5px;color:#64748b;">Only run for records matching these rules. Add none and it runs for every one.</p>
                        </div>
                        <div style="border:1px solid #e2e8f0;border-radius:8px;padding:16px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                                <div>
                                    <strong style="font-size:13.5px;">Rule Group</strong>
                                    <div style="font-size:12px;color:#64748b;">Add rules to filter matching records.</div>
                                </div>
                                <select name="match_mode" class="na-select" style="width:160px;">
                                    <option value="all" @selected(($editMeta['match_mode'] ?? 'all') === 'all')>Match all rules</option>
                                    <option value="any" @selected(($editMeta['match_mode'] ?? 'all') === 'any')>Match any rule</option>
                                </select>
                            </div>
                            <div style="display:flex;gap:8px;margin-bottom:10px;">
                                <button type="button" class="na-btn-outline" onclick="addRuleRow('rulesContainer')">+ Add Rule</button>
                            </div>
                            <div id="rulesContainer">
                                <div class="na-rule-empty" id="rulesEmptyMsg">This group is currently empty.</div>
                            </div>
                        </div>
                    </div>

                    @if (! empty($tpl['has_schedule']))
                        <div class="na-builder-card na-split">
                            <div>
                                <h3 style="margin:0 0 6px;font-size:15px;font-weight:700;">Details</h3>
                                <p style="margin:0;font-size:12.5px;color:#64748b;">What this automation needs to know.</p>
                            </div>
                            <div>
                                <div style="margin-bottom:14px;">
                                    <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Send On</label>
                                    <select name="send_on" class="na-select">
                                        @foreach (['Day before', 'On the day', 'Day after'] as $so)
                                            <option value="{{ $so }}" @selected(($editMeta['send_on'] ?? ($tpl['default_send_on'] ?? 'Day before')) === $so)>{{ $so }}</option>
                                        @endforeach
                                    </select>
                                    <div style="font-size:11.5px;color:#64748b;margin-top:4px;">Which day each day's message goes out: on the day itself, or the day before it.</div>
                                </div>
                                <div>
                                    <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Send Time</label>
                                    <input name="send_time" type="text" value="{{ old('send_time', $editMeta['send_time'] ?? ($tpl['default_send_time'] ?? '19:00')) }}" class="na-input">
                                    <div style="font-size:11.5px;color:#64748b;margin-top:4px;">Local time each message goes out, as HH:MM.</div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="na-builder-card">
                        <h3 style="margin:0 0 4px;font-size:15px;font-weight:700;">Template Setup</h3>
                        <p style="margin:0 0 18px;font-size:12.5px;color:#64748b;">Add the WhatsApp templates to send, in order. Every message uses the one sender number below.</p>
                        <div class="na-split">
                            <div>
                                <h4 style="margin:0 0 4px;font-size:14px;font-weight:700;">Messages</h4>
                                <p style="margin:0;font-size:12px;color:#64748b;">Sent in order on a single trigger. Each message goes out as soon as the previous step finishes, unless you add a wait before it.</p>
                            </div>
                            <div>
                                <div id="messagesContainer">
                                    <div class="msg-step-card" style="border:1px solid #e2e8f0;border-radius:8px;padding:14px 16px;margin-bottom:10px;">
                                        <div style="font-size:12.5px;color:#475569;margin-bottom:10px;">
                                            <strong style="margin-right:6px;">1</strong> Sent immediately when the automation triggers.
                                        </div>
                                        <div style="display:flex;gap:14px;margin-bottom:10px;font-size:13px;">
                                            <label><input type="checkbox" class="msg-wa" checked> WhatsApp</label>
                                            <label><input type="checkbox" class="msg-email"> Email</label>
                                        </div>
                                        <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">WhatsApp Template</label>
                                        <input type="text" list="waTemplateOptions" class="na-input msg-tpl" placeholder="Type to search..." style="max-width:340px;">
                                    </div>
                                </div>
                                <button type="button" class="na-btn-outline" onclick="addMessageBlock()">+ Add Message</button>
                            </div>
                        </div>

                        <div class="na-split" style="margin-top:22px;padding-top:18px;border-top:1px solid #e2e8f0;">
                            <div>
                                <h4 style="margin:0 0 4px;font-size:14px;font-weight:700;">Sender Phone Number</h4>
                                <p style="margin:0;font-size:12px;color:#64748b;">Pick the first WhatsApp message's template to load its available sender numbers.</p>
                            </div>
                            <div>
                                <label style="display:block;font-size:12.5px;font-weight:600;margin-bottom:4px;">Sender Phone Number</label>
                                <input name="sender_phone" type="text" list="senderPhoneOptions" value="{{ old('sender_phone', $editMeta['sender_phone'] ?? '') }}" placeholder="Type to search..." class="na-input" style="max-width:340px;">
                            </div>
                        </div>
                    </div>

                    <datalist id="waTemplateOptions">
                        @foreach (($whatsappTemplates ?? []) as $wt)
                            <option value="{{ $wt }}">
                        @endforeach
                    </datalist>
                    <datalist id="senderPhoneOptions">
                        @foreach (($senderPhones ?? []) as $sp)
                            <option value="{{ $sp }}">
                        @endforeach
                    </datalist>

                    <div style="display:flex;gap:12px;align-items:center;">
                        <button type="submit" class="na-btn-primary">{{ $editing ? 'Save Automation' : 'Create Automation' }}</button>
                        <a href="{{ route('crm.organization.automations') }}" class="na-btn-outline" style="text-decoration:none;height:38px;">Cancel</a>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <script>
        function filterAutoCategory(cat, btn) {
            document.querySelectorAll('.na-cat-btn').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            document.querySelectorAll('#autoTemplateGrid .na-tpl-card').forEach(function (card) {
                card.style.display = (cat === 'all' || card.dataset.category === cat) ? 'block' : 'none';
            });
        }

        function addRuleRow(containerId) {
            const container = document.getElementById(containerId);
            const empty = document.getElementById('rulesEmptyMsg');
            if (empty) empty.style.display = 'none';
            const row = document.createElement('div');
            row.className = 'na-rule-row';
            row.innerHTML = '<input type="text" class="na-input rule-field" placeholder="Field (e.g. destination, tag)"><select class="na-select rule-op"><option value="equals">equals</option><option value="contains">contains</option><option value="added">just added</option></select><input type="text" class="na-input rule-val" placeholder="Value"><button type="button" class="na-btn-outline" onclick="this.parentElement.remove()">&times;</button>';
            container.appendChild(row);
        }

        function addMessageBlock() {
            const container = document.getElementById('messagesContainer');
            const idx = container.querySelectorAll('.msg-step-card').length + 1;
            const div = document.createElement('div');
            div.className = 'msg-step-card';
            div.style.cssText = 'border:1px solid #e2e8f0;border-radius:8px;padding:14px 16px;margin-bottom:10px;';
            div.innerHTML = '<div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:12.5px;color:#475569;"><span><strong style="margin-right:6px;">' + idx + '</strong> Sent after previous message.</span><button type="button" style="border:0;background:none;color:#dc2626;cursor:pointer;" onclick="this.closest(\'.msg-step-card\').remove()">Remove</button></div><div style="display:flex;gap:14px;margin-bottom:10px;font-size:13px;"><label><input type="checkbox" class="msg-wa" checked> WhatsApp</label><label><input type="checkbox" class="msg-email"> Email</label></div><input type="text" list="waTemplateOptions" class="na-input msg-tpl" placeholder="Type to search..." style="max-width:340px;">';
            container.appendChild(div);
        }

        function addCustomStep(kind) {
            const container = document.getElementById('stepsContainer');
            const idx = container.querySelectorAll('.step-item').length + 1;
            const div = document.createElement('div');
            div.className = 'step-item';
            div.style.cssText = 'border:1px solid #e2e8f0;border-radius:8px;padding:16px;margin-bottom:12px;';
            div.innerHTML = '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;"><div><span style="padding:2px 8px;border-radius:999px;background:#f1f5f9;font-size:11.5px;font-weight:700;margin-right:8px;">Step ' + idx + '</span><span style="padding:2px 8px;border-radius:4px;background:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:600;">' + kind + '</span></div><button type="button" class="na-btn-outline" onclick="this.closest(\'.step-item\').remove()">Delete</button></div><input type="text" class="na-input step-action" placeholder="' + kind + ' configuration" value="' + kind.toLowerCase() + '_step">';
            container.appendChild(div);
        }

        function serializeAutomationForm() {
            const rules = [];
            document.querySelectorAll('.na-rule-row').forEach(function (r) {
                rules.push({
                    field: r.querySelector('.rule-field')?.value || '',
                    op: r.querySelector('.rule-op')?.value || 'equals',
                    value: r.querySelector('.rule-val')?.value || ''
                });
            });
            const rulesEl = document.getElementById('rulesJsonInput');
            if (rulesEl) rulesEl.value = JSON.stringify(rules);

            const messages = [];
            document.querySelectorAll('.msg-step-card').forEach(function (m) {
                messages.push({
                    whatsapp: Boolean(m.querySelector('.msg-wa')?.checked),
                    email: Boolean(m.querySelector('.msg-email')?.checked),
                    template: m.querySelector('.msg-tpl')?.value || ''
                });
            });
            const msgEl = document.getElementById('messagesJsonInput');
            if (msgEl) msgEl.value = JSON.stringify(messages);

            const steps = [];
            document.querySelectorAll('.step-item').forEach(function (s) {
                steps.push({
                    action: s.querySelector('.step-action')?.value || '',
                    template: s.querySelector('.step-template')?.value || ''
                });
            });
            const stepEl = document.getElementById('stepsJsonInput');
            if (stepEl) stepEl.value = JSON.stringify(steps);
        }
    </script>
@endsection
