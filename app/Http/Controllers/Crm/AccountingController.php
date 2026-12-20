<?php

namespace App\Http\Controllers\Crm;

use App\Models\Account;
use App\Models\MailMessage;
use App\Models\OrganizationItem;
use App\Models\Payment;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\Trip;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccountingController extends BaseCrmController
{
    private function paymentsView(Request $request, string $direction, string $screen): View
    {
        $tab = (string) $request->query('tab', 'upcoming');
        $allowed = ['upcoming', 'past_7_days', 'unverified', 'paid', 'overdue', 'all'];
        if (! in_array($tab, $allowed, true)) {
            $tab = 'upcoming';
        }

        $search = trim((string) $request->query('q', ''));
        $today = Carbon::today();
        $past7 = $today->copy()->subDays(7);

        $all = $this->safeCollection('payments', fn () => Payment::with(['trip.source', 'supplier', 'account'])
            ->where('direction', $direction)
            ->orderByRaw("CASE WHEN status = 'paid' THEN 1 ELSE 0 END")
            ->orderBy('due_date')
            ->get());

        $filtered = $all->filter(function ($p) use ($tab, $today, $past7): bool {
            $st = strtolower((string) $p->status);
            $due = $p->due_date ? Carbon::parse($p->due_date) : null;

            return match ($tab) {
                'upcoming' => $st !== 'paid' && (! $due || $due->gte($today)),
                'past_7_days' => $st !== 'paid' && $due && $due->lt($today) && $due->gte($past7),
                'unverified' => $st === 'unverified' || ($st === 'paid' && empty($p->is_verified)),
                'paid' => $st === 'paid',
                'overdue' => $st === 'overdue' || ($st !== 'paid' && $due && $due->lt($today)),
                default => true,
            };
        });

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $filtered = $filtered->filter(function ($p) use ($needle) {
                return str_contains(mb_strtolower((string) $p->reference_no), $needle)
                    || str_contains(mb_strtolower((string) $p->notes), $needle)
                    || str_contains(mb_strtolower((string) ($p->trip?->trip_code ?? '')), $needle)
                    || str_contains(mb_strtolower((string) ($p->trip?->guest_name ?? '')), $needle)
                    || str_contains(mb_strtolower((string) ($p->supplier?->name ?? '')), $needle);
            });
        }

        $tripInstalments = $all->groupBy('trip_id')->map(function ($group) {
            return $group->map(fn ($item) => [
                'id' => $item->id,
                'due' => optional($item->due_date)->format('d M, Y') ?? 'Flexible',
                'amount' => (float) $item->amount,
                'status' => $item->status,
            ])->values();
        });

        return $this->renderScreen($screen, [
            'direction' => $direction,
            'tab' => $tab,
            'search' => $search,
            'payments' => $filtered->values(),
            'tripInstalments' => $tripInstalments,
            'accounts' => $this->safeCollection('accounts', fn () => Account::where('is_active', true)->orderBy('name')->get()),
            'trips' => $this->safeCollection('trips', fn () => Trip::latest()->take(50)->get(['id', 'trip_code', 'guest_name', 'destination'])),
            'suppliers' => $this->safeCollection('suppliers', fn () => Supplier::orderBy('name')->get(['id', 'name'])),
        ]);
    }

    public function incomingPayments(Request $request): View
    {
        return $this->paymentsView($request, 'incoming', 'payments-incoming');
    }

    public function outgoingPayments(Request $request): View
    {
        return $this->paymentsView($request, 'outgoing', 'payments-outgoing');
    }

    public function storePayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'direction' => ['required', 'in:incoming,outgoing'],
            'trip_id' => ['nullable', 'integer', 'exists:trips,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'account_id' => ['required_if:status,paid', 'nullable', 'integer', 'exists:accounts,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'due_date' => ['nullable', 'date'],
            'reference_no' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:due,upcoming,paid'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated) {
            $payment = Payment::create(array_merge($validated, [
                'currency' => 'INR',
                'due_date' => $validated['due_date'] ?? today(),
                'status' => $validated['status'] ?? 'upcoming',
            ]));

            if ($payment->status === 'paid') {
                $this->recordPayment($payment, now(), []);
            }
        });

        return back()->with('status', ($validated['status'] ?? null) === 'paid' ? 'Payment logged successfully.' : 'Payment instalment scheduled.');
    }

    public function logPayment(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'account_id' => ['nullable', 'integer', 'exists:accounts,id'],
            'paid_amount' => ['required', 'numeric', 'min:0.01'],
            'paid_at' => ['nullable', 'date'],
            'reference_no' => ['nullable', 'string', 'max:120'],
            'proof_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $file = $request->file('proof_file');
        if ($file && $file->getMimeType() === 'application/pdf' && $file->getSize() > 2 * 1024 * 1024) {
            throw ValidationException::withMessages(['proof_file' => 'PDF proof must be 2 MB or less.']);
        }

        $uploadedPath = null;
        try {
            DB::transaction(function () use ($payment, $validated, $file, &$uploadedPath) {
                $payment = Payment::lockForUpdate()->findOrFail($payment->id);
                if ($payment->status === 'paid') {
                    return;
                }

                $accountId = $validated['account_id'] ?? $payment->account_id;
                if (! $accountId) {
                    throw ValidationException::withMessages(['account_id' => 'Select an account to record this payment.']);
                }

                $attributes = [
                    'account_id' => $accountId,
                    'amount' => $validated['paid_amount'],
                    'reference_no' => $validated['reference_no'] ?? $payment->reference_no,
                ];
                if ($file) {
                    $name = $file->hashName();
                    $file->move(public_path('uploads/payments'), $name);
                    $uploadedPath = 'uploads/payments/'.$name;
                    $attributes['proof_path'] = $uploadedPath;
                }

                $this->recordPayment($payment, Carbon::parse($validated['paid_at'] ?? 'now'), $attributes);
            });
        } catch (\Throwable $error) {
            if ($uploadedPath) {
                File::delete(public_path($uploadedPath));
            }
            throw $error;
        }

        return back()->with('status', 'Payment logged successfully.');
    }

    private function recordPayment(Payment $payment, Carbon $paidAt, array $attributes): void
    {
        $payment->update(array_merge($attributes, [
            'paid_at' => $paidAt,
            'status' => 'paid',
            'is_verified' => false,
        ]));

        $incoming = $payment->direction === 'incoming';
        Transaction::create([
            'account_id' => $payment->account_id,
            'trip_id' => $payment->trip_id,
            'type' => $incoming ? 'credit' : 'debit',
            'amount' => $payment->amount,
            'currency' => $payment->currency ?: 'INR',
            'transaction_date' => $paidAt->toDateString(),
            'reference_no' => $payment->reference_no,
            'description' => ucfirst($payment->direction).' payment logged',
        ]);

        if ($payment->account_id) {
            Account::whereKey($payment->account_id)->increment('balance', $incoming ? $payment->amount : -$payment->amount);
        }

        if ($incoming && $payment->trip_id) {
            $trip = Trip::lockForUpdate()->findOrFail($payment->trip_id);
            $received = (float) $trip->received_amount + (float) $payment->amount;
            $trip->update([
                'received_amount' => $received,
                'due_amount' => max(0, (float) $trip->total_amount - $received),
            ]);
        }
    }


    public function verifyPayment(Request $request, Payment $payment): RedirectResponse
    {
        $payload = ['status' => 'paid'];
        if (Schema::hasColumn('payments', 'is_verified')) {
            $payload['is_verified'] = true;
            $payload['verified_by'] = $request->user()?->name ?? 'Company Admin';
        }
        $payment->update($payload);

        return back()->with('status', 'Payment verified.');
    }

    public function commentPayment(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ]);

        $payment->update(['notes' => $validated['notes']]);

        return back()->with('status', 'Comment saved.');
    }

    public function destroyPayment(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return back()->with('status', 'Payment removed.');
    }

    public function exportPayments(Request $request): StreamedResponse
    {
        $direction = $request->query('direction', 'incoming') === 'outgoing' ? 'outgoing' : 'incoming';
        $rows = $this->safeCollection('payments', fn () => Payment::with(['trip', 'account'])->where('direction', $direction)->latest()->get());

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Direction', 'Amount', 'Currency', 'Status', 'Due Date', 'Paid At', 'Reference', 'Trip']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->id,
                    $r->direction,
                    $r->amount,
                    $r->currency,
                    $r->status,
                    optional($r->due_date)->toDateString(),
                    optional($r->paid_at)->toDateTimeString(),
                    $r->reference_no,
                    $r->trip?->trip_code,
                ]);
            }
            fclose($out);
        }, "{$direction}-payments.csv", ['Content-Type' => 'text/csv']);
    }

    public function accounts(Request $request): View
    {
        $tab = trim((string) $request->query('tab', 'all'));
        $search = trim((string) $request->query('q', ''));

        $allAccounts = $this->safeCollection('accounts', fn () => Account::orderBy('name')->get());
        $accounts = $allAccounts;

        if ($tab !== '' && strtolower($tab) !== 'all') {
            $accounts = $accounts->filter(function ($acc) use ($tab) {
                if (strtolower($tab) === 'company') {
                    return ($acc->association ?? 'company') === 'company' || stripos((string) $acc->type, 'company') !== false;
                }

                return strcasecmp((string) $acc->type, $tab) === 0
                    || strcasecmp((string) ($acc->tags ?? ''), $tab) === 0;
            })->values();
        }

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $accounts = $accounts->filter(function ($acc) use ($needle) {
                return str_contains(mb_strtolower((string) $acc->name), $needle)
                    || str_contains(mb_strtolower((string) ($acc->type ?? '')), $needle)
                    || str_contains(mb_strtolower((string) ($acc->tags ?? '')), $needle)
                    || str_contains(mb_strtolower((string) ($acc->description ?? '')), $needle);
            })->values();
        }

        return $this->renderScreen('accounting-accounts', [
            'accounts' => $accounts,
            'allAccounts' => $allAccounts,
            'tab' => $tab,
            'search' => $search,
        ]);
    }

    public function createAccount(): View
    {
        return $this->renderScreen('accounting-accounts-new');
    }

    public function mergeAccountsPage(): View
    {
        return $this->renderScreen('accounting-accounts-merge', [
            'accounts' => $this->safeCollection('accounts', fn () => Account::orderBy('name')->get()),
        ]);
    }

    public function mergeAccounts(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'master_id' => ['required', 'integer', 'exists:accounts,id'],
            'duplicate_ids' => ['required', 'array', 'min:1'],
            'duplicate_ids.*' => ['integer', 'exists:accounts,id'],
        ]);

        $master = Account::findOrFail((int) $validated['master_id']);
        $duplicateIds = collect($validated['duplicate_ids'])
            ->map(fn ($id) => (int) $id)
            ->reject(fn ($id) => $id === $master->id)
            ->values();

        if ($duplicateIds->isEmpty()) {
            return back()->withErrors(['duplicate_ids' => 'Select at least one duplicate account different from the master account.']);
        }

        $extraBalance = 0.0;
        foreach (Account::whereIn('id', $duplicateIds)->get() as $dup) {
            $extraBalance += (float) $dup->balance;
            Payment::where('account_id', $dup->id)->update(['account_id' => $master->id]);
            Transaction::where('account_id', $dup->id)->update(['account_id' => $master->id]);
            $dup->delete();
        }

        $master->update(['balance' => (float) $master->balance + $extraBalance]);

        return redirect()->route('crm.accounting.accounts')->with('success', 'Accounts merged into '.$master->name.' successfully.');
    }

    public function storeAccount(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:80'],
            'association' => ['nullable', 'in:company,employee,third_party'],
            'currency' => ['nullable', 'string', 'max:10'],
            'balance' => ['nullable', 'numeric'],
            'account_number' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:500'],
            'tags' => ['nullable', 'string', 'max:255'],
            'visibility' => ['nullable', 'in:everyone,accounting'],
        ]);

        if (Schema::hasTable('accounts')) {
            Account::create([
                'name' => $validated['name'],
                'type' => $validated['type'],
                'association' => $validated['association'] ?? 'company',
                'currency' => strtoupper(($validated['currency'] ?? null) ?: 'INR'),
                'balance' => (float) ($validated['balance'] ?? 0),
                'account_number' => $validated['account_number'] ?? null,
                'description' => $validated['description'] ?? null,
                'tags' => $validated['tags'] ?? null,
                'visibility' => $validated['visibility'] ?? 'everyone',
                'is_active' => true,
            ]);
        }

        if ($request->boolean('add_more')) {
            return redirect()->route('crm.accounting.accounts.create')->with('success', 'Account created. Add another below.');
        }

        return redirect()->route('crm.accounting.accounts')->with('success', 'Account created.');
    }

    public function updateAccount(Request $request, Account $account): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:80'],
            'association' => ['nullable', 'in:company,employee,third_party'],
            'currency' => ['nullable', 'string', 'max:10'],
            'balance' => ['nullable', 'numeric'],
            'account_number' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:500'],
            'tags' => ['nullable', 'string', 'max:255'],
            'visibility' => ['nullable', 'in:everyone,accounting'],
        ]);

        $account->update([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'association' => $validated['association'] ?? ($account->association ?? 'company'),
            'currency' => strtoupper($validated['currency'] ?? $account->currency),
            'balance' => array_key_exists('balance', $validated) && $validated['balance'] !== null ? (float) $validated['balance'] : $account->balance,
            'account_number' => $validated['account_number'] ?? $account->account_number,
            'description' => $validated['description'] ?? $account->description,
            'tags' => $validated['tags'] ?? $account->tags,
            'visibility' => $validated['visibility'] ?? ($account->visibility ?? 'everyone'),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $account->is_active,
        ]);

        return back()->with('success', 'Account updated.');
    }

    public function destroyAccount(Account $account): RedirectResponse
    {
        $account->delete();

        return back()->with('status', 'Account deleted.');
    }

    public function transactions(Request $request): View
    {
        $type = (string) $request->query('type', 'all');
        $transactions = $this->safeCollection('transactions', function () use ($type) {
            $query = Transaction::with(['account', 'trip'])->latest();
            if (in_array($type, ['credit', 'debit'], true)) {
                $query->where('type', $type);
            }

            return $query->get();
        });

        return $this->renderScreen('accounting-transactions', [
            'transactions' => $transactions,
            'type' => $type,
            'accounts' => $this->safeCollection('accounts', fn () => Account::orderBy('name')->get()),
        ]);
    }

    public function storeTransaction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'account_id' => ['required', 'integer', 'exists:accounts,id'],
            'type' => ['required', 'in:credit,debit'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'transaction_date' => ['nullable', 'date'],
            'reference_no' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($validated) {
            $account = Account::lockForUpdate()->findOrFail($validated['account_id']);
            $account->transactions()->create(array_merge($validated, [
                'currency' => $account->currency ?: 'INR',
                'transaction_date' => $validated['transaction_date'] ?? today(),
            ]));
            $delta = $validated['type'] === 'credit' ? $validated['amount'] : -$validated['amount'];
            $account->increment('balance', $delta);
        });

        return back()->with('status', 'Transaction recorded.');
    }

    public function storeTransferTransaction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'debit_account_id' => ['required', 'integer', 'exists:accounts,id', 'different:credit_account_id'],
            'credit_account_id' => ['required', 'integer', 'exists:accounts,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'paid_on' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:500'],
            'reference_no' => ['nullable', 'string', 'max:120'],
        ]);

        [$debitAcc, $creditAcc] = DB::transaction(function () use ($validated) {
            $accounts = Account::whereKey([$validated['debit_account_id'], $validated['credit_account_id']])
                ->orderBy('id')->lockForUpdate()->get();
            $debitAcc = $accounts->findOrFail($validated['debit_account_id']);
            $creditAcc = $accounts->findOrFail($validated['credit_account_id']);
            $details = [
                'amount' => $validated['amount'],
                'transaction_date' => $validated['paid_on'] ?? today(),
                'reference_no' => $validated['reference_no'] ?? null,
            ];
            $debitAcc->transactions()->create($details + [
                'type' => 'debit',
                'currency' => $debitAcc->currency,
                'description' => $validated['description'] ?? ('Transfer to '.$creditAcc->name),
            ]);
            $creditAcc->transactions()->create($details + [
                'type' => 'credit',
                'currency' => $creditAcc->currency,
                'description' => $validated['description'] ?? ('Transfer from '.$debitAcc->name),
            ]);
            $debitAcc->decrement('balance', $validated['amount']);
            $creditAcc->increment('balance', $validated['amount']);

            return [$debitAcc, $creditAcc];
        });

        return back()->with('success', 'Transaction recorded between '.$debitAcc->name.' and '.$creditAcc->name.'.');
    }

    public function creditConsumption(Request $request): View
    {
        $tab = (string) $request->query('tab', 'all');
        $allowedTabs = ['all', 'mail_parsing', 'email_send', 'ai_agent', 'trip_quote_parsing', 'ai_itinerary_builder'];
        if (! in_array($tab, $allowedTabs, true)) {
            $tab = 'all';
        }

        $search = trim((string) $request->query('q', ''));
        $monthParam = (string) $request->query('month', now()->format('Y-m'));
        try {
            $monthStart = Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
        } catch (\Throwable) {
            $monthStart = now()->startOfMonth();
        }
        $monthEnd = $monthStart->copy()->endOfMonth();

        $walletRecord = Schema::hasTable('organization_items')
            ? OrganizationItem::where('module', 'credit_wallet')->first()
            : null;
        $walletBalance = (float) ($walletRecord?->meta['balance'] ?? 183.25);

        $usageLogs = $this->safeCollection('organization_items', function () use ($monthStart, $monthEnd) {
            return OrganizationItem::where('module', 'credit_usage')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->latest()
                ->get();
        });

        // Also include sent MailMessage records for Email Send when not already logged
        $mailMessages = $this->safeCollection('mail_messages', function () use ($monthStart, $monthEnd) {
            return MailMessage::whereBetween('created_at', [$monthStart, $monthEnd])
                ->latest()
                ->get();
        });

        $normalized = collect();
        foreach ($usageLogs as $log) {
            $meta = is_array($log->meta) ? $log->meta : [];
            $normalized->push([
                'id' => 'log-'.$log->id,
                'type' => (string) ($log->code ?: 'mail_parsing'),
                'type_label' => match ($log->code) {
                    'mail_parsing' => 'AI Parsing',
                    'email_send' => 'Email Send',
                    'ai_agent' => 'AI Agent',
                    'trip_quote_parsing' => 'Trip Quote Parsing',
                    'ai_itinerary_builder' => 'AI Itinerary Builder',
                    default => 'AI Parsing',
                },
                'title' => $log->title,
                'sender_or_sub' => (string) ($meta['from'] ?? $log->description ?? $log->created_by ?? ''),
                'mailbox' => (string) ($meta['mailbox'] ?? ''),
                'status' => (string) ($meta['status'] ?? 'Processed'),
                'classification' => (string) ($meta['classification'] ?? '—'),
                'credits' => (float) ($meta['credits'] ?? 0),
                'trip_id' => $meta['trip_id'] ?? null,
                'created_at' => $log->created_at,
            ]);
        }

        foreach ($mailMessages as $mail) {
            $normalized->push([
                'id' => 'mail-'.$mail->id,
                'type' => 'email_send',
                'type_label' => 'Email Send',
                'title' => $mail->subject ?: '(No Subject)',
                'sender_or_sub' => $mail->to_email ?: '',
                'mailbox' => $mail->from_email ?: 'crm@travelcrm.local',
                'status' => ucfirst((string) ($mail->status ?: 'sent')),
                'classification' => 'Email',
                'credits' => 0.20,
                'trip_id' => $mail->trip_id,
                'created_at' => $mail->sent_at ?? $mail->created_at,
            ]);
        }

        $filtered = $normalized->when($tab !== 'all', fn ($c) => $c->where('type', $tab));
        if ($search !== '') {
            $needle = mb_strtolower($search);
            $filtered = $filtered->filter(function ($row) use ($needle) {
                return str_contains(mb_strtolower((string) $row['title']), $needle)
                    || str_contains(mb_strtolower((string) $row['sender_or_sub']), $needle)
                    || str_contains(mb_strtolower((string) $row['mailbox']), $needle)
                    || str_contains(mb_strtolower((string) ($row['trip_id'] ?? '')), $needle);
            });
        }
        $items = $filtered->sortByDesc('created_at')->values();

        // Stats across tabs
        $mailParsingAll = $normalized->where('type', 'mail_parsing');
        $emailSendAll = $normalized->where('type', 'email_send');
        $aiAgentAll = $normalized->where('type', 'ai_agent');
        $quoteParsingAll = $normalized->where('type', 'trip_quote_parsing');
        $itineraryAll = $normalized->where('type', 'ai_itinerary_builder');

        $aiProcessed = $mailParsingAll->filter(fn ($r) => $r['status'] !== 'Parsing skipped');
        $smartSkipCount = $mailParsingAll->where('status', 'Parsing skipped')->count();
        $quotationReqCount = $aiProcessed->where('classification', 'Quotation Request')->count();
        $noEnquiryCount = $aiProcessed->where('classification', 'No Enquiry Found')->count();

        $stats = [
            'wallet_credits' => $walletBalance,
            'total_credits_used' => $normalized->sum('credits'),
            'by_type' => [
                'ai_parsing_count' => $mailParsingAll->count(),
                'ai_parsing_credits' => $mailParsingAll->sum('credits'),
                'email_send_count' => $emailSendAll->count(),
                'email_send_credits' => $emailSendAll->sum('credits'),
                'ai_agent_count' => $aiAgentAll->count(),
                'ai_agent_credits' => $aiAgentAll->sum('credits'),
                'quote_parsing_count' => $quoteParsingAll->count(),
                'quote_parsing_credits' => $quoteParsingAll->sum('credits'),
                'itinerary_count' => $itineraryAll->count(),
                'itinerary_credits' => $itineraryAll->sum('credits'),
            ],
            'mail_parsing' => [
                'total' => $mailParsingAll->count(),
                'smart_skip' => $smartSkipCount,
                'ai_processed' => $aiProcessed->count(),
                'quotation_request' => $quotationReqCount,
                'no_enquiry' => $noEnquiryCount,
                'avg_ai' => $aiProcessed->count() > 0 ? round($aiProcessed->sum('credits') / $aiProcessed->count(), 2) : 0,
            ],
            'email_send' => [
                'sent' => $emailSendAll->filter(fn ($r) => strtolower($r['status']) === 'sent')->count(),
                'failed' => $emailSendAll->filter(fn ($r) => strtolower($r['status']) === 'failed')->count(),
                'pending' => $emailSendAll->filter(fn ($r) => strtolower($r['status']) === 'pending')->count(),
                'credits_used' => $emailSendAll->sum('credits'),
            ],
            'ai_agent' => [
                'credits_used' => $aiAgentAll->sum('credits'),
            ],
            'trip_quote_parsing' => [
                'total' => $quoteParsingAll->count(),
                'failed' => $quoteParsingAll->filter(fn ($r) => strtolower($r['status']) === 'failed')->count(),
                'parsed' => $quoteParsingAll->filter(fn ($r) => strtolower($r['status']) === 'parsed')->count(),
                'credits_used' => $quoteParsingAll->sum('credits'),
            ],
            'ai_itinerary_builder' => [
                'total' => $itineraryAll->count(),
                'quote_created' => $itineraryAll->filter(fn ($r) => $r['status'] === 'Quote Created')->count(),
                'only_itinerary' => $itineraryAll->filter(fn ($r) => $r['status'] === 'Only Itinerary Build')->count(),
                'failed' => $itineraryAll->filter(fn ($r) => strtolower($r['status']) === 'failed')->count(),
                'avg_ai' => $itineraryAll->count() > 0 ? round($itineraryAll->sum('credits') / $itineraryAll->count(), 2) : 0,
                'credits_used' => $itineraryAll->sum('credits'),
            ],
        ];

        return $this->renderScreen('credit-consumption', [
            'tab' => $tab,
            'search' => $search,
            'month' => $monthStart->format('Y-m'),
            'monthLabel' => $monthStart->format('M Y'),
            'monthRangeLabel' => $monthStart->format('D j M').' - '.$monthEnd->format('D j M'),
            'prevMonth' => $monthStart->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $monthStart->copy()->addMonth()->format('Y-m'),
            'items' => $items,
            'stats' => $stats,
        ]);
    }

    public function storeCreditUsage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:mail_parsing,email_send,ai_agent,trip_quote_parsing,ai_itinerary_builder'],
            'title' => ['required', 'string', 'max:255'],
            'from' => ['nullable', 'string', 'max:255'],
            'mailbox' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:80'],
            'classification' => ['nullable', 'string', 'max:120'],
            'credits' => ['required', 'numeric', 'min:0'],
            'trip_id' => ['nullable', 'string', 'max:60'],
        ]);

        OrganizationItem::create([
            'module' => 'credit_usage',
            'title' => $validated['title'],
            'code' => $validated['type'],
            'description' => $validated['from'] ?? null,
            'meta' => [
                'from' => $validated['from'] ?? null,
                'mailbox' => $validated['mailbox'] ?? null,
                'status' => $validated['status'],
                'classification' => $validated['classification'] ?? null,
                'credits' => (float) $validated['credits'],
                'trip_id' => $validated['trip_id'] ?? null,
            ],
            'is_active' => true,
            'created_by' => auth()->user()?->name ?? 'System',
        ]);

        $wallet = OrganizationItem::firstOrCreate(
            ['module' => 'credit_wallet'],
            ['title' => 'Wallet Credits', 'code' => 'wallet', 'meta' => ['balance' => 183.25], 'is_active' => true]
        );
        $currentBalance = (float) ($wallet->meta['balance'] ?? 183.25);
        $wallet->update([
            'meta' => ['balance' => max(0, round($currentBalance - (float) $validated['credits'], 2))],
        ]);

        return back()->with('success', 'Credit usage logged successfully.');
    }

    public function topupWallet(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
        ]);

        $wallet = OrganizationItem::firstOrCreate(
            ['module' => 'credit_wallet'],
            ['title' => 'Wallet Credits', 'code' => 'wallet', 'meta' => ['balance' => 183.25], 'is_active' => true]
        );
        $currentBalance = (float) ($wallet->meta['balance'] ?? 183.25);
        $wallet->update([
            'meta' => ['balance' => round($currentBalance + (float) $validated['amount'], 2)],
        ]);

        return back()->with('success', 'Wallet credits topped up successfully.');
    }

    public function screen(string $screen): View
    {
        return $this->renderScreen($screen);
    }
}
