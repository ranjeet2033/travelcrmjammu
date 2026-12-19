@extends('layouts.travelcrm')

@section('title', 'Credit Consumption')

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
<style>
  .cc-shell { display: flex; min-height: calc(100vh - 56px); background: #f8fafc; }
  .cc-sidebar { width: 185px; flex-shrink: 0; background: #fff; border-right: 1px solid #e2e8f0; padding: 14px 0; }
  .cc-sidebar-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #64748b; padding: 6px 16px; }
  .cc-tab { display: block; padding: 9px 16px; font-size: 13px; color: #475569; text-decoration: none; border-left: 3px solid transparent; transition: all .15s; }
  .cc-tab:hover { background: #f1f5f9; color: #0f172a; }
  .cc-tab.active { color: #2563eb; background: #eff6ff; border-left-color: #2563eb; font-weight: 600; }
  .cc-divider { height: 1px; background: #e2e8f0; margin: 10px 12px; }
  .cc-main { flex: 1; min-width: 0; padding: 20px 24px; }
  .cc-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }
  .cc-title { font-size: 20px; font-weight: 700; color: #0f172a; margin: 0; }
  .cc-toolbar { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .cc-search-box { display: flex; align-items: center; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 0 10px; height: 34px; min-width: 240px; }
  .cc-search-box input { border: none; outline: none; font-size: 13px; width: 100%; background: transparent; color: #0f172a; }
  .cc-btn-outline { display: inline-flex; align-items: center; gap: 6px; height: 34px; padding: 0 12px; font-size: 12.5px; font-weight: 600; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; color: #334155; cursor: pointer; text-decoration: none; }
  .cc-btn-outline:hover { background: #f8fafc; border-color: #94a3b8; }
  .cc-btn-blue { display: inline-flex; align-items: center; gap: 6px; height: 34px; padding: 0 14px; font-size: 12.5px; font-weight: 600; border-radius: 6px; border: none; background: #2563eb; color: #fff; cursor: pointer; text-decoration: none; }
  .cc-kpi-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px 20px; margin-bottom: 16px; box-shadow: 0 1px 2px rgba(15,23,42,.03); }
  .cc-kpi-month { font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 12px; }
  .cc-kpi-row { display: flex; flex-wrap: wrap; gap: 28px; align-items: flex-start; }
  .cc-kpi-lbl { font-size: 12px; color: #64748b; font-weight: 600; }
  .cc-kpi-val { font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 4px; }
  .cc-kpi-sub { font-size: 11px; color: #64748b; margin-top: 2px; }
  .cc-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
  .cc-table { width: 100%; border-collapse: collapse; font-size: 13px; }
  .cc-table th { text-align: left; padding: 10px 14px; font-size: 12px; font-weight: 600; color: #334155; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
  .cc-table td { padding: 11px 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; color: #1e293b; }
  .cc-badge-green { display: inline-block; padding: 2px 9px; border-radius: 4px; font-size: 11.5px; font-weight: 600; background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
  .cc-badge-gray { display: inline-block; padding: 2px 9px; border-radius: 4px; font-size: 11.5px; font-weight: 600; background: #f8fafc; color: #475569; border: 1px solid #e2e8f0; }
  .cc-empty { text-align: center; padding: 56px 20px; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; }
  .cc-modal-backdrop { position: fixed; inset: 0; background: rgba(15,23,42,.5); display: none; align-items: center; justify-content: center; z-index: 1000; padding: 16px; }
  .cc-modal-backdrop.open { display: flex; }
  .cc-modal { background: #fff; border-radius: 10px; width: 100%; max-width: 500px; box-shadow: 0 20px 25px -5px rgba(0,0,0,.15); overflow: hidden; }
  .cc-modal-hd { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-bottom: 1px solid #e2e8f0; }
  .cc-modal-hd h3 { margin: 0; font-size: 16px; font-weight: 700; }
  .cc-modal-bd { padding: 18px 20px; }
  .cc-field { margin-bottom: 12px; }
  .cc-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
  .cc-field input, .cc-field select { width: 100%; padding: 8px 10px; font-size: 13px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
</style>
@endpush

@section('content')
@php
  $tab = $tab ?? 'all';
  $search = $search ?? '';
  $month = $month ?? now()->format('Y-m');
  $monthLabel = $monthLabel ?? now()->format('M Y');
  $monthRangeLabel = $monthRangeLabel ?? now()->startOfMonth()->format('D j M') . ' - ' . now()->endOfMonth()->format('D j M');
  $prevMonth = $prevMonth ?? now()->subMonth()->format('Y-m');
  $nextMonth = $nextMonth ?? now()->addMonth()->format('Y-m');
  $items = $items ?? collect();
  $stats = $stats ?? [
    'wallet_credits' => 183.25,
    'total_credits_used' => 0,
    'by_type' => ['ai_parsing_count' => 0, 'ai_parsing_credits' => 0, 'email_send_count' => 0, 'email_send_credits' => 0],
    'mail_parsing' => ['total' => 0, 'smart_skip' => 0, 'ai_processed' => 0, 'quotation_request' => 0, 'no_enquiry' => 0, 'avg_ai' => 0],
    'email_send' => ['sent' => 0, 'failed' => 0, 'pending' => 0, 'credits_used' => 0],
    'ai_agent' => ['credits_used' => 0],
    'trip_quote_parsing' => ['total' => 0, 'failed' => 0, 'parsed' => 0, 'credits_used' => 0],
    'ai_itinerary_builder' => ['total' => 0, 'quote_created' => 0, 'only_itinerary' => 0, 'failed' => 0, 'avg_ai' => 0, 'credits_used' => 0],
  ];

  $sidebarTabs = [
    'all' => 'All',
    'mail_parsing' => 'Mail Parsing',
    'email_send' => 'Email Send',
    'ai_agent' => 'AI Agent',
    'trip_quote_parsing' => 'Trip Quote Parsing',
    'ai_itinerary_builder' => 'AI Itinerary Builder',
  ];

  $pageTitles = [
    'all' => 'Credit Consumption',
    'mail_parsing' => 'Mail Parsing Usage',
    'email_send' => 'Email Send',
    'ai_agent' => 'Credit Consumption',
    'trip_quote_parsing' => 'Trip Quote Parsing Usage',
    'ai_itinerary_builder' => 'AI Itinerary Builder Usage',
  ];

  $searchPlaceholders = [
    'mail_parsing' => 'Search subject',
    'trip_quote_parsing' => 'Search by id, guest name',
    'ai_itinerary_builder' => 'Search by trip id and created by',
  ];
@endphp

<div class="cc-shell">
  <aside class="cc-sidebar">
    @foreach($sidebarTabs as $k => $lbl)
      <a href="{{ route('crm.accounting.credit-consumption', ['tab' => $k, 'month' => $month]) }}"
         class="cc-tab {{ $tab === $k ? 'active' : '' }}">{{ $lbl }}</a>
    @endforeach
    <div class="cc-divider"></div>
    <div class="cc-sidebar-title">Accounting</div>
    <a href="{{ route('crm.accounting.incoming-payments') }}" class="cc-tab">Incoming Payments</a>
    <a href="{{ route('crm.accounting.outgoing-payments') }}" class="cc-tab">Outgoing Payments</a>
    <a href="{{ route('crm.accounting.accounts') }}" class="cc-tab">Accounts</a>
    <a href="{{ route('crm.accounting.transactions') }}" class="cc-tab">Transactions</a>
  </aside>

  <main class="cc-main">
    @if(session('success'))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ session('success') }}</div>
    @endif

    <div class="cc-header">
      <h1 class="cc-title">{{ $pageTitles[$tab] ?? 'Credit Consumption' }}</h1>
      <div class="cc-toolbar">
        @if(isset($searchPlaceholders[$tab]))
          <form method="GET" action="{{ route('crm.accounting.credit-consumption') }}" class="cc-search-box">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="hidden" name="month" value="{{ $month }}">
            <span style="color:#94a3b8;margin-right:6px;">&#128269;</span>
            <input type="text" name="q" value="{{ $search }}" placeholder="{{ $searchPlaceholders[$tab] }}">
          </form>
        @endif

        <a href="{{ route('crm.accounting.credit-consumption', ['tab' => $tab, 'month' => $prevMonth, 'q' => $search]) }}" class="cc-btn-outline">&lsaquo;</a>
        <span class="cc-btn-outline" style="cursor:default;">{{ $monthLabel }}</span>
        <a href="{{ route('crm.accounting.credit-consumption', ['tab' => $tab, 'month' => $nextMonth, 'q' => $search]) }}" class="cc-btn-outline">&rsaquo;</a>

        @if($tab === 'mail_parsing')
          <a href="{{ route('crm.trips.mail-messages') }}" class="cc-btn-outline">&#9993; Mails</a>
        @endif
        <button type="button" class="cc-btn-outline" onclick="document.getElementById('topupModal').classList.add('open')">Top Up</button>
        <button type="button" class="cc-btn-blue" onclick="document.getElementById('logUsageModal').classList.add('open')">+ Log Usage</button>
      </div>
    </div>

    {{-- KPI Card per Tab --}}
    <div class="cc-kpi-card">
      <div class="cc-kpi-month">
        {{ in_array($tab, ['mail_parsing', 'trip_quote_parsing'], true) ? $monthRangeLabel : $monthLabel }}
      </div>

      @if($tab === 'all')
        <div class="cc-kpi-row">
          <div>
            <div class="cc-kpi-lbl">Wallet Credits</div>
            <div class="cc-kpi-val">{{ number_format($stats['wallet_credits'], 2) }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Credits Used</div>
            <div class="cc-kpi-val">{{ number_format($stats['total_credits_used'], 2) }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">AI Parsing ({{ $stats['by_type']['ai_parsing_count'] }})</div>
            <div class="cc-kpi-val">{{ number_format($stats['by_type']['ai_parsing_credits'], 2) }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Email Send ({{ $stats['by_type']['email_send_count'] }})</div>
            <div class="cc-kpi-val">{{ number_format($stats['by_type']['email_send_credits'], 2) }}</div>
          </div>
        </div>
      @elseif($tab === 'mail_parsing')
        <div class="cc-kpi-row">
          <div>
            <div class="cc-kpi-lbl">Total</div>
            <div class="cc-kpi-val">{{ $stats['mail_parsing']['total'] }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Smart Skip</div>
            <div class="cc-kpi-val">{{ $stats['mail_parsing']['smart_skip'] }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl" style="color:#16a34a;">AI Processed</div>
            <div class="cc-kpi-val">{{ $stats['mail_parsing']['ai_processed'] }}</div>
            <div class="cc-kpi-sub">Quotation Request: {{ $stats['mail_parsing']['quotation_request'] }} &bull; No Enquiry Found: {{ $stats['mail_parsing']['no_enquiry'] }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Avg. AI</div>
            <div class="cc-kpi-val">{{ number_format($stats['mail_parsing']['avg_ai'], 2) }} <span style="font-size:12px;color:#64748b;font-weight:400;">Credits</span></div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Wallet Credits</div>
            <div class="cc-kpi-val">{{ number_format($stats['wallet_credits'], 2) }}</div>
          </div>
        </div>
      @elseif($tab === 'email_send')
        <div class="cc-kpi-row">
          <div>
            <div class="cc-kpi-lbl">Wallet Credits</div>
            <div class="cc-kpi-val">{{ number_format($stats['wallet_credits'], 2) }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Emails Sent</div>
            <div class="cc-kpi-val">{{ $stats['email_send']['sent'] }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Failed</div>
            <div class="cc-kpi-val">{{ $stats['email_send']['failed'] }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Pending</div>
            <div class="cc-kpi-val">{{ $stats['email_send']['pending'] }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Credits Used</div>
            <div class="cc-kpi-val">{{ number_format($stats['email_send']['credits_used'], 2) }}</div>
          </div>
        </div>
      @elseif($tab === 'ai_agent')
        <div class="cc-kpi-row">
          <div>
            <div class="cc-kpi-lbl">Wallet Credits</div>
            <div class="cc-kpi-val">{{ number_format($stats['wallet_credits'], 2) }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Credits Used</div>
            <div class="cc-kpi-val">{{ number_format($stats['ai_agent']['credits_used'], 2) }}</div>
          </div>
        </div>
      @elseif($tab === 'trip_quote_parsing')
        <div class="cc-kpi-row">
          <div>
            <div class="cc-kpi-lbl">Wallet Credits</div>
            <div class="cc-kpi-val">{{ number_format($stats['wallet_credits'], 2) }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Total</div>
            <div class="cc-kpi-val">{{ $stats['trip_quote_parsing']['total'] }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Total Failed</div>
            <div class="cc-kpi-val">{{ $stats['trip_quote_parsing']['failed'] }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Total Parsed</div>
            <div class="cc-kpi-val">{{ $stats['trip_quote_parsing']['parsed'] }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Credit Used</div>
            <div class="cc-kpi-val">{{ number_format($stats['trip_quote_parsing']['credits_used'], 2) }}</div>
          </div>
        </div>
      @elseif($tab === 'ai_itinerary_builder')
        <div class="cc-kpi-row">
          <div>
            <div class="cc-kpi-lbl">Wallet Credits</div>
            <div class="cc-kpi-val">{{ number_format($stats['wallet_credits'], 2) }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Total</div>
            <div class="cc-kpi-val">{{ $stats['ai_itinerary_builder']['total'] }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Quote Created</div>
            <div class="cc-kpi-val">{{ $stats['ai_itinerary_builder']['quote_created'] }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Only Itinerary Build</div>
            <div class="cc-kpi-val">{{ $stats['ai_itinerary_builder']['only_itinerary'] }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Failed</div>
            <div class="cc-kpi-val">{{ $stats['ai_itinerary_builder']['failed'] }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Avg. AI</div>
            <div class="cc-kpi-val">{{ number_format($stats['ai_itinerary_builder']['avg_ai'], 2) }}</div>
          </div>
          <div>
            <div class="cc-kpi-lbl">Credits Used</div>
            <div class="cc-kpi-val">{{ number_format($stats['ai_itinerary_builder']['credits_used'], 2) }}</div>
          </div>
        </div>
      @endif
    </div>

    <div style="font-size:12px;color:#64748b;margin-bottom:10px;">
      Showing {{ $items->count() ? '1 - ' . $items->count() : '0' }} of {{ $items->count() }} Items
    </div>

    @if($items->isEmpty())
      <div class="cc-empty">
        <div style="font-size:26px;color:#64748b;margin-bottom:8px;">&#9432;</div>
        <div style="font-size:15px;color:#334155;font-weight:500;margin-bottom:14px;">No results matched your search.</div>
        <a href="{{ route('crm.accounting.credit-consumption', ['tab' => $tab, 'month' => $month]) }}" class="cc-btn-outline" style="color:#2563eb;">
          &#8635; Refresh Results
        </a>
      </div>
    @else
      <div class="cc-card">
        <table class="cc-table">
          <thead>
            @if($tab === 'mail_parsing')
              <tr><th>From</th><th>Subject</th><th>Mailbox</th><th>Status</th><th>Classification</th><th>Credits</th><th>Processed</th></tr>
            @elseif($tab === 'email_send')
              <tr><th>Status</th><th>Subject</th><th>Mailbox</th><th>Credits</th><th>When</th></tr>
            @else
              <tr><th>Type</th><th>Detail</th><th>Status</th><th>Credits</th><th>When</th></tr>
            @endif
          </thead>
          <tbody>
            @foreach($items as $row)
              @if($tab === 'mail_parsing')
                <tr>
                  <td>{{ $row['sender_or_sub'] ?: '—' }}</td>
                  <td style="font-weight:600;color:#0f172a;">{{ $row['title'] }}</td>
                  <td style="color:#475569;">{{ $row['mailbox'] ?: '—' }}</td>
                  <td>
                    <span class="{{ $row['status'] === 'Quotation Request' ? 'cc-badge-green' : 'cc-badge-gray' }}">{{ $row['status'] }}</span>
                  </td>
                  <td>{{ $row['classification'] ?: '—' }}</td>
                  <td>{{ number_format($row['credits'], 3) }}</td>
                  <td style="color:#64748b;">{{ $row['created_at']?->diffForHumans() }}</td>
                </tr>
              @elseif($tab === 'email_send')
                <tr>
                  <td><span class="cc-badge-green">{{ $row['status'] }}</span></td>
                  <td style="font-weight:600;color:#0f172a;">{{ $row['title'] }}</td>
                  <td style="color:#475569;">{{ $row['mailbox'] ?: $row['sender_or_sub'] ?: '—' }}</td>
                  <td>{{ number_format($row['credits'], 2) }}</td>
                  <td style="color:#64748b;">{{ $row['created_at']?->diffForHumans() }}</td>
                </tr>
              @else
                <tr>
                  <td>{{ $row['type_label'] }}</td>
                  <td>
                    <div style="font-weight:600;color:#0f172a;">{{ $row['title'] }}</div>
                    @if($row['sender_or_sub'])<div style="font-size:11.5px;color:#64748b;">{{ $row['sender_or_sub'] }}</div>@endif
                  </td>
                  <td><span class="cc-badge-gray">{{ $row['status'] }}</span></td>
                  <td>{{ number_format($row['credits'], 2) }}</td>
                  <td style="color:#64748b;">{{ $row['created_at']?->diffForHumans() }}</td>
                </tr>
              @endif
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </main>
</div>

<!-- Log Usage Modal -->
<div id="logUsageModal" class="cc-modal-backdrop">
  <div class="cc-modal">
    <div class="cc-modal-hd">
      <h3>Log Credit Usage</h3>
      <button type="button" onclick="this.closest('.cc-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.accounting.credit-consumption.store') }}">
      @csrf
      <div class="cc-modal-bd">
        <div class="cc-field">
          <label>Module Type *</label>
          <select name="type" required>
            <option value="mail_parsing" @selected($tab === 'mail_parsing')>Mail Parsing</option>
            <option value="email_send" @selected($tab === 'email_send')>Email Send</option>
            <option value="ai_agent" @selected($tab === 'ai_agent')>AI Agent</option>
            <option value="trip_quote_parsing" @selected($tab === 'trip_quote_parsing')>Trip Quote Parsing</option>
            <option value="ai_itinerary_builder" @selected($tab === 'ai_itinerary_builder')>AI Itinerary Builder</option>
          </select>
        </div>
        <div class="cc-field"><label>Subject / Detail *</label><input type="text" name="title" placeholder="e.g. SEM-91296 | 4N/5D | Kashmir" required></div>
        <div class="cc-field"><label>From / Guest / Sender</label><input type="text" name="from" placeholder="e.g. Pratyush Bhatnagar"></div>
        <div class="cc-field"><label>Mailbox / Trip ID</label><input type="text" name="mailbox" placeholder="e.g. leadstacmecorp@gmail.com"></div>
        <div class="cc-field">
          <label>Status *</label>
          <input type="text" name="status" value="{{ $tab === 'email_send' ? 'Sent' : ($tab === 'mail_parsing' ? 'Quotation Request' : 'Parsed') }}" required>
        </div>
        <div class="cc-field"><label>Classification</label><input type="text" name="classification" placeholder="e.g. Quotation Request"></div>
        <div class="cc-field"><label>Credits Used *</label><input type="number" step="0.01" min="0" name="credits" value="0.20" required></div>
        <div style="display:flex;gap:10px;margin-top:14px;">
          <button type="submit" class="cc-btn-blue">Save Usage</button>
          <button type="button" class="cc-btn-outline" onclick="this.closest('.cc-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Top Up Wallet Modal -->
<div id="topupModal" class="cc-modal-backdrop">
  <div class="cc-modal" style="max-width:400px;">
    <div class="cc-modal-hd">
      <h3>Top Up Wallet Credits</h3>
      <button type="button" onclick="this.closest('.cc-modal-backdrop').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.accounting.credit-consumption.topup') }}">
      @csrf
      <div class="cc-modal-bd">
        <div class="cc-field"><label>Credits to Add *</label><input type="number" step="0.01" min="1" name="amount" value="100" required></div>
        <div style="display:flex;gap:10px;margin-top:14px;">
          <button type="submit" class="cc-btn-blue">Add Credits</button>
          <button type="button" class="cc-btn-outline" onclick="this.closest('.cc-modal-backdrop').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
