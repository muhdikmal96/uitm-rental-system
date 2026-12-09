<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Return latest unread count and rendered notification items for live polling.
     */
    public function feed()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['unread_count' => 0, 'html' => '']);
        }

        $unreadCount = $user->unreadNotifications()->count();
        $notifications = $user->notifications()->take(10)->get();

        return response()->json([
            'unread_count' => $unreadCount,
            'html' => view('components.notification-bell-items', compact('notifications'))->render(),
        ]);
    }

    /**
     * Mark all unread notifications for the authenticated user as read.
     */
    public function markAllRead(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            $user->unreadNotifications->markAsRead();
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read.',
                'unread_count' => 0,
            ]);
        }

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Mark a single notification as read and redirect to its action URL.
     */
    public function markAsRead(Request $request, $id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->where('id', $id)->firstOrFail();

        $notification->markAsRead();

        $rawActionUrl = (string) ($notification->data['action_url'] ?? route('dashboard'));
        $parsed = parse_url($rawActionUrl);
        $parsedHost = $parsed['host'] ?? null;
        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        $trustedHosts = array_filter([
            $appHost,
            $request->getHost(),
            'uitm-rental-system.onrender.com',
            '127.0.0.1',
            'localhost',
        ]);

        $isSafeRelative = str_starts_with($rawActionUrl, '/') && !str_starts_with($rawActionUrl, '//');
        $isSafeSameHost = $parsedHost !== null && in_array($parsedHost, $trustedHosts, true);

        if ($isSafeRelative) {
            $actionUrl = $rawActionUrl;
        } elseif ($isSafeSameHost) {
            $path = $parsed['path'] ?? '/';
            $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
            $fragment = isset($parsed['fragment']) ? '#' . $parsed['fragment'] : '';
            $actionUrl = $path . $query . $fragment;
        } else {
            $actionUrl = route('dashboard');
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'action_url' => $actionUrl,
                'unread_count' => $user->fresh()->unreadNotifications->count(),
            ]);
        }

        return redirect($actionUrl);
    }

    /**
     * Display the comprehensive notification preferences page.
     */
    public function preferences(Request $request)
    {
        $user = Auth::user();

        return view('profile.notifications', [
            'user' => $user,
        ]);
    }

    /**
     * Update notification preferences for the authenticated user.
     */
    public function updatePreferences(Request $request)
    {
        $user = Auth::user();

        $allKeys = [
            'email_chat_message',
            'email_chat_reminder',
            'email_rental_application',
            'email_application_status',
            'email_housemate_request',
            'email_housemate_match',
            'email_property_verification',
            'email_urhp_announcement',
        ];

        $currentPrefs = $user->notification_preferences ?? [];
        $submittedPrefs = $request->input('preferences', []);

        $newPrefs = $currentPrefs;
        foreach ($allKeys as $key) {
            if ($request->has("pref_keys.{$key}")) {
                $newPrefs[$key] = isset($submittedPrefs[$key]) && (bool)$submittedPrefs[$key];
            }
        }

        $user->notification_preferences = $newPrefs;
        $user->save();

        return back()->with('success', 'Notification preferences saved successfully!');
    }
}
