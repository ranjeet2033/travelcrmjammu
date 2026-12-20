<?php

namespace App\Http\Controllers\Crm;

use App\Models\CrmNotification;
use App\Models\ReleaseNote;
use App\Models\Task;
use App\Models\Trip;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class TaskController extends BaseCrmController
{
    public function index(Request $request): View
    {
        $tab = (string) $request->query('tab', 'all');
        if (! in_array($tab, ['today', 'yesterday', 'overdue', 'upcoming', 'completed', 'all'], true)) {
            $tab = 'all';
        }

        $search = trim((string) $request->query('q', ''));
        $priority = trim((string) $request->query('priority', ''));
        $assignedUserId = trim((string) $request->query('assigned_user_id', ''));

        $now = Carbon::now();
        $todayDate = $now->toDateString();
        $yesterdayDate = $now->copy()->subDay()->toDateString();

        $counts = [
            'all' => 0,
            'today' => 0,
            'yesterday' => 0,
            'overdue' => 0,
            'upcoming' => 0,
            'completed' => 0,
        ];

        if (Schema::hasTable('tasks')) {
            $counts['all'] = Task::count();
            $counts['today'] = Task::where('status', 'pending')->whereDate('due_at', $todayDate)->count();
            $counts['yesterday'] = Task::where('status', 'pending')->whereDate('due_at', $yesterdayDate)->count();
            $counts['overdue'] = Task::where('status', 'pending')->where('due_at', '<', $now->copy()->startOfDay())->count();
            $counts['upcoming'] = Task::where('status', 'pending')->whereDate('due_at', '>', $todayDate)->count();
            $counts['completed'] = Task::where('status', 'completed')->count();
        }

        $tasks = $this->safeCollection('tasks', function () use ($tab, $search, $priority, $assignedUserId, $todayDate, $yesterdayDate, $now) {
            $query = Task::with(['trip', 'assignedUser'])->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")->orderBy('due_at');

            if ($tab === 'today') {
                $query->where('status', 'pending')->whereDate('due_at', $todayDate);
            } elseif ($tab === 'yesterday') {
                $query->where('status', 'pending')->whereDate('due_at', $yesterdayDate);
            } elseif ($tab === 'overdue') {
                $query->where('status', 'pending')->where('due_at', '<', $now->copy()->startOfDay());
            } elseif ($tab === 'upcoming') {
                $query->where('status', 'pending')->whereDate('due_at', '>', $todayDate);
            } elseif ($tab === 'completed') {
                $query->where('status', 'completed');
            }

            if ($priority !== '' && in_array($priority, ['low', 'normal', 'high'], true)) {
                $query->where('priority', $priority);
            }

            if ($assignedUserId !== '') {
                $query->where('assigned_user_id', (int) $assignedUserId);
            }

            if ($search !== '') {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('trip', function ($tq) use ($search) {
                            $tq->where('guest_name', 'like', "%{$search}%")
                                ->orWhere('trip_code', 'like', "%{$search}%");
                        });
                });
            }

            return $query->get();
        });

        $trips = $this->safeCollection('trips', fn () => Trip::latest()->take(50)->get(['id', 'trip_code', 'guest_name', 'destination']));
        $users = $this->safeCollection('users', fn () => User::orderBy('name')->get(['id', 'name']));

        return $this->renderScreen('all-tasks', [
            'tasks' => $tasks,
            'tab' => $tab,
            'counts' => $counts,
            'search' => $search,
            'priority' => $priority,
            'assignedUserId' => $assignedUserId,
            'trips' => $trips,
            'users' => $users,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'due_at' => ['nullable', 'date'],
            'priority' => ['required', 'in:low,normal,high'],
            'trip_id' => ['nullable', 'integer'],
            'assigned_user_id' => ['nullable', 'integer'],
        ]);

        if (Schema::hasTable('tasks')) {
            Task::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'due_at' => ! empty($validated['due_at']) ? Carbon::parse($validated['due_at']) : now(),
                'priority' => $validated['priority'],
                'trip_id' => $validated['trip_id'] ?? null,
                'assigned_user_id' => ($validated['assigned_user_id'] ?? null) ?: $request->user()?->id,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('crm.tasks.index', ['tab' => $request->input('redirect_tab', 'all')])
            ->with('status', 'Task created successfully.');
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'due_at' => ['nullable', 'date'],
            'priority' => ['required', 'in:low,normal,high'],
            'trip_id' => ['nullable', 'integer'],
            'assigned_user_id' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:pending,completed'],
        ]);

        $task->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due_at' => array_key_exists('due_at', $validated) ? $validated['due_at'] : $task->due_at,
            'priority' => $validated['priority'],
            'trip_id' => $validated['trip_id'] ?? null,
            'assigned_user_id' => array_key_exists('assigned_user_id', $validated)
                ? ($validated['assigned_user_id'] ?? $request->user()->id) : $task->assigned_user_id,
            'status' => $validated['status'] ?? $task->status,
        ]);

        return back()->with('status', 'Task updated successfully.');
    }

    public function toggleStatus(Task $task): RedirectResponse
    {
        $next = $task->status === 'completed' ? 'pending' : 'completed';
        $task->update(['status' => $next]);

        return back()->with('status', $next === 'completed' ? 'Task marked as completed.' : 'Task reopened.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return back()->with('status', 'Task deleted.');
    }

    public function notifications(Request $request): View
    {
        $tab = $request->query('tab', 'unread') === 'all' ? 'all' : 'unread';
        $search = trim((string) $request->query('q', ''));

        $notifications = $this->safeCollection('crm_notifications', function () use ($tab, $search) {
            $query = CrmNotification::with(['user', 'trip'])->latest();

            if ($tab === 'unread') {
                $query->whereNull('read_at');
            }

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%");
                });
            }

            return $query->get();
        });

        $unreadCount = $this->safeCollection('crm_notifications', fn () => CrmNotification::whereNull('read_at')->get())->count();

        return $this->renderScreen('notifications', [
            'notifications' => $notifications,
            'tab' => $tab,
            'search' => $search,
            'unreadCount' => $unreadCount,
        ]);
    }

    public function markNotificationRead(CrmNotification $notification): RedirectResponse
    {
        if (Schema::hasTable('crm_notifications') && $notification->read_at === null) {
            $notification->update(['read_at' => now()]);
        }

        return back()->with('status', 'Notification marked as read.');
    }

    public function markAllNotificationsRead(): RedirectResponse
    {
        if (Schema::hasTable('crm_notifications')) {
            CrmNotification::whereNull('read_at')->update(['read_at' => now()]);
        }

        return back()->with('status', 'All notifications marked as read.');
    }

    public function releaseNotes(): View
    {
        return $this->renderScreen('latest-release-notes', [
            'releaseNotes' => $this->safeCollection('release_notes', fn () => ReleaseNote::latest('released_at')->get()),
        ]);
    }

    public function screen(string $screen): View
    {
        return $this->renderScreen($screen);
    }
}
