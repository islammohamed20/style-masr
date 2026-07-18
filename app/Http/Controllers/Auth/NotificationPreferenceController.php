<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationPreferenceController extends Controller
{
    /**
     * Show the notification preferences form
     */
    public function show()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if ($user->notification_preferences_set) {
            return redirect()->route('home');
        }

        return view('auth.notification-preferences', compact('user'));
    }

    /**
     * Store the notification preferences
     */
    public function store(Request $request)
    {
        $request->validate([
            'notify_email' => 'nullable|boolean',
            'notify_whatsapp' => 'nullable|boolean',
        ]);

        $user = auth()->user();

        $user->update([
            'notify_email' => $request->boolean('notify_email'),
            'notify_whatsapp' => $request->boolean('notify_whatsapp'),
            'notification_preferences_set' => true,
        ]);

        return redirect()->route('home')->with('success', 'تم حفظ تفضيلات الإشعارات بنجاح!');
    }

    /**
     * Skip the notification preferences
     */
    public function skip(Request $request)
    {
        $user = auth()->user();

        $user->update([
            'notification_preferences_set' => true,
        ]);

        return redirect()->route('home');
    }
}
