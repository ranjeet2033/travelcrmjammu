@push('styles')
<link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
<style>
  .acc-shell { display: flex; min-height: calc(100vh - 56px); background: #f8fafc; }
  .acc-sidebar { width: 170px; flex-shrink: 0; background: #fff; border-right: 1px solid #e2e8f0; padding: 14px 0; }
  .acc-sidebar-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #64748b; padding: 6px 16px; }
  .acc-tab { display: block; padding: 9px 16px; font-size: 13px; color: #475569; text-decoration: none; border-left: 3px solid transparent; transition: all .15s; }
  .acc-tab:hover { background: #f1f5f9; color: #0f172a; }
  .acc-tab.active { color: #2563eb; background: #eff6ff; border-left-color: #2563eb; font-weight: 600; }
  .acc-divider { height: 1px; background: #e2e8f0; margin: 10px 12px; }
  .acc-main { flex: 1; min-width: 0; padding: 20px 24px; }
  .acc-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }
  .acc-title { font-size: 20px; font-weight: 700; color: #0f172a; margin: 0; }
  .acc-toolbar { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
  .acc-search-box { display: flex; align-items: center; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 0 10px; height: 36px; min-width: 260px; }
  .acc-search-box input { border: none; outline: none; font-size: 13px; width: 100%; background: transparent; color: #0f172a; }
  .acc-subbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; font-size: 12px; color: #64748b; }
  .acc-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 2px rgba(15,23,42,.03); }
  .acc-table { width: 100%; border-collapse: collapse; font-size: 13px; }
  .acc-table th { text-align: left; padding: 11px 14px; font-size: 12px; font-weight: 600; color: #334155; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
  .acc-table td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; color: #1e293b; }
  .acc-table tr:hover td { background: #f8fafc; }
  .acc-amt { font-weight: 700; color: #1d4ed8; font-size: 14px; }
  .acc-cur { font-size: 10px; font-weight: 600; color: #64748b; vertical-align: super; margin-right: 2px; }
  .acc-sub { font-size: 11px; color: #64748b; margin-top: 2px; }
  .acc-link { color: #0284c7; font-weight: 600; text-decoration: none; }
  .acc-link:hover { text-decoration: underline; }
  .btn-outline { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; color: #334155; cursor: pointer; text-decoration: none; }
  .btn-outline:hover { background: #f8fafc; border-color: #94a3b8; }
  .btn-blue { display: inline-flex; align-items: center; gap: 6px; padding: 7px 14px; font-size: 12px; font-weight: 600; border-radius: 6px; border: none; background: #2563eb; color: #fff; cursor: pointer; text-decoration: none; }
  .btn-blue:hover { background: #1d4ed8; }
  .btn-verified { display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid #86efac; background: #f0fdf4; color: #16a34a; }
  .btn-verify { display: inline-flex; align-items: center; gap: 4px; padding: 5px 12px; font-size: 12px; font-weight: 600; border-radius: 6px; border: 1px solid #fdba74; background: #fff7ed; color: #c2410c; cursor: pointer; }
  .btn-verify:hover { background: #ffedd5; }
  .acc-modal-backdrop { position: fixed; inset: 0; background: rgba(15,23,42,.5); display: none; align-items: center; justify-content: center; z-index: 1000; padding: 16px; }
  .acc-modal-backdrop.open { display: flex; }
  .acc-modal { background: #fff; border-radius: 10px; width: 100%; max-width: 680px; max-height: 92vh; overflow-y: auto; box-shadow: 0 20px 25px -5px rgba(0,0,0,.15); }
  .acc-modal-hd { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; border-bottom: 1px solid #e2e8f0; }
  .acc-modal-hd h3 { margin: 0; font-size: 16px; font-weight: 700; color: #0f172a; }
  .acc-modal-bd { padding: 18px 20px; }
  .acc-summary-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 14px; margin-bottom: 16px; }
  .acc-summary-lbl { font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: .04em; }
  .acc-summary-val { font-size: 16px; font-weight: 700; color: #0f172a; margin-top: 2px; }
  .acc-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .acc-field { margin-bottom: 12px; }
  .acc-field label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
  .acc-field input, .acc-field select, .acc-field textarea { width: 100%; padding: 8px 10px; font-size: 13px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; color: #0f172a; box-sizing: border-box; }
  .badge-paid { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }
  .badge-due { background: #fff; color: #334155; border: 1px solid #cbd5e1; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }
  .badge-here { background: #dbeafe; color: #1d4ed8; padding: 2px 6px; border-radius: 4px; font-size: 10px; font-weight: 600; margin-left: 4px; }
</style>
@endpush

@php
  $direction = $direction ?? 'incoming';
  $tab = $tab ?? 'upcoming';
  $search = $search ?? '';
  $payments = $payments ?? collect();
  $tripInstalments = $tripInstalments ?? [];
  $accounts = $accounts ?? collect();
  $trips = $trips ?? collect();
  $suppliers = $suppliers ?? collect();
  $isIncoming = $direction === 'incoming';
  $baseRoute = $isIncoming ? 'crm.accounting.incoming-payments' : 'crm.accounting.outgoing-payments';
  $pageTitle = $isIncoming ? 'Incoming Payments' : 'Outgoing Payments';
  $tabs = [
    'upcoming' => 'Upcoming',
    'past_7_days' => 'Past 7 Days',
    'unverified' => 'Unverified',
    'paid' => 'Paid',
    'overdue' => 'Overdue',
    'all' => 'All',
  ];
@endphp

<div class="acc-shell">
  <aside class="acc-sidebar">
    @foreach($tabs as $key => $label)
      <a href="{{ route($baseRoute, ['tab' => $key, 'q' => $search]) }}"
         class="acc-tab {{ $tab === $key ? 'active' : '' }}">{{ $label }}</a>
    @endforeach
    <div class="acc-divider"></div>
    <div class="acc-sidebar-title">Accounting</div>
    <a href="{{ route('crm.accounting.incoming-payments') }}" class="acc-tab {{ $isIncoming ? 'active' : '' }}">Incoming Payments</a>
    <a href="{{ route('crm.accounting.outgoing-payments') }}" class="acc-tab {{ !$isIncoming ? 'active' : '' }}">Outgoing Payments</a>
    <a href="{{ route('crm.accounting.accounts') }}" class="acc-tab">Accounts</a>
    <a href="{{ route('crm.accounting.transactions') }}" class="acc-tab">Transactions</a>
    <a href="{{ route('crm.accounting.credit-consumption') }}" class="acc-tab">Credit Consumption</a>
  </aside>

  <main class="acc-main">
    @if(session('success', session('status')))
      <div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">
        {{ session('success', session('status')) }}
      </div>
    @endif
    @if($errors->any())
      <div style="background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:10px 14px;border-radius:6px;margin-bottom:14px;font-size:13px;">
        {{ $errors->first() }}
      </div>
    @endif

    <div class="acc-header">
      <h1 class="acc-title">{{ $pageTitle }}</h1>
      <div class="acc-toolbar">
        <form method="GET" action="{{ route($baseRoute) }}" class="acc-search-box">
          <input type="hidden" name="tab" value="{{ $tab }}">
          <span style="color:#94a3b8;margin-right:6px;">&#128269;</span>
          <input type="text" name="q" value="{{ $search }}" placeholder="Search by trip, contact, reference...">
        </form>
        <a href="{{ route('crm.accounting.payments.export', ['direction' => $direction]) }}" class="btn-outline">
          &#8681; Download
        </a>
        <button type="button" class="btn-blue" onclick="document.getElementById('addPaymentModal').classList.add('open')">
          + Add Payment
        </button>
      </div>
    </div>

    <div class="acc-subbar">
      <div>Showing {{ $payments->count() ? '1 - ' . $payments->count() : '0' }} of {{ $payments->count() }} Items</div>
      <div>Filter: <strong>{{ $tabs[$tab] ?? 'All' }}</strong></div>
    </div>

    <div class="acc-card">
      <table class="acc-table">
        <thead>
          @if($tab === 'paid')
            <tr>
              <th>Amount</th>
              <th>Paid On</th>
              <th>Debit Acc.</th>
              <th>Credit Acc.</th>
              <th>Contact</th>
              <th style="text-align:right;">Verification</th>
            </tr>
          @else
            <tr>
              <th>Amount</th>
              <th>Due Date</th>
              <th>Contact / Trip</th>
              <th>Account</th>
              <th>Comments</th>
              <th style="text-align:right;">Actions</th>
            </tr>
          @endif
        </thead>
        <tbody>
          @forelse($payments as $p)
            @php
              $trip = $p->trip;
              $contactLabel = $trip
                ? ($trip->trip_code . ' • ' . ($trip->guest_name ?: 'Guest') . ($trip->destination ? ' • ' . $trip->destination : '') . ($trip->source ? ' • ' . $trip->source->name : ''))
                : ($p->supplier ? $p->supplier->name : 'Direct Payment');
              $debitLabel = $isIncoming
                ? (($trip ? $trip->guest_name . ' - Trip ID: ' . $trip->trip_code : 'Customer Account'))
                : ($p->account ? $p->account->name : 'Main Account');
              $creditLabel = $isIncoming
                ? ($p->account ? $p->account->name : 'Unassigned')
                : ($p->supplier ? $p->supplier->name : ($trip ? $trip->guest_name : 'Supplier'));
              $instalments = $trip ? ($tripInstalments[$trip->id] ?? []) : [];
              $totalTripPay = collect($instalments)->sum('amount') ?: (float) $p->amount;
              $paidSum = collect($instalments)->where('status', 'paid')->sum('amount');
              $dueSum = max(0, $totalTripPay - $paidSum);
            @endphp
            @if($tab === 'paid')
              <tr>
                <td>
                  <div class="acc-amt"><span class="acc-cur">{{ $p->currency ?? 'INR' }}</span>{{ number_format((float) $p->amount) }}</div>
                </td>
                <td>
                  <div>{{ $p->paid_at ? $p->paid_at->diffForHumans() : '—' }}</div>
                  @if($p->reference_no)
                    <div class="acc-sub">Ref: {{ $p->reference_no }}</div>
                  @endif
                  @if($p->proof_path)
                    <a class="acc-link" href="{{ asset($p->proof_path) }}">Payment proof</a>
                  @endif
                </td>
                <td>{{ $debitLabel }}</td>
                <td>{{ $creditLabel }}</td>
                <td>
                  @if($trip)
                    <a href="{{ route('crm.trips.show', $trip) }}" class="acc-link">{{ $contactLabel }}</a>
                    <div class="acc-sub">
                      {{ $trip->start_date ? $trip->start_date->format('d M') : '' }}
                      {{ $trip->end_date ? ' • ' . $trip->end_date->format('d M') : '' }}
                    </div>
                  @else
                    <span>{{ $contactLabel }}</span>
                  @endif
                </td>
                <td style="text-align:right;">
                  @if($p->is_verified)
                    <span class="btn-verified">&#10003; Verified</span>
                    @if($p->verified_by)
                      <div class="acc-sub">by {{ $p->verified_by }}</div>
                    @endif
                  @else
                    <form method="POST" action="{{ route('crm.accounting.payments.verify', $p) }}" style="display:inline;">
                      @csrf
                      <button type="submit" class="btn-verify">&#10003; Verify</button>
                    </form>
                  @endif
                </td>
              </tr>
            @else
              <tr>
                <td>
                  <div class="acc-amt"><span class="acc-cur">{{ $p->currency ?? 'INR' }}</span>{{ number_format((float) $p->amount) }}</div>
                </td>
                <td>
                  @if($p->due_date)
                    <div>{{ $p->due_date->isToday() ? 'Today' : ($p->due_date->isTomorrow() ? 'Tomorrow' : $p->due_date->format('d M, Y')) }}</div>
                    <div class="acc-sub">{{ $p->due_date->diffForHumans() }}</div>
                  @else
                    <div>—</div>
                  @endif
                </td>
                <td>
                  @if($trip)
                    <a href="{{ route('crm.trips.show', $trip) }}" class="acc-link">{{ $contactLabel }}</a>
                    <div class="acc-sub">
                      {{ $trip->start_date ? $trip->start_date->format('d M') : '' }}
                      {{ $trip->end_date ? ' • ' . $trip->end_date->format('d M') : '' }}
                    </div>
                  @else
                    <span>{{ $contactLabel }}</span>
                  @endif
                </td>
                <td>{{ $p->account ? $p->account->name : 'Unassigned' }}</td>
                <td>
                  @if($p->notes)
                    <div style="font-size:12px;color:#334155;margin-bottom:4px;">{{ Str::limit($p->notes, 45) }}</div>
                  @endif
                  <button type="button" class="btn-outline" style="padding:3px 8px;font-size:11px;"
                    data-action="{{ route('crm.accounting.payments.comment', $p) }}"
                    data-notes="{{ $p->notes ?? '' }}"
                    onclick="openCommentModal(this.dataset.action, this.dataset.notes)">
                    Add Comment
                  </button>
                </td>
                <td style="text-align:right;white-space:nowrap;">
                  @if($p->status !== 'paid')
                    @php
                      $logPayload = [
                        'action' => route('crm.accounting.payments.log', $p),
                        'id' => $p->id,
                        'amount' => (float) $p->amount,
                        'currency' => $p->currency ?? 'INR',
                        'dueDate' => $p->due_date ? $p->due_date->format('d M, Y') : '—',
                        'dueHuman' => $p->due_date ? $p->due_date->diffForHumans() : '',
                        'contact' => $contactLabel,
                        'counterparty' => $isIncoming ? $debitLabel : $creditLabel,
                        'accountId' => $p->account_id,
                        'totalTripPay' => $totalTripPay,
                        'paidSum' => $paidSum,
                        'dueSum' => $dueSum,
                        'instalments' => $instalments,
                      ];
                    @endphp
                    <button type="button" class="btn-outline"
                      data-payload="{{ json_encode($logPayload) }}"
                      onclick="openLogPaymentModal(JSON.parse(this.dataset.payload))">
                      Log Payment
                    </button>
                  @elseif(!$p->is_verified)
                    <form method="POST" action="{{ route('crm.accounting.payments.verify', $p) }}" style="display:inline;">
                      @csrf
                      <button type="submit" class="btn-verify">&#10003; Verify</button>
                    </form>
                  @else
                    <span class="btn-verified">&#10003; Verified</span>
                  @endif
                </td>
              </tr>
            @endif
          @empty
            <tr>
              <td colspan="6" style="text-align:center;padding:36px;color:#64748b;">
                No {{ strtolower($pageTitle) }} found in this view.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Log Payment Modal -->
<div id="logPaymentModal" class="acc-modal-backdrop">
  <div class="acc-modal">
    <div class="acc-modal-hd">
      <h3>Log Payment</h3>
      <button type="button" onclick="closeModal('logPaymentModal')" style="border:none;background:none;font-size:18px;cursor:pointer;color:#64748b;">&times;</button>
    </div>
    <form id="logPaymentForm" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="acc-modal-bd">
        <div style="font-size:12px;color:#475569;margin-bottom:10px;">Please review the full payment details</div>
        <div class="acc-summary-grid">
          <div>
            <div class="acc-summary-lbl">DUE AMOUNT (<span id="lpCurrency">INR</span>)</div>
            <div class="acc-summary-val" id="lpAmount">0</div>
            <div class="acc-sub" id="lpTotalSub">Total: 0</div>
          </div>
          <div>
            <div class="acc-summary-lbl">DUE DATE</div>
            <div class="acc-summary-val" style="font-size:14px;" id="lpDueDate">—</div>
            <div class="acc-sub" id="lpDueHuman"></div>
          </div>
          <div>
            <div class="acc-summary-lbl">CONTACT</div>
            <div style="font-size:12px;font-weight:600;color:#0284c7;margin-top:3px;" id="lpContact">—</div>
          </div>
        </div>

        <div id="lpInstalmentsBox" style="margin-bottom:16px;display:none;">
          <div style="font-size:12px;font-weight:600;color:#334155;margin-bottom:6px;">All instalments for this payment</div>
          <table class="acc-table" style="border:1px solid #e2e8f0;border-radius:6px;">
            <thead>
              <tr><th># ID</th><th>Due</th><th>Amount</th><th>Status</th></tr>
            </thead>
            <tbody id="lpInstalmentsBody"></tbody>
          </table>
        </div>

        <div style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:10px;">Payment Transaction details</div>
        <div class="acc-form-grid">
          <div class="acc-field">
            <label>{{ $isIncoming ? 'Debit Account' : 'Credit Account' }}</label>
            <input type="text" id="lpDebitAcc" readonly style="background:#f8fafc;">
          </div>
          <div class="acc-field">
            <label>{{ $isIncoming ? 'Credit Account' : 'Debit Account' }}</label>
            <select name="account_id" id="lpAccountId" required>
              <option value="">Select Account</option>
              @foreach($accounts as $acc)
                <option value="{{ $acc->id }}">{{ $acc->name }} ({{ $acc->currency }})</option>
              @endforeach
            </select>
          </div>
          <div class="acc-field">
            <label>Paid Amount</label>
            <input type="number" step="0.01" min="0.01" name="paid_amount" id="lpPaidAmount" required>
          </div>
          <div class="acc-field">
            <label>Paid on</label>
            <input type="datetime-local" name="paid_at" value="{{ now()->format('Y-m-d\TH:i') }}">
          </div>
        </div>
        <div class="acc-field">
          <label>Reference Id <span style="font-weight:400;color:#94a3b8;">(optional)</span></label>
          <input type="text" name="reference_no" placeholder="Reference Id of the payment">
        </div>
        <div class="acc-field">
          <label>Select Payment Proof <span style="font-weight:400;color:#94a3b8;">(optional)</span></label>
          <input type="file" name="proof_file" accept=".pdf,.jpg,.jpeg,.png">
          <div class="acc-sub">PDF must be 2MB or less and images must be 5MB or less</div>
        </div>

        <div style="display:flex;gap:10px;margin-top:16px;">
          <button type="submit" class="btn-blue">Save</button>
          <button type="button" class="btn-outline" onclick="closeModal('logPaymentModal')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Add Payment Modal -->
<div id="addPaymentModal" class="acc-modal-backdrop">
  <div class="acc-modal" style="max-width:520px;">
    <div class="acc-modal-hd">
      <h3>Add {{ $isIncoming ? 'Incoming' : 'Outgoing' }} Payment</h3>
      <button type="button" onclick="closeModal('addPaymentModal')" style="border:none;background:none;font-size:18px;cursor:pointer;color:#64748b;">&times;</button>
    </div>
    <form method="POST" action="{{ route('crm.accounting.payments.store') }}">
      @csrf
      <input type="hidden" name="direction" value="{{ $direction }}">
      <div class="acc-modal-bd">
        <div class="acc-form-grid">
          <div class="acc-field">
            <label>Trip (optional)</label>
            <select name="trip_id">
              <option value="">None</option>
              @foreach($trips as $t)
                <option value="{{ $t->id }}">{{ $t->trip_code }} - {{ $t->guest_name }}</option>
              @endforeach
            </select>
          </div>
          <div class="acc-field">
            <label>Supplier (optional)</label>
            <select name="supplier_id">
              <option value="">None</option>
              @foreach($suppliers as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="acc-field">
            <label>Account</label>
            <select name="account_id">
              <option value="">Select Account</option>
              @foreach($accounts as $acc)
                <option value="{{ $acc->id }}">{{ $acc->name }} ({{ $acc->currency }})</option>
              @endforeach
            </select>
          </div>
          <div class="acc-field">
            <label>Amount</label>
            <input type="number" step="0.01" min="0.01" name="amount" required>
          </div>
          <div class="acc-field">
            <label>Due Date</label>
            <input type="date" name="due_date" value="{{ now()->format('Y-m-d') }}">
          </div>
          <div class="acc-field">
            <label>Status</label>
            <select name="status">
              <option value="due">Due / Upcoming</option>
              <option value="paid">Paid</option>
            </select>
          </div>
        </div>
        <div class="acc-field">
          <label>Reference / Notes</label>
          <input type="text" name="reference_no" placeholder="Optional reference ID" style="margin-bottom:8px;">
          <textarea name="notes" rows="2" placeholder="Comments or payment note"></textarea>
        </div>
        <div style="display:flex;gap:10px;margin-top:12px;">
          <button type="submit" class="btn-blue">Save Payment</button>
          <button type="button" class="btn-outline" onclick="closeModal('addPaymentModal')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Comment Modal -->
<div id="commentModal" class="acc-modal-backdrop">
  <div class="acc-modal" style="max-width:440px;">
    <div class="acc-modal-hd">
      <h3>Payment Comment</h3>
      <button type="button" onclick="closeModal('commentModal')" style="border:none;background:none;font-size:18px;cursor:pointer;color:#64748b;">&times;</button>
    </div>
    <form id="commentForm" method="POST">
      @csrf
      <div class="acc-modal-bd">
        <div class="acc-field">
          <label>Comment</label>
          <textarea name="notes" id="commentInput" rows="3" required></textarea>
        </div>
        <div style="display:flex;gap:10px;">
          <button type="submit" class="btn-blue">Save</button>
          <button type="button" class="btn-outline" onclick="closeModal('commentModal')">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function closeModal(id) {
  document.getElementById(id).classList.remove('open');
}
function openCommentModal(action, notes) {
  document.getElementById('commentForm').action = action;
  document.getElementById('commentInput').value = notes || '';
  document.getElementById('commentModal').classList.add('open');
}
function openLogPaymentModal(data) {
  document.getElementById('logPaymentForm').action = data.action;
  document.getElementById('lpCurrency').textContent = data.currency;
  document.getElementById('lpAmount').textContent = Number(data.amount).toLocaleString();
  document.getElementById('lpTotalSub').textContent = 'Total: ' + Number(data.totalTripPay).toLocaleString();
  document.getElementById('lpDueDate').textContent = data.dueDate;
  document.getElementById('lpDueHuman').textContent = data.dueHuman;
  document.getElementById('lpContact').textContent = data.contact;
  document.getElementById('logPaymentForm').reset();
  document.getElementById('lpDebitAcc').value = data.counterparty;
  document.getElementById('lpAccountId').value = data.accountId || '';
  document.getElementById('lpPaidAmount').value = Number(data.amount).toFixed(2);

  const box = document.getElementById('lpInstalmentsBox');
  const tbody = document.getElementById('lpInstalmentsBody');
  tbody.innerHTML = '';
  if (data.instalments && data.instalments.length > 0) {
    box.style.display = 'block';
    data.instalments.forEach(function (inst) {
      const tr = document.createElement('tr');
      const here = inst.id === data.id ? '<span class="badge-here">You are here</span>' : '';
      const badge = inst.status === 'paid'
        ? '<span class="badge-paid">Paid</span>'
        : '<span class="badge-due">Due</span>';
      tr.innerHTML = `<td>${inst.id} ${here}</td><td>${inst.due}</td><td>${Number(inst.amount).toLocaleString()}</td><td>${badge}</td>`;
      tbody.appendChild(tr);
    });
  } else {
    box.style.display = 'none';
  }
  document.getElementById('logPaymentModal').classList.add('open');
}
</script>
@endpush
