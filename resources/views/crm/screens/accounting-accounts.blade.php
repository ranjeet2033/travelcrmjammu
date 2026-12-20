@extends('layouts.travelcrm')

@section('title', 'Accounts')

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
<style>
  .acc-shell { display: flex; min-height: calc(100vh - 56px); background: #f8fafc; }
  .acc-sidebar { width: 190px; flex-shrink: 0; background: #fff; border-right: 1px solid #e2e8f0; padding: 14px 0; }
  .acc-sidebar-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #64748b; padding: 6px 16px; }
  .acc-tab { display: block; padding: 9px 16px; font-size: 13px; color: #475569; text-decoration: none; border-left: 3px solid transparent; transition: all .15s; }
  .acc-tab:hover { background: #f1f5f9; color: #0f172a; }
  .acc-tab.active { color: #2563eb; background: #eff6ff; border-left-color: #2563eb; font-weight: 600; }
  .acc-divider { height: 1px; background: #e2e8f0; margin: 10px 12px; }
  .acc-main { flex: 1; min-width: 0; padding: 20px 24px; }
  .acc-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; gap: 12px; flex-wrap: wrap; }
  .acc-title { font-size: 20px; font-weight: 700; color: #0f172a; margin: 0; }
  .acc-toolbar { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; position: relative; }
  .acc-search-box { display: flex; align-items: center; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 0 10px; height: 34px; min-width: 240px; }
  .acc-search-box input { border: none; outline: none; font-size: 13px; width: 100%; background: transparent; color: #0f172a; }
  .acc-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; }
  .acc-table { width: 100%; border-collapse: collapse; font-size: 13px; }
  .acc-table th { text-align: left; padding: 11px 14px; font-size: 12px; font-weight: 600; color: #334155; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
  .acc-table td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; color: #1e293b; }
  .acc-pill-blue { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11.5px; font-weight: 600; border: 1px solid #bfdbfe; background: #eff6ff; color: #2563eb; }
  .acc-pill-gray { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; border: 1px solid #cbd5e1; background: #f8fafc; color: #475569; }
  .btn-blue { display: inline-flex; align-items: center; gap: 6px; height: 34px; padding: 0 14px; font-size: 12.5px; font-weight: 600; border-radius: 6px; border: none; background: #2563eb; color: #fff; cursor: pointer; text-decoration: none; }
  .btn-outline { display: inline-flex; align-items: center; gap: 6px; height: 34px; padding: 0 12px; font-size: 12.5px; font-weight: 600; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; color: #334155; cursor: pointer; text-decoration: none; }
  .btn-danger { display: inline-flex; align-items: center; height: 30px; padding: 0 10px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid #fecaca; background: #fef2f2; color: #dc2626; cursor: pointer; }
  .acc-menu { position: relative; }
  .acc-menu-drop { display: none; position: absolute; right: 0; top: 38px; min-width: 190px; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 10px 15px -3px rgba(0,0,0,.1); z-index: 40; padding: 6px 0; }
  .acc-menu-drop.open { display: block; }
  .acc-menu-drop a { display: block; padding: 8px 14px; font-size: 13px; color: #1e293b; text-decoration: none; }
  .acc-menu-drop a:hover { background: #f1f5f9; }
  .acc-modal-backdrop { position: fixed; inset: 0; background: rgba(15,23,42,.5); display: none; align-items: center; justify-content: center; z-index: 1000; padding: 16px; }
  .acc-modal-backdrop.open { display: flex; }
  .acc-modal { background: #fff; border-radius: 10px; width: 100%; max-width: 660px; max-height: 92vh; overflow-y: auto; box-shadow: 0 20px 25px -5px rgba(0,0,0,.15); }
  .acc-modal-hd { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-bottom: 1px solid #e2e8f0; }
  .acc-modal-hd h3 { margin: 0; font-size: 16px; font-weight: 700; }
  .acc-modal-bd { padding: 18px 20px; }
  .acc-split { display: grid; grid-template-columns: 220px 1fr; gap: 18px; padding: 14px 0; border-bottom: 1px solid #e2e8f0; }
  .acc-field { margin-bottom: 12px; }
  .acc-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
  .acc-field input, .acc-field select, .acc-field textarea { width: 100%; padding: 8px 10px; font-size: 13px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; background: #fff; }
</style>
@endpush

@section('content')
@php
  $accounts = $accounts ?? collect();
  $allAccounts = $allAccounts ?? $accounts;
  $tab = $tab ?? 'all';
  $search = $search ?? '';
  $sidebarTabs = [
    'all' => 'All',
    'Company' => 'Company',
    'Tour Manager Account' => 'Tour Manager Account',
    'Direct Vendor' => 'Direct Vendor',
    'TT' => 'TT',
    'Cash Payment' => 'Cash Payment',
    'New' => 'New',
    'Credit Note' => 'Credit Note',
    'Company Account' => 'Company Account',
  ];
@endphp

<div class="acc-shell">
  <aside class="acc-sidebar">
    @foreach($sidebarTabs as $k => $lbl)
      <a href="{{ route('crm.accounting.accounts', ['tab' => $k, 'q' => $search]) }}"
         class="acc-tab {{ strcasecmp($tab, $k) === 0 ? 'active' : '' }}">{{ $lbl }}</a>
    @endforeach
    <div class="acc-divider"></div>
    <div class="acc-sidebar-title">Accounting</div>
    <a href="{{ route('crm.accounting.incoming-payments') }}" class="acc-tab">Incoming Payments</a>
    <a href="{{ route('crm.accounting.outgoing-payments') }}" class="acc-tab">Outgoing Payments</a>
    <a href="{{ route('crm.accounting.transactions') }}" class="acc-tab">Transactions</a>
    <a href="{{ route('crm.accounting.credit-consumption') }}" class="acc-tab">Credit Consumption</a>
  </aside>

  <main class="acc-main">
    @if(session('success', session('status')))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ session('success', session('status')) }}</div>
    @endif
    @if($errors->any())
      <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ $errors->first() }}</div>
    @endif

    <div class="acc-header">
      <h1 class="acc-title">Accounts</h1>
      <div class="acc-toolbar">
        <form method="GET" action="{{ route('crm.accounting.accounts') }}" class="acc-search-box">
          <input type="hidden" name="tab" value="{{ $tab }}">
          <span style="color:#94a3b8;margin-right:6px;">&#128269;</span>
          <input type="text" name="q" value="{{ $search }}" placeholder="Search...">
        </form>
        <a href="{{ route('crm.accounting.accounts.create') }}" class="btn-blue">+ Account</a>
        <button type="button" class="btn-outline" onclick="document.getElementById('addTransferModal').classList.add('open')">+ Transaction</button>
        <div class="acc-menu">
          <button type="button" class="btn-outline" onclick="document.getElementById('accMoreMenu').classList.toggle('open')">&#8942;</button>
          <div id="accMoreMenu" class="acc-menu-drop">
            <a href="{{ route('crm.accounting.accounts.merge') }}">Merge Duplicate Accounts</a>
            <a href="{{ route('crm.accounting.transactions') }}">View All Transactions</a>
          </div>
        </div>
      </div>
    </div>

    <div style="font-size:12px;color:#64748b;margin-bottom:10px;">
      Showing {{ $accounts->count() ? '1 - ' . $accounts->count() : '0' }} of {{ $accounts->count() }} Items
    </div>

    <div class="acc-card">
      <table class="acc-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Type</th>
            <th>Tags</th>
            <th style="text-align:right;">Assets</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($accounts as $acc)
            <tr>
              <td>
                <div style="font-weight:600;color:#0284c7;">{{ $acc->name }}</div>
                @if($acc->description)
                  <div style="font-size:11.5px;color:#64748b;margin-top:2px;">{{ $acc->description }}</div>
                @endif
                <div style="margin-top:4px;"><span class="acc-pill-gray">{{ $acc->currency ?: 'INR' }}</span></div>
              </td>
              <td>
                @if($acc->type)
                  <span class="acc-pill-blue">{{ $acc->type }}</span>
                @else
                  —
                @endif
              </td>
              <td>
                @if($acc->tags)
                  @foreach(array_filter(array_map('trim', explode(',', $acc->tags))) as $tag)
                    <span class="acc-pill-gray">{{ $tag }}</span>
                  @endforeach
                @endif
              </td>
              <td style="text-align:right;">
                @if((float) $acc->balance == 0.0)
                  <span style="color:#64748b;">n/a</span>
                @else
                  <div style="font-weight:700;color:{{ (float) $acc->balance < 0 ? '#dc2626' : '#0f172a' }};">
                    {{ (float) $acc->balance < 0 ? '- ' : '' }}{{ number_format(abs((float) $acc->balance), 2) }}
                  </div>
                  <div style="font-size:10px;color:#64748b;">{{ $acc->currency ?: 'INR' }}</div>
                @endif
              </td>
              <td style="text-align:right;white-space:nowrap;">
                @php
                  $accountPayload = [
                    'action' => route('crm.accounting.accounts.update', $acc),
                    'name' => $acc->name,
                    'type' => $acc->type,
                    'association' => $acc->association ?? 'company',
                    'currency' => $acc->currency ?? 'INR',
                    'balance' => (float) $acc->balance,
                    'account_number' => $acc->account_number ?? '',
                    'description' => $acc->description ?? '',
                    'tags' => $acc->tags ?? '',
                    'visibility' => $acc->visibility ?? 'everyone',
                    'is_active' => (bool) $acc->is_active,
                  ];
                @endphp
                <button type="button" class="btn-outline" style="height:30px;font-size:12px;"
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
            <tr><td colspan="5" style="text-align:center;padding:32px;color:#64748b;">No accounts found in this view.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Add Transaction(s) Modal -->
<div id="addTransferModal" class="acc-modal-backdrop">
  <div class="acc-modal">
    <div class="acc-modal-hd">
      <h3>Add Transaction(s)</h3>
      <button type="button" onclick="closeModal('addTransferModal')" style="border:none;background:none;font-size:18px;cursor:pointer;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.accounting.transactions.transfer') }}">
      @csrf
      <div class="acc-modal-bd">
        <div class="acc-split">
          <div>
            <div style="font-size:14px;font-weight:700;color:#0f172a;">&#8646; Accounts Involved</div>
            <div style="font-size:12px;color:#64748b;margin-top:4px;">Please provide the debit and credit accounts for this transaction.</div>
          </div>
          <div>
            <div class="acc-field">
              <label>Debit Account</label>
              <select name="debit_account_id" required>
                <option value="">Select Debit Account...</option>
                @foreach($allAccounts as $a)<option value="{{ $a->id }}">{{ $a->name }} ({{ $a->currency }})</option>@endforeach
              </select>
            </div>
            <div class="acc-field" style="margin-bottom:0;">
              <label>Credit Account</label>
              <select name="credit_account_id" required>
                <option value="">Select Credit Account...</option>
                @foreach($allAccounts as $a)<option value="{{ $a->id }}">{{ $a->name }} ({{ $a->currency }})</option>@endforeach
              </select>
            </div>
          </div>
        </div>

        <div class="acc-split" style="border-bottom:none;">
          <div>
            <div style="font-size:14px;font-weight:700;color:#0f172a;">Amount and Dates</div>
            <div style="font-size:12px;color:#64748b;margin-top:4px;">Please provide payment amount and the dates of payment along with other informations.</div>
          </div>
          <div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
              <div class="acc-field"><label>Amount</label><input type="number" step="0.01" min="0.01" name="amount" required></div>
              <div class="acc-field"><label>Paid on</label><input type="datetime-local" name="paid_on" value="{{ now()->format('Y-m-d\TH:i') }}"></div>
            </div>
            <div class="acc-field"><label>Details/Narration</label><input type="text" name="description" placeholder="TXN-123212-UPI"></div>
            <div class="acc-field"><label>Reference Id <span style="font-weight:400;color:#94a3b8;">(optional)</span></label><input type="text" name="reference_no" placeholder="Reference Id of the payment"></div>
          </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:8px;">
          <button type="submit" class="btn-blue">Save Details</button>
          <button type="button" class="btn-outline" onclick="closeModal('addTransferModal')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Edit Account Modal -->
<div id="editAccountModal" class="acc-modal-backdrop">
  <div class="acc-modal" style="max-width:520px;">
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
          <label>Account Type</label>
          <select name="type" id="eaType">
            @foreach(['Company Account', 'Tour Manager Account', 'Direct Vendor', 'TT', 'Cash Payment', 'New', 'Credit Note', 'company', 'bank', 'cash', 'upi', 'card'] as $tp)
              <option value="{{ $tp }}">{{ $tp }}</option>
            @endforeach
          </select>
        </div>
        <div class="acc-field"><label>Description</label><input type="text" name="description" id="eaDesc"></div>
        <div class="acc-field"><label>Tags (comma separated)</label><input type="text" name="tags" id="eaTags" placeholder="e.g. Trip Source, Employee"></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
          <div class="acc-field"><label>Currency</label><input type="text" name="currency" id="eaCurrency" maxlength="10" required></div>
          <div class="acc-field"><label>Balance</label><input type="number" step="0.01" name="balance" id="eaBalance"></div>
        </div>
        <div class="acc-field"><label><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" id="eaActive" style="width:auto;margin-right:6px;"> Active</label></div>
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
  document.getElementById('eaDesc').value = data.description || '';
  document.getElementById('eaTags').value = data.tags || '';
  document.getElementById('eaCurrency').value = data.currency;
  document.getElementById('eaBalance').value = data.balance;
  document.getElementById('eaActive').checked = data.is_active;
  document.getElementById('editAccountModal').classList.add('open');
}
</script>
@endpush
