<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

// Each admin only sees and changes their own notifications
class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()->notifications()
            ->latest('notification_id')
            ->paginate(15);

        return view('admin.notifications', compact('notifications'));
    }

    public function read(Request $request, Notification $notification)
    {
        abort_unless($notification->user_id == $request->user()->user_id, 403);
        $notification->update(['is_read' => true]);

        return back();
    }

    public function readAll(Request $request)
    {
        $request->user()->notifications()->update(['is_read' => true]);

        return back();
    }

    public function destroy(Request $request, Notification $notification)
    {
        abort_unless($notification->user_id == $request->user()->user_id, 403);
        $notification->delete();

        return back();
    }
}
