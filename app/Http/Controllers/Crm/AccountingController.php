<?php

namespace App\Http\Controllers\Crm;

use App\Models\Account;
use App\Models\Payment;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\Trip;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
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
            'trip_id' => ['nullable', 'integer'],
            'supplier_id' => ['nullable', 'integer'],
            'account_id' => ['nullable', 'integer'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'due_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if (Schema::hasTable('payments')) {
            Payment::create([
                'direction' => $validated['direction'],
                'trip_id' => $validated['trip_id'] ?? null,
                'supplier_id' => $validated['supplier_id'] ?? null,
                'account_id' => $validated['account_id'] ?? null,
                'amount' => $validated['amount'],
                'currency' => 'INR',
                'due_date' => $validated['due_date'] ?? now()->toDateString(),
                'status' => 'upcoming',
                'notes' => $validated['notes'] ?? null,
            ]);
        }

        return back()->with('status', 'Payment instalment scheduled.');
    }

    public function logPayment(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'account_id' => ['nullable', 'integer'],
            'paid_amount' => ['required', 'numeric', 'min:0.01'],
            'paid_at' => ['nullable', 'date'],
            'reference_no' => ['nullable', 'string', 'max:120'],
            'proof_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $proofPath = $payment->proof_path;
        if ($request->hasFile('proof_file')) {
            $file = $request->file('proof_file');
            if ($file && $file->isValid()) {
                $dir = public_path('uploads/payments');
                if (! is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
                $filename = 'proof-'.$payment->id.'-'.uniqid('', true).'.'.$ext;
                $file->move($dir, $filename);
                $proofPath = 'uploads/payments/'.$filename;
            }
        }

        $paidAmount = (float) $validated['paid_amount'];
        $paidAt = ! empty($validated['paid_at']) ? Carbon::parse($validated['paid_at']) : now();
        $accountId = $validated['account_id'] ?? $payment->account_id;

        $updatePayload = [
            'account_id' => $accountId,
            'amount' => $paidAmount,
            'paid_at' => $paidAt,
            'status' => 'paid',
            'reference_no' => $validated['reference_no'] ?? $payment->reference_no,
        ];
        if (Schema::hasColumn('payments', 'proof_path')) {
            $updatePayload['proof_path'] = $proofPath;
            $updatePayload['is_verified'] = false;
        }
        $payment->update($updatePayload);

        if (Schema::hasTable('transactions')) {
            Transaction::create([
                'account_id' => $accountId,
                'trip_id' => $payment->trip_id,
                'type' => $payment->direction === 'incoming' ? 'credit' : 'debit',
                'amount' => $paidAmount,
                'currency' => $payment->currency ?: 'INR',
                'transaction_date' => $paidAt->toDateString(),
                'reference_no' => $validated['reference_no'] ?? null,
                'description' => ucfirst($payment->direction).' payment logged',
            ]);
        }

        if ($accountId && Schema::hasTable('accounts')) {
            $account = Account::find($accountId);
            if ($account) {
                $delta = $payment->direction === 'incoming' ? $paidAmount : -$paidAmount;
                $account->update(['balance' => (float) $account->balance + $delta]);
            }
        }

        if ($payment->direction === 'incoming' && $payment->trip) {
            $trip = $payment->trip;
            $newReceived = (float) $trip->received_amount + $paidAmount;
            $trip->update([
                'received_amount' => $newReceived,
                'due_amount' => max(0, (float) $trip->total_amount - $newReceived),
            ]);
        }

        return back()->with('status', 'Payment logged successfully.');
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

    public function accounts(): View
    {
        return $this->renderScreen('accounting-accounts', [
            'accounts' => $this->safeCollection('accounts', fn () => Account::orderBy('name')->get()),
        ]);
    }

    public function storeAccount(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:bank,cash,upi,card'],
            'currency' => ['nullable', 'string', 'max:10'],
            'balance' => ['nullable', 'numeric'],
            'account_number' => ['nullable', 'string', 'max:80'],
        ]);

        if (Schema::hasTable('accounts')) {
            Account::create([
                'name' => $validated['name'],
                'type' => $validated['type'],
                'currency' => strtoupper($validated['currency'] ?? 'INR'),
                'balance' => (float) ($validated['balance'] ?? 0),
                'account_number' => $validated['account_number'] ?? null,
                'is_active' => true,
            ]);
        }

        return back()->with('status', 'Account created.');
    }

    public function updateAccount(Request $request, Account $account): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:bank,cash,upi,card'],
            'currency' => ['nullable', 'string', 'max:10'],
            'balance' => ['nullable', 'numeric'],
            'account_number' => ['nullable', 'string', 'max:80'],
        ]);

        $account->update([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'currency' => strtoupper($validated['currency'] ?? $account->currency),
            'balance' => array_key_exists('balance', $validated) ? (float) $validated['balance'] : $account->balance,
            'account_number' => $validated['account_number'] ?? $account->account_number,
        ]);

        return back()->with('status', 'Account updated.');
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

        if (Schema::hasTable('transactions')) {
            Transaction::create([
                'account_id' => (int) $validated['account_id'],
                'type' => $validated['type'],
                'amount' => $validated['amount'],
                'currency' => 'INR',
                'transaction_date' => $validated['transaction_date'] ?? now()->toDateString(),
                'reference_no' => $validated['reference_no'] ?? null,
                'description' => $validated['description'] ?? null,
            ]);

            $acc = Account::find((int) $validated['account_id']);
            if ($acc) {
                $delta = $validated['type'] === 'credit' ? (float) $validated['amount'] : -(float) $validated['amount'];
                $acc->update(['balance' => (float) $acc->balance + $delta]);
            }
        }

        return back()->with('status', 'Transaction recorded.');
    }

    public function creditConsumption(): View
    {
        $accounts = $this->safeCollection('accounts', fn () => Account::orderBy('name')->get());
        $creditTotal = $this->safeCollection('transactions', fn () => Transaction::where('type', 'credit')->get())->sum('amount');
        $debitTotal = $this->safeCollection('transactions', fn () => Transaction::where('type', 'debit')->get())->sum('amount');

        return $this->renderScreen('credit-consumption', [
            'accounts' => $accounts,
            'creditTotal' => (float) $creditTotal,
            'debitTotal' => (float) $debitTotal,
        ]);
    }

    public function screen(string $screen): View
    {
        return $this->renderScreen($screen);
    }
}
