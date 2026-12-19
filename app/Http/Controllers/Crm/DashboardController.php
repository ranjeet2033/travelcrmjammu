<?php

namespace App\Http\Controllers\Crm;

use App\Models\Booking;
use App\Models\Organization;
use App\Models\Payment;
use App\Models\Task;
use App\Models\Trip;
use App\Models\TripQuote;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;

class DashboardController extends BaseCrmController
{
    private function salesSnapshot(Carbon $from, Carbon $to): array
    {
        $revenue = 0.0;
        $leads = 0;
        $quotes = 0;
        $conversions = 0;

        if (Schema::hasTable('trips')) {
            $leads = Trip::whereBetween('created_at', [$from, $to])->count();
            $convertedQuery = Trip::where('status', 'converted')
                ->whereBetween('created_at', [$from, $to]);
            $conversions = (clone $convertedQuery)->count();
            $revenue = (float) (clone $convertedQuery)->sum('total_amount');
        }

        if (Schema::hasTable('trip_quotes')) {
            $quotes = TripQuote::whereBetween('created_at', [$from, $to])->count();
        }

        return [
            'revenue' => $revenue,
            'leads' => $leads,
            'quotes' => $quotes,
            'conversions' => $conversions,
        ];
    }

    public function index(): View
    {
        $now = Carbon::now();
        $todayStart = $now->copy()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();
        $todayDate = $now->toDateString();
        $yesterdayDate = $now->copy()->subDay()->toDateString();
        $tomorrowDate = $now->copy()->addDay()->toDateString();
        $next7Date = $now->copy()->addDays(7)->toDateString();
        $prev7Date = $now->copy()->subDays(7)->toDateString();

        $organization = $this->safeCollection('organizations', fn () => Organization::query()->take(1)->get())->first();

        $sales = [
            'today' => $this->salesSnapshot($todayStart, $todayEnd),
            'week' => $this->salesSnapshot($now->copy()->startOfWeek(), $todayEnd),
            'month' => $this->salesSnapshot($now->copy()->startOfMonth(), $todayEnd),
        ];

        $followUps = [
            'today' => 0,
            'yesterday' => 0,
            'next7' => 0,
            'total' => 0,
        ];
        if (Schema::hasTable('tasks')) {
            $followUps['today'] = Task::where('status', 'pending')
                ->whereDate('due_at', $todayDate)
                ->count();
            $followUps['yesterday'] = Task::where('status', 'pending')
                ->whereDate('due_at', $yesterdayDate)
                ->count();
            $followUps['next7'] = Task::where('status', 'pending')
                ->whereDate('due_at', '>', $todayDate)
                ->whereDate('due_at', '<=', $next7Date)
                ->count();
            $followUps['total'] = Task::where('status', 'pending')->count();
        }

        $payments = [
            'incoming_today' => 0.0,
            'incoming_yesterday' => 0.0,
            'outgoing_today' => 0.0,
            'outgoing_yesterday' => 0.0,
        ];
        if (Schema::hasTable('payments')) {
            $dueStatuses = ['upcoming', 'overdue', 'unverified'];
            $payments['incoming_today'] = (float) Payment::where('direction', 'incoming')
                ->whereIn('status', $dueStatuses)
                ->whereDate('due_date', $todayDate)
                ->sum('amount');
            $payments['incoming_yesterday'] = (float) Payment::where('direction', 'incoming')
                ->whereIn('status', $dueStatuses)
                ->whereDate('due_date', $yesterdayDate)
                ->sum('amount');
            $payments['outgoing_today'] = (float) Payment::where('direction', 'outgoing')
                ->whereIn('status', $dueStatuses)
                ->whereDate('due_date', $todayDate)
                ->sum('amount');
            $payments['outgoing_yesterday'] = (float) Payment::where('direction', 'outgoing')
                ->whereIn('status', $dueStatuses)
                ->whereDate('due_date', $yesterdayDate)
                ->sum('amount');
        }

        $tripTimeline = [
            'starting_today' => 0,
            'starting_yesterday' => 0,
            'starting_next7' => 0,
            'ending_today' => 0,
            'ending_tomorrow' => 0,
            'ending_prev7' => 0,
        ];
        if (Schema::hasTable('trips')) {
            $tripTimeline['starting_today'] = Trip::whereDate('start_date', $todayDate)->count();
            $tripTimeline['starting_yesterday'] = Trip::whereDate('start_date', $yesterdayDate)->count();
            $tripTimeline['starting_next7'] = Trip::whereDate('start_date', '>', $todayDate)->whereDate('start_date', '<=', $next7Date)->count();
            $tripTimeline['ending_today'] = Trip::whereDate('end_date', $todayDate)->count();
            $tripTimeline['ending_tomorrow'] = Trip::whereDate('end_date', $tomorrowDate)->count();
            $tripTimeline['ending_prev7'] = Trip::whereDate('end_date', '<', $todayDate)->whereDate('end_date', '>=', $prev7Date)->count();
        }

        $liveDueTrips = $this->safeCollection('trips', function () use ($todayDate) {
            return Trip::where('due_amount', '>', 0)
                ->where(function ($q) use ($todayDate) {
                    $q->whereNull('start_date')
                        ->orWhere(function ($sub) use ($todayDate) {
                            $sub->whereDate('start_date', '<=', $todayDate)
                                ->where(function ($endQ) use ($todayDate) {
                                    $endQ->whereNull('end_date')->orWhereDate('end_date', '>=', $todayDate);
                                });
                        });
                })
                ->orderByDesc('due_amount')
                ->take(8)
                ->get();
        });

        $endedYesterdayDueTrips = $this->safeCollection('trips', function () use ($yesterdayDate) {
            return Trip::where('due_amount', '>', 0)
                ->whereDate('end_date', $yesterdayDate)
                ->orderByDesc('due_amount')
                ->take(8)
                ->get();
        });

        $startsIn7DaysDueTrips = $this->safeCollection('trips', function () use ($todayDate, $next7Date) {
            return Trip::where('due_amount', '>', 0)
                ->whereDate('start_date', '>', $todayDate)
                ->whereDate('start_date', '<=', $next7Date)
                ->orderBy('start_date')
                ->take(8)
                ->get();
        });

        $pendingTasks = $this->safeCollection('tasks', fn () => Task::with('trip')->where('status', 'pending')->orderBy('due_at')->take(6)->get());
        $upcomingBookings = $this->safeCollection('bookings', fn () => Booking::latest()->take(6)->get());

        return view('crm.dashboard', [
            'organization' => $organization,
            'currency' => $organization?->default_currency ?: 'INR',
            'sales' => $sales,
            'followUps' => $followUps,
            'payments' => $payments,
            'tripTimeline' => $tripTimeline,
            'liveDueTrips' => $liveDueTrips,
            'endedYesterdayDueTrips' => $endedYesterdayDueTrips,
            'startsIn7DaysDueTrips' => $startsIn7DaysDueTrips,
            'pendingTasks' => $pendingTasks,
            'upcomingBookings' => $upcomingBookings,
        ]);
    }

    public function completeTask(Task $task): RedirectResponse
    {
        $task->update(['status' => 'completed']);

        return back()->with('status', 'Follow-up task marked as completed.');
    }

    public function guide(): View
    {
        return view('crm.guide');
    }
}
