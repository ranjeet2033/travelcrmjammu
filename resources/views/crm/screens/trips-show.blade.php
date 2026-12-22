@extends('layouts.travelcrm')

@section('title', (($trip->trip_code ?? 'Trip') . ' | Trip Details'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('travelcrm/assets/screens.css') }}">
    <style>
        .ts-page { min-height: calc(100vh - 96px); background: #f8fafc; }
        .ts-topbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 28px; background: #fff; border-bottom: 1px solid #e2e8f0; }
        .ts-wrap { max-width: 1220px; margin: 22px auto 48px; padding: 0 20px; }
        .ts-grid { display: grid; grid-template-columns: 340px minmax(0, 1fr); gap: 20px; align-items: start; }
        @media (max-width: 900px) { .ts-grid { grid-template-columns: 1fr; } }
        .ts-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px 20px; margin-bottom: 16px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04); }
        .ts-badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11.5px; font-weight: 600; background: #eff6ff; color: #1d4ed8; }
        .ts-btn { height: 34px; padding: 0 13px; border: 0; border-radius: 6px; background: #2563eb; color: #fff; font-size: 12.5px; font-weight: 600; cursor: pointer; }
        .ts-btn-outline { height: 34px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; color: #334155; font-size: 12.5px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; }
        .ts-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .ts-table th { text-align: left; padding: 8px 10px; font-size: 12px; color: #475569; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
        .ts-table td { padding: 10px; font-size: 13px; border-bottom: 1px solid #f1f5f9; }
    </style>
@endpush

@section('content')
    @php
        $t = $trip ?? null;
    @endphp

    <div class="ts-page">
        <div class="ts-topbar">
            <div style="display:flex;align-items:center;gap:14px;">
                <a href="{{ route('crm.trips.index') }}" style="font-size:16px;font-weight:700;color:#0f172a;text-decoration:none;">&larr; {{ $t?->trip_code ?? 'Trip Details' }}</a>
                <span class="ts-badge">{{ ucwords(str_replace('_', ' ', $t?->status ?? 'new_query')) }}</span>
            </div>

            @if ($t)
                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                    <form method="POST" action="{{ route('crm.trips.update', $t) }}" style="display:flex;gap:6px;align-items:center;margin:0;">
                        @csrf
                        @method('PUT')
                        <select name="status" onchange="this.form.submit()" style="height:34px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;font-size:12.5px;background:#fff;">
                            @foreach (['new_query' => 'New Query', 'quote_sent' => 'Quote Sent', 'in_progress' => 'In Progress', 'converted' => 'Converted', 'cancelled' => 'Cancelled'] as $stKey => $stLabel)
                                <option value="{{ $stKey }}" @selected($t->status === $stKey)>{{ $stLabel }}</option>
                            @endforeach
                        </select>
                    </form>
                    <button type="button" class="ts-btn-outline" onclick="document.getElementById('editTripModal').style.display='flex'">Edit Trip</button>
                    <form method="POST" action="{{ route('crm.trips.destroy', $t) }}" style="margin:0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="ts-btn-outline" style="color:#dc2626;border-color:#fecaca;">Delete</button>
                    </form>
                </div>
            @endif
        </div>

        @if ($t)
            <div class="ts-wrap">
                @if (session('status'))
                    <div style="margin-bottom:14px;padding:10px 14px;border-radius:6px;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;font-size:13px;">
                        {{ session('status') }}
                    </div>
                @endif

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:18px;">
                    <div class="ts-card" style="margin:0;padding:14px 16px;">
                        <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">Total Package</div>
                        <div style="font-size:18px;font-weight:700;color:#0f172a;margin-top:4px;">INR {{ number_format((float) $t->total_amount, 0) }}</div>
                    </div>
                    <div class="ts-card" style="margin:0;padding:14px 16px;">
                        <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">Received</div>
                        <div style="font-size:18px;font-weight:700;color:#059669;margin-top:4px;">INR {{ number_format((float) $t->received_amount, 0) }}</div>
                    </div>
                    <div class="ts-card" style="margin:0;padding:14px 16px;">
                        <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">Balance Due</div>
                        <div style="font-size:18px;font-weight:700;color:#b45309;margin-top:4px;">INR {{ number_format((float) $t->due_amount, 0) }}</div>
                    </div>
                    <div class="ts-card" style="margin:0;padding:14px 16px;">
                        <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">Quotes / Bookings</div>
                        <div style="font-size:18px;font-weight:700;color:#1d4ed8;margin-top:4px;">{{ $t->quotes->count() }} / {{ $t->bookings->count() }}</div>
                    </div>
                    <div class="ts-card" style="margin:0;padding:14px 16px;">
                        <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;">Payments / Tasks</div>
                        <div style="font-size:18px;font-weight:700;color:#334155;margin-top:4px;">{{ $t->payments->count() }} / {{ $t->tasks->count() }}</div>
                    </div>
                </div>

                <div class="ts-grid">
                    <div>
                        <div class="ts-card">
                            <h3 style="margin:0 0 10px;font-size:15px;font-weight:700;">Guest &amp; Summary</h3>
                            <div style="font-size:15px;font-weight:700;color:#0f172a;">{{ $t->guest_name }}</div>
                            <div style="font-size:12.5px;color:#64748b;margin-bottom:12px;">
                                {{ $t->email ?: 'No email' }} &bull; {{ $t->phone ?: 'No phone' }}
                            </div>
                            <div style="display:grid;gap:8px;font-size:13px;">
                                <div><span style="color:#64748b;">Destination:</span> <strong>{{ $t->destination ?: ($t->tripDestination?->name ?? 'Custom') }}</strong></div>
                                <div><span style="color:#64748b;">Travel Dates:</span> {{ optional($t->start_date)->format('d M, Y') ?? 'Flexible' }} ({{ $t->nights }}N/{{ $t->nights + 1 }}D)</div>
                                <div><span style="color:#64748b;">Pax:</span> {{ $t->adults }} Adults, {{ $t->children }} Children</div>
                                <div><span style="color:#64748b;">Source:</span> {{ $t->source?->name ?? 'Direct' }}</div>
                                <div><span style="color:#64748b;">Owner:</span> {{ $t->assignedUser?->name ?? 'Unassigned' }}</div>
                            </div>
                            @if ($t->notes)
                                <div style="margin-top:12px;padding:10px;border-radius:6px;background:#f8fafc;font-size:12.5px;color:#475569;">
                                    {{ $t->notes }}
                                </div>
                            @endif
                        </div>

                        <div class="ts-card">
                            <h3 style="margin:0 0 10px;font-size:15px;font-weight:700;">Payment Summary</h3>
                            <div style="display:grid;gap:8px;font-size:13px;">
                                <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Total Package:</span><strong>INR {{ number_format((float) $t->total_amount, 2) }}</strong></div>
                                <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Received:</span><strong style="color:#059669;">INR {{ number_format((float) $t->received_amount, 2) }}</strong></div>
                                <div style="display:flex;justify-content:space-between;"><span style="color:#64748b;">Balance Due:</span><strong style="color:#b45309;">INR {{ number_format((float) $t->due_amount, 2) }}</strong></div>
                            </div>
                        </div>
                    </div>

                    <div>
                        {{-- Quotations --}}
                        <div class="ts-card">
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">
                                <h3 style="margin:0;font-size:15px;font-weight:700;">Packages &amp; Quotations ({{ $t->quotes->count() }})</h3>
                                <div style="display:flex;gap:8px;">
                                    <a href="{{ route('crm.trips.quotes.builder', ['trip_id' => $t->id]) }}" class="ts-btn" style="text-decoration:none;display:inline-flex;align-items:center;">+ Build Package &amp; Itinerary</a>
                                    <button type="button" class="ts-btn-outline" onclick="document.getElementById('addQuoteModal').style.display='flex'">+ Quick Quote</button>
                                </div>
                            </div>
                            <table class="ts-table">
                                <thead>
                                    <tr><th>Code</th><th>Title</th><th>Amount</th><th>Status</th><th style="text-align:right;">Action</th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($t->quotes as $qt)
                                        <tr>
                                            <td><strong>{{ $qt->quote_code }}</strong></td>
                                            <td>{{ $qt->title }}</td>
                                            <td>INR {{ number_format((float) $qt->total_amount, 0) }}</td>
                                            <td><span class="ts-badge">{{ ucfirst($qt->status) }}</span></td>
                                            <td style="text-align:right;white-space:nowrap;">
                                                <a href="{{ route('crm.trips.quotes.edit-itinerary', $qt) }}" class="ts-btn-outline" style="height:28px;font-size:11.5px;margin-right:4px;">Edit Itinerary</a>
                                                <a href="{{ route('crm.trips.quotes.preview', $qt) }}" class="ts-btn-outline" style="height:28px;font-size:11.5px;margin-right:4px;">Proposal</a>
                                                @if ($qt->status !== 'accepted')
                                                    <form method="POST" action="{{ route('crm.trips.quotes.status', $qt) }}" style="display:inline;margin:0;">
                                                        @csrf
                                                        <input type="hidden" name="status" value="accepted">
                                                        <button type="submit" class="ts-btn-outline" style="height:28px;font-size:11.5px;">Accept &amp; Convert</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" style="color:#64748b;text-align:center;padding:16px;">No quotations created yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Bookings --}}
                        <div class="ts-card">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <h3 style="margin:0;font-size:15px;font-weight:700;">Bookings ({{ $t->bookings->count() }})</h3>
                                <a href="{{ route('crm.bookings.hotels') }}" class="ts-btn-outline">Manage Bookings</a>
                            </div>
                            <table class="ts-table">
                                <thead>
                                    <tr><th>Code / Service</th><th>Type</th><th>Dates</th><th>Amount</th><th>Status</th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($t->bookings as $bk)
                                        <tr>
                                            <td>
                                                <a href="{{ route('crm.bookings.show', $bk) }}" style="font-weight:600;color:#0284c7;text-decoration:none;">{{ $bk->booking_code ?: '#' . $bk->id }}</a>
                                                <div style="font-size:12px;color:#64748b;">{{ $bk->service_name }}</div>
                                            </td>
                                            <td>{{ ucfirst($bk->type) }}</td>
                                            <td>{{ optional($bk->check_in_date)->format('d M') ?? '—' }} – {{ optional($bk->check_out_date)->format('d M') ?? '—' }}</td>
                                            <td>INR {{ number_format((float) $bk->amount, 0) }}</td>
                                            <td><span class="ts-badge">{{ ucfirst($bk->status) }}</span></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" style="color:#64748b;text-align:center;padding:16px;">No bookings linked to this trip yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Payments & Instalments --}}
                        <div class="ts-card">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <h3 style="margin:0;font-size:15px;font-weight:700;">Payments &amp; Instalments ({{ $t->payments->count() }})</h3>
                                <a href="{{ route('crm.accounting.incoming-payments') }}" class="ts-btn-outline">Open Accounting</a>
                            </div>
                            <table class="ts-table">
                                <thead>
                                    <tr><th>Direction</th><th>Amount</th><th>Due / Paid</th><th>Reference</th><th>Status</th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($t->payments as $pmt)
                                        <tr>
                                            <td>{{ ucfirst($pmt->direction) }}</td>
                                            <td><strong>{{ $pmt->currency ?? 'INR' }} {{ number_format((float) $pmt->amount, 0) }}</strong></td>
                                            <td>{{ $pmt->status === 'paid' ? optional($pmt->paid_at)->format('d M, Y') : optional($pmt->due_date)->format('d M, Y') ?? '—' }}</td>
                                            <td>{{ $pmt->reference_no ?: '—' }}</td>
                                            <td>
                                                <span class="ts-badge" style="{{ $pmt->status === 'paid' ? 'background:#f0fdf4;color:#16a34a;' : '' }}">
                                                    {{ ucfirst($pmt->status) }}{{ $pmt->is_verified ? ' ✓' : '' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" style="color:#64748b;text-align:center;padding:16px;">No payment instalments recorded yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Follow-up Tasks --}}
                        <div class="ts-card">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <h3 style="margin:0;font-size:15px;font-weight:700;">Follow-up Tasks ({{ $t->tasks->count() }})</h3>
                                <button type="button" class="ts-btn-outline" onclick="document.getElementById('addTripTaskModal').style.display='flex'">+ Add Task</button>
                            </div>
                            <table class="ts-table">
                                <thead>
                                    <tr><th>Task</th><th>Due</th><th>Priority</th><th>Status</th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($t->tasks as $tsk)
                                        <tr>
                                            <td>{{ $tsk->title }}</td>
                                            <td>{{ optional($tsk->due_at)->format('d M, h:i A') ?? '—' }}</td>
                                            <td>{{ ucfirst($tsk->priority) }}</td>
                                            <td>{{ ucfirst($tsk->status) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" style="color:#64748b;text-align:center;padding:16px;">No tasks linked to this trip.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Mail Messages --}}
                        <div class="ts-card">
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <h3 style="margin:0;font-size:15px;font-weight:700;">Mail Messages ({{ $t->mailMessages->count() }})</h3>
                                <button type="button" class="ts-btn-outline" onclick="document.getElementById('sendTripMailModal').style.display='flex'">Send Email</button>
                            </div>
                            <table class="ts-table">
                                <thead>
                                    <tr><th>Subject</th><th>To</th><th>Sent At</th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($t->mailMessages as $mail)
                                        <tr>
                                            <td><strong>{{ $mail->subject }}</strong></td>
                                            <td>{{ $mail->to_email }}</td>
                                            <td>{{ optional($mail->sent_at)->format('d M, Y H:i') ?? '—' }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" style="color:#64748b;text-align:center;padding:16px;">No emails sent for this trip.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Add Quote Modal --}}
            <div id="addQuoteModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:60;align-items:center;justify-content:center;padding:16px;">
                <div style="width:100%;max-width:460px;background:#fff;border-radius:10px;padding:22px;">
                    <h3 style="margin:0 0 14px;font-size:16px;font-weight:700;">Create Quotation</h3>
                    <form method="POST" action="{{ route('crm.trips.quotes.store') }}">
                        @csrf
                        <input type="hidden" name="trip_id" value="{{ $t->id }}">
                        <div style="margin-bottom:10px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Quote Title</label>
                            <input name="title" type="text" required placeholder="e.g. 4N/5D Standard Package" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Total Amount (INR)</label>
                            <input name="total_amount" type="number" step="0.01" min="0" required style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                        </div>
                        <div style="display:flex;gap:10px;justify-content:flex-end;">
                            <button type="button" onclick="document.getElementById('addQuoteModal').style.display='none'" class="ts-btn-outline">Cancel</button>
                            <button type="submit" class="ts-btn">Save Quote</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Add Task Modal --}}
            <div id="addTripTaskModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:60;align-items:center;justify-content:center;padding:16px;">
                <div style="width:100%;max-width:460px;background:#fff;border-radius:10px;padding:22px;">
                    <h3 style="margin:0 0 14px;font-size:16px;font-weight:700;">Add Follow-up Task</h3>
                    <form method="POST" action="{{ route('crm.tasks.store') }}">
                        @csrf
                        <input type="hidden" name="trip_id" value="{{ $t->id }}">
                        <div style="margin-bottom:10px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Task Title</label>
                            <input name="title" type="text" required placeholder="e.g. Call customer for quote feedback" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Priority</label>
                            <select name="priority" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;background:#fff;">
                                <option value="normal">Normal</option>
                                <option value="high">High</option>
                                <option value="low">Low</option>
                            </select>
                        </div>
                        <div style="display:flex;gap:10px;justify-content:flex-end;">
                            <button type="button" onclick="document.getElementById('addTripTaskModal').style.display='none'" class="ts-btn-outline">Cancel</button>
                            <button type="submit" class="ts-btn">Save Task</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Send Email Modal --}}
            <div id="sendTripMailModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:60;align-items:center;justify-content:center;padding:16px;">
                <div style="width:100%;max-width:480px;background:#fff;border-radius:10px;padding:22px;">
                    <h3 style="margin:0 0 14px;font-size:16px;font-weight:700;">Send Email</h3>
                    <form method="POST" action="{{ route('crm.trips.mail-messages.store') }}">
                        @csrf
                        <input type="hidden" name="trip_id" value="{{ $t->id }}">
                        <div style="margin-bottom:10px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">To Email</label>
                            <input name="to_email" type="email" required value="{{ $t->email }}" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                        </div>
                        <div style="margin-bottom:10px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Subject</label>
                            <input name="subject" type="text" required value="{{ $t->trip_code }} | Travel Quotation" style="width:100%;height:38px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                        </div>
                        <div style="margin-bottom:16px;">
                            <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Message</label>
                            <textarea name="body" rows="4" required style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;"></textarea>
                        </div>
                        <div style="display:flex;gap:10px;justify-content:flex-end;">
                            <button type="button" onclick="document.getElementById('sendTripMailModal').style.display='none'" class="ts-btn-outline">Cancel</button>
                            <button type="submit" class="ts-btn">Send Email</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Edit Trip Modal --}}
            <div id="editTripModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:60;align-items:center;justify-content:center;padding:16px;">
                <div style="width:100%;max-width:540px;background:#fff;border-radius:10px;padding:22px;">
                    <h3 style="margin:0 0 14px;font-size:16px;font-weight:700;">Edit Trip Details</h3>
                    <form method="POST" action="{{ route('crm.trips.update', $t) }}">
                        @csrf
                        @method('PUT')
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                            <div>
                                <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Guest Name</label>
                                <input name="guest_name" type="text" required value="{{ $t->guest_name }}" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                            </div>
                            <div>
                                <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Destination</label>
                                <input name="destination" type="text" value="{{ $t->destination }}" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                            </div>
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px;">
                            <div>
                                <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Total Amount</label>
                                <input name="total_amount" type="number" step="0.01" value="{{ $t->total_amount }}" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                            </div>
                            <div>
                                <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Received Amount</label>
                                <input name="received_amount" type="number" step="0.01" value="{{ $t->received_amount }}" style="width:100%;height:36px;border:1px solid #cbd5e1;border-radius:6px;padding:0 10px;">
                            </div>
                        </div>
                        <div style="display:flex;gap:10px;justify-content:flex-end;">
                            <button type="button" onclick="document.getElementById('editTripModal').style.display='none'" class="ts-btn-outline">Cancel</button>
                            <button type="submit" class="ts-btn">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
