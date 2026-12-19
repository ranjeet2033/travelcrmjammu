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
  .acc-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; gap: 12px; }
  .acc-title { font-size: 20px; font-weight: 700; color: #0f172a; margin: 0; }
  .acc-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
  .acc-table { width: 100%; border-collapse: collapse; font-size: 13px; }
  .acc-table th { text-align: left; padding: 11px 14px; font-size: 12px; font-weight: 600; color: #334155; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
  .acc-table td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; color: #1e293b; }
  .btn-blue { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; font-size: 12px; font-weight: 600; border-radius: 6px; border: none; background: #2563eb; color: #fff; cursor: pointer; }
  .btn-outline { display: inline-flex; align-items: center; gap: 6px; padding: 5px 10px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; color: #334155; cursor: pointer; }
  .btn-danger { display: inline-flex; align-items: center; padding: 5px 10px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid #fecaca; background: #fef2f2; color: #dc2626; cursor: pointer; }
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
  $accounts = $accounts ?? collect();
@endphp
<div class="acc-shell">
  <aside class="acc-sidebar">
    <div class="acc-sidebar-title">Accounting</div>
    <a href="{{ route('crm.accounting.incoming-payments') }}" class="acc-tab">Incoming Payments</a>
    <a href="{{ route('crm.accounting.outgoing-payments') }}" class="acc-tab">Outgoing Payments</a>
    <a href="{{ route('crm.accounting.accounts') }}" class="acc-tab active">Accounts</a>
    <a href="{{ route('crm.accounting.transactions') }}" class="acc-tab">Transactions</a>
    <a href="{{ route('crm.accounting.credit-consumption') }}" class="acc-tab">Credit Consumption</a>
  </aside>

  <main class="acc-main">
    @if(session('success'))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">
        {{ session('success') }}
      </div>
    @endif
    @if($errors->any())
      <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">
        {{ $errors->first() }}
      </div>
    @endif

    <div class="acc-header">
      <div>
        <h1 class="acc-title">Accounts</h1>
        <div style="font-size:12px;color:#64748b;margin-top:2px;">Total Balance across {{ $accounts->count() }} accounts: <strong>INR {{ number_format($accounts->sum('balance'), 2) }}</strong></div>
      </div>
      <button type="button" class="btn-blue" onclick="document.getElementById('addAccountModal').classList.add('open')">+ New Account</button>
    </div>

    <div class="acc-card">
      <table class="acc-table">
        <thead>
          <tr>
            <th>Account Name</th>
            <th>Type</th>
            <th>Account Number</th>
            <th>Currency</th>
            <th>Balance</th>
            <th>Status</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($accounts as $acc)
            <tr>
              <td style="font-weight:600;color:#0f172a;">{{ $acc->name }}</td>
              <td>{{ ucfirst($acc->type) }}</td>
              <td>{{ $acc->account_number ?: '—' }}</td>
              <td>{{ $acc->currency }}</td>
              <td style="font-weight:700;color:#1d4ed8;">{{ number_format((float) $acc->balance, 2) }}</td>
              <td>
                <span style="padding:2px 8px;border-radius:4px;font-size:11px;font-weight:600;{{ $acc->is_active ? 'background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;' : 'background:#f1f5f9;color:#64748b;' }}">
                  {{ $acc->is_active ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td style="text-align:right;white-space:nowrap;">
                @php
                  $accountPayload = [
                    'action' => route('crm.accounting.accounts.update', $acc),
                    'name' => $acc->name,
                    'type' => $acc->type,
                    'currency' => $acc->currency,
                    'balance' => (float) $acc->balance,
                    'account_number' => $acc->account_number ?? '',
                    'is_active' => (bool) $acc->is_active,
                  ];
                @endphp
                <button type="button" class="btn-outline"
                  data-payload="{{ json_encode($accountPayload) }}"
                  onclick="openEditAccount(JSON.parse(this.dataset.payload))">Edit</button>
                <form method="POST" action="{{ route('crm.accounting.accounts.destroy', $acc) }}" style="display:inline;" onsubmit="return confirm('Delete this account?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="7" style="text-align:center;padding:32px;color:#64748b;">No accounts configured yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Add Account Modal -->
<div id="addAccountModal" class="acc-modal-backdrop">
  <div class="acc-modal">
    <div class="acc-modal-hd">
      <h3>Create Account</h3>
      <button type="button" onclick="closeModal('addAccountModal')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.accounting.accounts.store') }}">
      @csrf
      <div class="acc-modal-bd">
        <div class="acc-field"><label>Account Name</label><input type="text" name="name" placeholder="e.g. ICIC - 1234" required></div>
        <div class="acc-field">
          <label>Type</label>
          <select name="type">
            <option value="bank">Bank</option>
            <option value="cash">Cash</option>
            <option value="upi">UPI / Wallet</option>
            <option value="card">Card</option>
          </select>
        </div>
        <div class="acc-field"><label>Account Number</label><input type="text" name="account_number" placeholder="Optional"></div>
        <div class="acc-field"><label>Currency</label><input type="text" name="currency" value="INR" maxlength="8" required></div>
        <div class="acc-field"><label>Opening Balance</label><input type="number" step="0.01" name="balance" value="0"></div>
        <div style="display:flex;gap:10px;margin-top:14px;">
          <button type="submit" class="btn-blue">Save Account</button>
          <button type="button" class="btn-outline" onclick="closeModal('addAccountModal')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Edit Account Modal -->
<div id="editAccountModal" class="acc-modal-backdrop">
  <div class="acc-modal">
    <div class="acc-modal-hd">
      <h3>Edit Account</h3>
      <button type="button" onclick="closeModal('editAccountModal')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form id="editAccountForm" method="POST">
      @csrf
      @method('PUT')
      <div class="acc-modal-bd">
        <div class="acc-field"><label>Account Name</label><input type="text" name="name" id="eaName" required></div>
        <div class="acc-field">
          <label>Type</label>
          <select name="type" id="eaType">
            <option value="bank">Bank</option>
            <option value="cash">Cash</option>
            <option value="upi">UPI / Wallet</option>
            <option value="card">Card</option>
          </select>
        </div>
        <div class="acc-field"><label>Account Number</label><input type="text" name="account_number" id="eaNumber"></div>
        <div class="acc-field"><label>Currency</label><input type="text" name="currency" id="eaCurrency" maxlength="8" required></div>
        <div class="acc-field"><label>Balance</label><input type="number" step="0.01" name="balance" id="eaBalance"></div>
        <div class="acc-field">
          <label><input type="checkbox" name="is_active" value="1" id="eaActive" style="width:auto;margin-right:6px;"> Active</label>
        </div>
        <div style="display:flex;gap:10px;margin-top:14px;">
          <button type="submit" class="btn-blue">Update Account</button>
          <button type="button" class="btn-outline" onclick="closeModal('editAccountModal')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
function openEditAccount(data) {
  document.getElementById('editAccountForm').action = data.action;
  document.getElementById('eaName').value = data.name;
  document.getElementById('eaType').value = data.type;
  document.getElementById('eaNumber').value = data.account_number;
  document.getElementById('eaCurrency').value = data.currency;
  document.getElementById('eaBalance').value = data.balance;
  document.getElementById('eaActive').checked = data.is_active;
  document.getElementById('editAccountModal').classList.add('open');
}
</script>
@endpush
