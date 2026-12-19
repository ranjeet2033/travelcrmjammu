@extends('layouts.travelcrm')

@section('title', 'Merge Accounts')

@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
<style>
  .ma-page { min-height: calc(100vh - 96px); background: #f8fafc; }
  .ma-topbar { display: flex; align-items: center; gap: 14px; padding: 14px 28px; background: #fff; border-bottom: 1px solid #e2e8f0; }
  .ma-wrap { max-width: 960px; margin: 28px auto 48px; padding: 0 20px; }
  .ma-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 24px 28px; box-shadow: 0 1px 3px rgba(15,23,42,.04); }
  .ma-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin: 18px 0 22px; }
  @media (max-width: 760px) { .ma-grid { grid-template-columns: 1fr; } }
  .ma-list { border: 1px solid #cbd5e1; border-radius: 6px; max-height: 240px; overflow-y: auto; padding: 8px 10px; }
  .ma-item { display: flex; align-items: center; gap: 8px; padding: 6px 4px; font-size: 13px; border-bottom: 1px solid #f1f5f9; cursor: pointer; }
  .ma-btn-blue { display: inline-flex; align-items: center; height: 36px; padding: 0 16px; font-size: 13px; font-weight: 600; border-radius: 6px; border: none; background: #2563eb; color: #fff; cursor: pointer; }
  .ma-btn-outline { display: inline-flex; align-items: center; height: 36px; padding: 0 14px; font-size: 13px; font-weight: 600; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; color: #334155; text-decoration: none; }
</style>
@endpush

@section('content')
@php $accounts = $accounts ?? collect(); @endphp
<div class="ma-page">
  <div class="ma-topbar">
    <a href="{{ route('crm.accounting.accounts') }}" style="font-size:16px;font-weight:700;color:#0f172a;text-decoration:none;">&larr; Merge Accounts</a>
    <span style="font-size:13px;color:#64748b;">Accounts &rsaquo; Merge</span>
  </div>

  <div class="ma-wrap">
    @if($errors->any())
      <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">{{ $errors->first() }}</div>
    @endif

    <div class="ma-card">
      <h2 style="margin:0 0 6px;font-size:18px;font-weight:700;">Merge Duplicate Accounts</h2>

      <form method="POST" action="{{ route('crm.accounting.accounts.merge.store') }}">
        @csrf
        <div class="ma-grid">
          <div>
            <div style="font-weight:700;font-size:13.5px;color:#0f172a;">Duplicate Accounts</div>
            <div style="font-size:12px;color:#64748b;margin:4px 0 10px;">Please select the duplicate accounts.</div>
            <div class="ma-list">
              @forelse($accounts as $acc)
                <label class="ma-item">
                  <input type="checkbox" name="duplicate_ids[]" value="{{ $acc->id }}">
                  <span><strong>{{ $acc->name }}</strong> ({{ $acc->type }} &bull; {{ number_format((float) $acc->balance, 2) }})</span>
                </label>
              @empty
                <div style="color:#64748b;font-size:13px;padding:12px;">No accounts available.</div>
              @endforelse
            </div>
          </div>

          <div>
            <div style="font-weight:700;font-size:13.5px;color:#0f172a;">Primary/Master Account</div>
            <div style="font-size:12px;color:#64748b;margin:4px 0 10px;">Please select the primary/master account from the duplicates</div>
            <select name="master_id" required style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:13px;">
              <option value="">Select Primary/Master Account...</option>
              @foreach($accounts as $acc)
                <option value="{{ $acc->id }}">{{ $acc->name }} ({{ $acc->type }})</option>
              @endforeach
            </select>
          </div>
        </div>

        <div style="display:flex;gap:10px;padding-top:14px;border-top:1px solid #e2e8f0;">
          <button type="submit" class="ma-btn-blue">Merge Accounts</button>
          <a href="{{ route('crm.accounting.accounts') }}" class="ma-btn-outline">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
