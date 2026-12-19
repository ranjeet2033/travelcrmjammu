@extends('layouts.travelcrm')

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
<style>
  .acc-shell { display: flex; min-height: calc(100vh - 56px); background: #f8fafc; }
  .acc-sidebar { width: 170px; flex-shrink: 0; background: #fff; border-right: 1px solid #e2e8f0; padding: 14px 0; }
  .acc-sidebar-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #64748b; padding: 6px 16px; }
  .acc-tab { display: block; padding: 9px 16px; font-size: 13px; color: #475569; text-decoration: none; border-left: 3px solid transparent; }
  .acc-tab:hover { background: #f1f5f9; color: #0f172a; }
  .acc-tab.active { color: #2563eb; background: #eff6ff; border-left-color: #2563eb; font-weight: 600; }
  .acc-main { flex: 1; min-width: 0; padding: 20px 24px; }
  .acc-title { font-size: 20px; font-weight: 700; color: #0f172a; margin: 0 0 16px; }
  .acc-kpi-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 18px; }
  .acc-kpi { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; }
  .acc-kpi-lbl { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; }
  .acc-kpi-val { font-size: 22px; font-weight: 700; color: #0f172a; margin-top: 6px; }
  .acc-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
  .acc-table { width: 100%; border-collapse: collapse; font-size: 13px; }
  .acc-table th { text-align: left; padding: 11px 14px; font-size: 12px; font-weight: 600; color: #334155; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
  .acc-table td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; color: #1e293b; }
</style>
@endpush

@section('content')
@php
  $accounts = $accounts ?? collect();
  $creditTotal = $creditTotal ?? 0;
  $debitTotal = $debitTotal ?? 0;
@endphp
<div class="acc-shell">
  <aside class="acc-sidebar">
    <div class="acc-sidebar-title">Accounting</div>
    <a href="{{ route('crm.accounting.incoming-payments') }}" class="acc-tab">Incoming Payments</a>
    <a href="{{ route('crm.accounting.outgoing-payments') }}" class="acc-tab">Outgoing Payments</a>
    <a href="{{ route('crm.accounting.accounts') }}" class="acc-tab">Accounts</a>
    <a href="{{ route('crm.accounting.transactions') }}" class="acc-tab">Transactions</a>
    <a href="{{ route('crm.accounting.credit-consumption') }}" class="acc-tab active">Credit Consumption</a>
  </aside>

  <main class="acc-main">
    <h1 class="acc-title">Credit Consumption</h1>

    <div class="acc-kpi-grid">
      <div class="acc-kpi">
        <div class="acc-kpi-lbl">Total Credits Received</div>
        <div class="acc-kpi-val" style="color:#16a34a;">INR {{ number_format((float) $creditTotal, 2) }}</div>
      </div>
      <div class="acc-kpi">
        <div class="acc-kpi-lbl">Total Debits Consumed</div>
        <div class="acc-kpi-val" style="color:#dc2626;">INR {{ number_format((float) $debitTotal, 2) }}</div>
      </div>
      <div class="acc-kpi">
        <div class="acc-kpi-lbl">Net Available Balance</div>
        <div class="acc-kpi-val" style="color:#1d4ed8;">INR {{ number_format((float) ($creditTotal - $debitTotal), 2) }}</div>
      </div>
    </div>

    <div class="acc-card">
      <table class="acc-table">
        <thead>
          <tr>
            <th>Account</th>
            <th>Type</th>
            <th>Currency</th>
            <th>Current Balance</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($accounts as $acc)
            <tr>
              <td style="font-weight:600;">{{ $acc->name }}</td>
              <td>{{ ucfirst($acc->type) }}</td>
              <td>{{ $acc->currency }}</td>
              <td style="font-weight:700;color:#1d4ed8;">{{ number_format((float) $acc->balance, 2) }}</td>
              <td>{{ $acc->is_active ? 'Active' : 'Inactive' }}</td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;padding:32px;color:#64748b;">No accounts found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>
@endsection
