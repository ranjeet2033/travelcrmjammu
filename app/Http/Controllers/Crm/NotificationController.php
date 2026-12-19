<?php

namespace App\Http\Controllers\Crm;

use App\Models\CrmNotification;
use App\Models\Trip;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class NotificationController extends BaseCrmController
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'unread') === 'all' ? 'all' : 'unread';
        $search = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', ''));

        $notifications = $this->safeCollection('crm_notifications', function () use ($tab, $search, $type) {
            $query = CrmNotification::with(['user', 'trip'])->latest();

            if ($tab === 'unread') {
                $query->unread();
            }

            if ($type !== '') {
                $query->where('type', $type);
            }

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%");
                });
            }

            return $query->get();
        });

        $unreadCount = $this->safeCollection('crm_notifications', fn () => CrmNotification::unread()->get())->count();
        $totalCount = $this->safeCollection('crm_notifications', fn () => CrmNotification::query()->get())->count();
        $trips = $this->safeCollection('trips', fn () => Trip::latest()->take(50)->get(['id', 'trip_code', 'guest_name']));

        $typeCounts = [
            'info' => $this->safeCollection('crm_notifications', fn () => CrmNotification::where('type', 'info')->get())->count(),
            'success' => $this->safeCollection('crm_notifications', fn () => CrmNotification::where('type', 'success')->get())->count(),
            'warning' => $this->safeCollection('crm_notifications', fn () => CrmNotification::where('type', 'warning')->get())->count(),
            'error' => $this->safeCollection('crm_notifications', fn () => CrmNotification::where('type', 'error')->get())->count(),
        ];

        return $this->renderScreen('notifications', [
            'notifications' => $notifications,
            'tab' => $tab,
            'search' => $search,
            'type' => $type,
            'unreadCount' => $unreadCount,
            'totalCount' => $totalCount,
            'typeCounts' => $typeCounts,
            'trips' => $trips,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:2000'],
            'type' => ['nullable', 'in:info,success,warning,error'],
            'trip_id' => ['nullable', 'integer', 'exists:trips,id'],
        ]);

        if (Schema::hasTable('crm_notifications')) {
            CrmNotification::create([
                'user_id' => $request->user()?->id,
                'trip_id' => $validated['trip_id'] ?? null,
                'title' => $validated['title'],
                'message' => $validated['message'] ?? null,
                'type' => $validated['type'] ?? 'info',
            ]);
        }

        return redirect()->route('crm.notifications.index')->with('status', 'Notification created.');
    }

    public function markRead(CrmNotification $notification): RedirectResponse
    {
        if (Schema::hasTable('crm_notifications')) {
            $notification->markAsRead();
        }

        return back()->with('status', 'Notification marked as read.');
    }

    public function markUnread(CrmNotification $notification): RedirectResponse
    {
        if (Schema::hasTable('crm_notifications')) {
            $notification->markAsUnread();
        }

        return back()->with('status', 'Notification marked as unread.');
    }

    public function markAllRead(): RedirectResponse
    {
        if (Schema::hasTable('crm_notifications')) {
            CrmNotification::unread()->update(['read_at' => now()]);
        }

        return back()->with('status', 'All notifications marked as read.');
    }

    public function clearRead(): RedirectResponse
    {
        if (Schema::hasTable('crm_notifications')) {
            CrmNotification::whereNotNull('read_at')->delete();
        }

        return back()->with('status', 'All read notifications cleared.');
    }

    public function destroy(CrmNotification $notification): RedirectResponse
    {
        if (Schema::hasTable('crm_notifications')) {
            $notification->delete();
        }

        return back()->with('status', 'Notification deleted.');
    }

    public function unreadCount(): JsonResponse
    {
        $count = $this->safeCollection('crm_notifications', fn () => CrmNotification::unread()->get())->count();

        return response()->json(['unread_count' => $count]);
    }
}
