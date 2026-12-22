@extends('layouts.travelcrm')

@section('title', 'New Account')

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
<style>
  .na-page { min-height: calc(100vh - 96px); background: #f8fafc; }
  .na-topbar { display: flex; align-items: center; gap: 14px; padding: 14px 28px; background: #fff; border-bottom: 1px solid #e2e8f0; }
  .na-wrap { max-width: 960px; margin: 28px auto 48px; padding: 0 20px; }
  .na-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 26px 30px; box-shadow: 0 1px 3px rgba(15,23,42,.04); }
  .na-assoc-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin: 18px 0 24px; }
  @media (max-width: 800px) { .na-assoc-grid { grid-template-columns: 1fr; } }
  .na-radio-card { border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px 16px; cursor: pointer; display: flex; gap: 10px; align-items: flex-start; transition: all .15s; }
  .na-radio-card.selected { border-color: #3b82f6; background: #eff6ff; }
  .na-split { display: grid; grid-template-columns: 240px 1fr; gap: 24px; padding: 18px 0; border-bottom: 1px solid #e2e8f0; }
  .na-split:last-of-type { border-bottom: none; }
  .na-field { margin-bottom: 12px; }
  .na-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
  .na-field input, .na-field select { width: 100%; height: 36px; padding: 0 10px; font-size: 13px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; box-sizing: border-box; }
  .na-btn-blue { display: inline-flex; align-items: center; gap: 6px; height: 36px; padding: 0 16px; font-size: 13px; font-weight: 600; border-radius: 6px; border: none; background: #2563eb; color: #fff; cursor: pointer; text-decoration: none; }
  .na-btn-outline { display: inline-flex; align-items: center; gap: 6px; height: 36px; padding: 0 14px; font-size: 13px; font-weight: 600; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; color: #334155; cursor: pointer; text-decoration: none; }
</style>
@endpush

@section('content')
<div class="na-page">
  <div class="na-topbar">
    <a href="{{ route('crm.accounting.accounts') }}" style="font-size:16px;font-weight:700;color:#0f172a;text-decoration:none;">&larr; New Account</a>
    <span style="font-size:13px;color:#64748b;">Accounting Accounts &rsaquo; New</span>
  </div>

  <div class="na-wrap">
    @if(session('success'))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('crm.accounting.accounts.store') }}">
      @csrf
      <input type="hidden" name="add_more" id="naAddMore" value="0">

      {{-- Step 1: Account Association --}}
      <div id="step1Card" class="na-card">
        <h2 style="margin:0 0 6px;font-size:18px;font-weight:700;">Account Association</h2>
        <div style="font-size:13px;color:#64748b;">Please select the entity type to attach the account.</div>

        <div class="na-assoc-grid">
          <label class="na-radio-card selected" onclick="selectAssoc(this, 'company', 'Add Company Account')">
            <input type="radio" name="association" value="company" checked style="margin-top:3px;">
            <div>
              <div style="font-weight:700;font-size:13.5px;color:#0f172a;">Company Account</div>
              <div style="font-size:12px;color:#64748b;margin-top:4px;">Create company account to manage the company wide transactions or restricted transactions.</div>
            </div>
          </label>
          <label class="na-radio-card" onclick="selectAssoc(this, 'employee', 'Add Employee / User Account')">
            <input type="radio" name="association" value="employee" style="margin-top:3px;">
            <div>
              <div style="font-weight:700;font-size:13.5px;color:#0f172a;">Employee / User Account</div>
              <div style="font-size:12px;color:#64748b;margin-top:4px;">Create employee/user account to hold the user specific accounting e.g. salary accounts, team lead accounts etc</div>
            </div>
          </label>
          <label class="na-radio-card" onclick="selectAssoc(this, 'third_party', 'Add Third Party Account')">
            <input type="radio" name="association" value="third_party" style="margin-top:3px;">
            <div>
              <div style="font-weight:700;font-size:13.5px;color:#0f172a;">Third Party Account</div>
              <div style="font-size:12px;color:#64748b;margin-top:4px;">Create accounts for third parties e.g. Travel Expense, ISP etc. to manage expenses and other transactions</div>
            </div>
          </label>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:14px;border-top:1px solid #e2e8f0;">
          <a href="{{ route('crm.accounting.accounts') }}" class="na-btn-outline">Cancel</a>
          <button type="button" class="na-btn-blue" onclick="goToStep2()">Next: Add Account Details &rsaquo;</button>
        </div>
      </div>

      {{-- Step 2: Account Details --}}
      <div id="step2Card" class="na-card" style="display:none;">
        <h2 id="step2Title" style="margin:0 0 14px;font-size:17px;font-weight:700;color:#0284c7;">Add Company Account</h2>

        <div class="na-split">
          <div>
            <div style="font-size:14px;font-weight:700;color:#0f172a;">Basic Information</div>
            <div style="font-size:12px;color:#64748b;margin-top:4px;">Please provide basic identity information for the account like name and description.</div>
          </div>
          <div>
            <div class="na-field"><label>Name</label><input type="text" name="name" placeholder="Credit Account X-8944" required></div>
            <div class="na-field"><label>Description <span style="font-weight:400;color:#94a3b8;">(optional)</span></label><input type="text" name="description" placeholder="This account should only hold credit transactions"></div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;">
              <div class="na-field">
                <label>Account Type</label>
                <select name="type" required>
                  @foreach(['Company Account', 'Tour Manager Account', 'Direct Vendor', 'TT', 'Cash Payment', 'New', 'Credit Note', 'company'] as $tp)
                    <option value="{{ $tp }}">{{ $tp }}</option>
                  @endforeach
                </select>
              </div>
              <div class="na-field">
                <label>Currency/Asset <span style="font-weight:400;color:#94a3b8;">(optional)</span></label>
                <select name="currency">
                  <option value="INR">INR</option>
                  <option value="USD">USD</option>
                  <option value="EUR">EUR</option>
                  <option value="AED">AED</option>
                </select>
              </div>
              <div class="na-field"><label>Opening Balance <span style="font-weight:400;color:#94a3b8;">(optional)</span></label><input type="number" step="0.01" name="balance" value="0" placeholder="0.00"></div>
              <div class="na-field"><label>Assign Tags <span style="font-weight:400;color:#94a3b8;">(optional)</span></label><input type="text" name="tags" placeholder="e.g. Employee, Driver"></div>
            </div>
          </div>
        </div>

        <div class="na-split">
          <div>
            <div style="font-size:14px;font-weight:700;color:#0f172a;">Settings</div>
            <div style="font-size:12px;color:#64748b;margin-top:4px;">Please set visibility permissions for this account.</div>
          </div>
          <div>
            <div style="font-size:13px;font-weight:700;color:#0f172a;margin-bottom:4px;">Who can log transactions (credit/debit) for this account?</div>
            <div style="font-size:12px;color:#64748b;margin-bottom:10px;">Please select, who can view the account in select options for debit/credit accounts when logging a transaction.</div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
              <label class="na-radio-card selected" onclick="selectVis(this)">
                <input type="radio" name="visibility" value="everyone" checked style="margin-top:3px;">
                <div>
                  <div style="font-weight:700;font-size:13px;">Everyone in the company</div>
                  <div style="font-size:11.5px;color:#64748b;margin-top:2px;">Preferred for accounts that have a high frequency of transactions e.g. company or team lead accounts</div>
                </div>
              </label>
              <label class="na-radio-card" onclick="selectVis(this)">
                <input type="radio" name="visibility" value="accounting" style="margin-top:3px;">
                <div>
                  <div style="font-weight:700;font-size:13px;">Accounting Team only</div>
                  <div style="font-size:11.5px;color:#64748b;margin-top:2px;">Preferred for accounts that have a low frequency of transactions e.g. individual accounts</div>
                </div>
              </label>
            </div>
          </div>
        </div>

        <div style="display:flex;gap:10px;padding-top:16px;">
          <button type="submit" class="na-btn-blue" onclick="document.getElementById('naAddMore').value='0'">Save Account</button>
          <button type="submit" class="na-btn-outline" style="color:#2563eb;" onclick="document.getElementById('naAddMore').value='1'">+ Add More</button>
          <button type="button" class="na-btn-outline" onclick="backToStep1()">Back</button>
          <a href="{{ route('crm.accounting.accounts') }}" class="na-btn-outline" style="border:none;">Cancel</a>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
function selectAssoc(el, val, title) {
  document.querySelectorAll('#step1Card .na-radio-card').forEach(c => c.classList.remove('selected'));
  el.classList.add('selected');
  document.getElementById('step2Title').textContent = title;
}
function selectVis(el) {
  document.querySelectorAll('#step2Card .na-radio-card').forEach(c => c.classList.remove('selected'));
  el.classList.add('selected');
}
function goToStep2() {
  document.getElementById('step1Card').style.display = 'none';
  document.getElementById('step2Card').style.display = 'block';
}
function backToStep1() {
  document.getElementById('step2Card').style.display = 'none';
  document.getElementById('step1Card').style.display = 'block';
}
</script>
@endpush
