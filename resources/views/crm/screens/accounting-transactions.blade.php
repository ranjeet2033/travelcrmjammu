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
  .acc-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; gap: 12px; flex-wrap: wrap; }
  .acc-title { font-size: 20px; font-weight: 700; color: #0f172a; margin: 0; }
  .acc-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
  .acc-table { width: 100%; border-collapse: collapse; font-size: 13px; }
  .acc-table th { text-align: left; padding: 11px 14px; font-size: 12px; font-weight: 600; color: #334155; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
  .acc-table td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; color: #1e293b; }
  .btn-blue { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; font-size: 12px; font-weight: 600; border-radius: 6px; border: none; background: #2563eb; color: #fff; cursor: pointer; }
  .btn-outline { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; color: #334155; cursor: pointer; text-decoration: none; }
  .acc-modal-backdrop { position: fixed; inset: 0; background: rgba(15,23,42,.5); display: none; align-items: center; justify-content: center; z-index: 1000; padding: 16px; }
  .acc-modal-backdrop.open { display: flex; }
  .acc-modal { background: #fff; border-radius: 10px; width: 100%; max-width: 480px; box-shadow: 0 20px 25px -5px rgba(0,0,0,.15); overflow: hidden; }
  .acc-modal-hd { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-bottom: 1px solid #e2e8f0; }
  .acc-modal-hd h3 { margin: 0; font-size: 16px; font-weight: 700; }
  .acc-modal-bd { padding: 18px 20px; }
  .acc-field { margin-bottom: 12px; }
  .acc-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
  .acc-field input, .acc-field select { width: 100%; padding: 8px 10px; font-size: 13px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
</style>
@endpush

@section('content')
@php
  $transactions = $transactions ?? collect();
  $accounts = $accounts ?? collect();
  $type = $type ?? '';
@endphp
<div class="acc-shell">
  <aside class="acc-sidebar">
    <div class="acc-sidebar-title">Accounting</div>
    <a href="{{ route('crm.accounting.incoming-payments') }}" class="acc-tab">Incoming Payments</a>
    <a href="{{ route('crm.accounting.outgoing-payments') }}" class="acc-tab">Outgoing Payments</a>
    <a href="{{ route('crm.accounting.accounts') }}" class="acc-tab">Accounts</a>
    <a href="{{ route('crm.accounting.transactions') }}" class="acc-tab active">Transactions</a>
    <a href="{{ route('crm.accounting.credit-consumption') }}" class="acc-tab">Credit Consumption</a>
  </aside>

  <main class="acc-main">
    @if(session('success', session('status')))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">
        {{ session('success', session('status')) }}
      </div>
    @endif

    <div class="acc-header">
      <h1 class="acc-title">Transactions</h1>
      <div style="display:flex;gap:8px;align-items:center;">
        <a href="{{ route('crm.accounting.transactions') }}" class="btn-outline" style="{{ !$type ? 'background:#eff6ff;color:#2563eb;border-color:#93c5fd;' : '' }}">All</a>
        <a href="{{ route('crm.accounting.transactions', ['type' => 'credit']) }}" class="btn-outline" style="{{ $type === 'credit' ? 'background:#f0fdf4;color:#16a34a;border-color:#86efac;' : '' }}">Credits</a>
        <a href="{{ route('crm.accounting.transactions', ['type' => 'debit']) }}" class="btn-outline" style="{{ $type === 'debit' ? 'background:#fef2f2;color:#dc2626;border-color:#fecaca;' : '' }}">Debits</a>
        <button type="button" class="btn-blue" onclick="document.getElementById('addTxnModal').classList.add('open')">+ Add Transaction</button>
      </div>
    </div>

    <div class="acc-card">
      <table class="acc-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Account</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Description</th>
            <th>Reference</th>
          </tr>
        </thead>
        <tbody>
          @forelse($transactions as $txn)
            <tr>
              <td>{{ ($txn->transaction_date ?? $txn->created_at)?->format('d M, Y') ?? '—' }}</td>
              <td style="font-weight:600;">{{ $txn->account ? $txn->account->name : '—' }}</td>
              <td>
                <span style="padding:2px 8px;border-radius:4px;font-size:11px;font-weight:600;{{ $txn->type === 'credit' ? 'background:#f0fdf4;color:#16a34a;' : 'background:#fef2f2;color:#dc2626;' }}">
                  {{ strtoupper($txn->type) }}
                </span>
              </td>
              <td style="font-weight:700;color:{{ $txn->type === 'credit' ? '#16a34a' : '#dc2626' }};">
                {{ $txn->type === 'credit' ? '+' : '-' }}{{ number_format((float) $txn->amount, 2) }}
              </td>
              <td>{{ $txn->description ?: '—' }}</td>
              <td style="color:#64748b;">{{ $txn->reference_no ?: '—' }}</td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;padding:32px;color:#64748b;">No transactions recorded yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>

<div id="addTxnModal" class="acc-modal-backdrop">
  <div class="acc-modal">
    <div class="acc-modal-hd">
      <h3>Record Transaction</h3>
      <button type="button" onclick="document.getElementById('addTxnModal').classList.remove('open')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.accounting.transactions.store') }}">
      @csrf
      <div class="acc-modal-bd">
        <div class="acc-field">
          <label>Account</label>
          <select name="account_id" required>
            @foreach($accounts as $acc)
              <option value="{{ $acc->id }}">{{ $acc->name }} ({{ $acc->currency }})</option>
            @endforeach
          </select>
        </div>
        <div class="acc-field">
          <label>Type</label>
          <select name="type" required>
            <option value="credit">Credit (+)</option>
            <option value="debit">Debit (-)</option>
          </select>
        </div>
        <div class="acc-field"><label>Amount</label><input type="number" step="0.01" min="0.01" name="amount" required></div>
        <div class="acc-field"><label>Description</label><input type="text" name="description" placeholder="Transaction description"></div>
        <div class="acc-field"><label>Reference No</label><input type="text" name="reference_no" placeholder="Optional reference"></div>
        <div style="display:flex;gap:10px;margin-top:14px;">
          <button type="submit" class="btn-blue">Save Transaction</button>
          <button type="button" class="btn-outline" onclick="document.getElementById('addTxnModal').classList.remove('open')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
