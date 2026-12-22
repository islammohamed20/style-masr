<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = AdminNotification::latest();

        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'unread') {
                $query->unread();
            } elseif ($request->status === 'read') {
                $query->read();
            }
        }

        $notifications = $query->paginate(20)->withQueryString();

        return view('admin.notifications.index', compact('notifications'));
    }

    public function getUnreadCount()
    {
        return response()->json([
            'count' => AdminNotification::unread()->count(),
        ]);
    }

    public function getRecent(Request $request)
    {
        $limit  = (int) $request->get('limit', 10);
        $offset = (int) $request->get('offset', 0);
        $limit  = max(1, min(50, $limit));

        $total = AdminNotification::count();

        $notifications = AdminNotification::latest()
            ->offset($offset)
            ->limit($limit)
            ->get()
            ->map(function ($notification) {
                return [
                    'id'         => $notification->id,
                    'type'       => $notification->type,
                    'title'      => $notification->title,
                    'message'    => $notification->message,
                    'icon'       => $notification->icon,
                    'url'        => $notification->resolved_url ?? $notification->url,
                    'is_read'    => $notification->is_read,
                    'time_ago'   => $notification->created_at->diffForHumans(),
                    'created_at' => $notification->created_at->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => AdminNotification::unread()->count(),
            'total'         => $total,
            'offset'        => $offset,
            'has_more'      => ($offset + $limit) < $total,
        ]);
    }

    public function markAsRead($id)
    {
        $notification = AdminNotification::findOrFail($id);
        $notification->markAsRead();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'تم تعليم الإشعار كمقروء');
    }

    public function markAllAsRead()
    {
        AdminNotification::unread()->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'تم تعليم جميع الإشعارات كمقروءة');
    }

    public function destroy($id)
    {
        AdminNotification::findOrFail($id)->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'تم حذف الإشعار');
    }

    public function clearRead()
    {
        AdminNotification::read()->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'تم حذف جميع الإشعارات المقروءة');
    }
}
